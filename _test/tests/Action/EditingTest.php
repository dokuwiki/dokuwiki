<?php

namespace dokuwiki\test\Action;

use dokuwiki\Action\Cancel;
use dokuwiki\Action\Edit;
use dokuwiki\Action\Recover;
use dokuwiki\Extension\Event;

/**
 * Editing, previewing, saving and reverting pages and handling their locks and drafts
 */
class EditingTest extends ActionTestCase
{
    private const PAGE = 'editing:page';

    public function setUp(): void
    {
        parent::setUp();
        @unlink(wikiLockFN(self::PAGE));
        saveWikiText(self::PAGE, "====== Title ======\n\nfirst\n\n===== Section =====\n\nsecond\n", 'created');
        $this->login();
    }

    private function logout(): void
    {
        global $USERINFO;
        unset($_SERVER['REMOTE_USER']);
        $USERINFO = null;
    }

    /**
     * Lock the page for another user
     */
    private function lockByOther(): void
    {
        io_saveFile(wikiLockFN(self::PAGE), "john\n");
    }

    /**
     * Save two more revisions and return the timestamp of the first one
     */
    private function addRevisions(string $old, string $new): int
    {
        $this->waitForTick();
        saveWikiText(self::PAGE, $old, 'old');
        clearstatcache();
        $rev = (int)filemtime(wikiFN(self::PAGE));
        $this->waitForTick();
        saveWikiText(self::PAGE, $new, 'new');
        return $rev;
    }

    /**
     * @param array<string, string> $params
     */
    private function dispatchPost(string $act, array $params = []): string
    {
        $defaults = ['id' => self::PAGE, 'sectok' => getSecurityToken()];
        return $this->dispatch($act, array_merge($defaults, $params), 'POST');
    }

    public function testEditLoadsPageAndLocksIt(): void
    {
        global $TEXT, $SUM, $DATE;

        $this->assertSame('edit', $this->dispatch('edit', ['id' => self::PAGE]));

        $this->assertSame(rawWiki(self::PAGE), $TEXT);
        $this->assertSame('', $SUM);
        $this->assertSame(filemtime(wikiFN(self::PAGE)), $DATE);
        $this->assertSame('jane', io_readFile(wikiLockFN(self::PAGE)));
        $this->assertStringContainsString('id="dw__editform"', $this->content());
    }

    public function testEditSection(): void
    {
        global $PRE, $TEXT, $SUF;
        $text = rawWiki(self::PAGE);
        $start = (int)strpos($text, '===== Section');

        $this->dispatch('edit', ['id' => self::PAGE, 'range' => ($start + 1) . '-']);

        $this->assertSame(substr($text, 0, $start), $PRE);
        $this->assertSame(substr($text, $start), $TEXT);
        $this->assertSame('', $SUF);
    }

    public function testEditOldRevision(): void
    {
        global $TEXT, $SUM, $lang;
        $rev = $this->addRevisions('old text', 'new text');

        $this->dispatch('edit', ['id' => self::PAGE, 'rev' => (string)$rev]);

        $this->assertSame('old text', $TEXT);
        $this->assertSame(sprintf($lang['restored'], dformat($rev)), $SUM);
    }

    public function testEditKeepsPostedText(): void
    {
        global $TEXT;

        $this->dispatchPost('edit', ['wikitext' => 'posted', 'summary' => 'my summary']);

        $this->assertSame('posted', $TEXT);
    }

    public function testEditNewPageUsesTemplate(): void
    {
        global $TEXT, $SUM, $lang;
        io_saveFile(dirname(wikiFN('fresh:new_page')) . '/_template.txt', 'Template for @PAGE@');

        $this->assertSame('edit', $this->dispatch('edit', ['id' => 'fresh:new_page']));

        $this->assertSame('Template for new page', $TEXT);
        $this->assertSame($lang['created'], $SUM);
    }

    public function testEditLockedPage(): void
    {
        global $conf, $lang;
        $this->lockByOther();

        $this->assertSame('locked', $this->dispatch('edit', ['id' => self::PAGE]));

        $html = $this->content();
        $this->assertStringContainsString($lang['lockedby'] . '</strong> john', $html);
        $this->assertStringContainsString('(' . round($conf['locktime'] / 60) . ' min)', $html);
        $this->assertStringContainsString('id="dw__editform"', $html);
        // the lock is kept
        $this->assertSame("john\n", io_readFile(wikiLockFN(self::PAGE)));
    }

    public function testEditWithoutWriteAccessIsRedirectedToSource(): void
    {
        global $INFO;
        $INFO = ['exists' => true, 'writable' => false];

        $this->assertSame('source', $this->newAction((new Edit())->checkPreconditions(...)));
    }

    public function testSourceShowsText(): void
    {
        $this->logout();
        global $TEXT;

        $this->assertSame('source', $this->dispatch('source', ['id' => self::PAGE]));
        $this->assertSame(rawWiki(self::PAGE), $TEXT);
        $this->assertStringContainsString('first', $this->content());
    }

    public function testShowRemovesOwnLock(): void
    {
        lock(self::PAGE);
        $this->assertFileExists(wikiLockFN(self::PAGE));

        $this->assertSame('show', $this->dispatch('show', ['id' => self::PAGE]));
        $this->assertFileDoesNotExist(wikiLockFN(self::PAGE));
    }

    public function testShowKeepsForeignLock(): void
    {
        $this->lockByOther();

        $this->dispatch('show', ['id' => self::PAGE]);
        $this->assertFileExists(wikiLockFN(self::PAGE));
    }

    public function testPreviewSavesDraft(): void
    {
        global $INFO;

        $this->assertSame('preview', $this->dispatchPost('preview', ['wikitext' => 'preview **bold**']));

        $this->assertFileExists($INFO['draft']);
        $html = $this->content();
        $this->assertStringContainsString('id="dw__editform"', $html);
        $this->assertStringContainsString('<strong>bold</strong>', $html);
    }

    public function testPreviewShowsDraftErrors(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('DRAFT_SAVE', 'BEFORE', null, function (Event $event) {
            if (is_array($event->data)) $event->data['errors'] = ['draft <failed>'];
            $event->preventDefault();
        });

        $this->assertSame('preview', $this->dispatchPost('preview', ['wikitext' => 'text']));
        $this->assertSame(['draft &lt;failed&gt;'], $this->messages);
    }

    public function testPreviewWithDraftsDisabled(): void
    {
        global $conf;
        $conf['usedraft'] = 0;

        $this->assertSame('preview', $this->dispatchPost('preview', ['wikitext' => 'text']));
        $this->assertSame([], $this->messages);
    }

    public function testDraftIsShownWhenAvailable(): void
    {
        global $INFO;
        $this->dispatchPost('preview', ['wikitext' => 'draft text']);
        $draft = $INFO['draft'];
        touch($draft, time() + 10); // newer than the page

        $this->assertSame('draft', $this->dispatch('draft', ['id' => self::PAGE]));
        $this->assertSame($draft, $INFO['draft']);
        $this->assertStringContainsString('draft text', $this->content());
    }

    public function testDraftdelDeletesDraft(): void
    {
        global $INFO;
        $this->dispatchPost('preview', ['wikitext' => 'draft text']);
        $draft = $INFO['draft'];

        $this->assertSame('show', $this->dispatchPost('draftdel'));
        $this->assertFileDoesNotExist($draft);
    }

    public function testDraftdelNeedsSecurityToken(): void
    {
        global $INFO;
        $this->dispatchPost('preview', ['wikitext' => 'draft text']);
        $draft = $INFO['draft'];

        $this->dispatchPost('draftdel', ['sectok' => 'wrong']);
        $this->assertFileExists($draft);
    }

    public function testCancelUnlocksAndDeletesDraft(): void
    {
        global $INFO;
        $this->dispatchPost('preview', ['wikitext' => 'draft text']);
        $draft = $INFO['draft'];
        lock(self::PAGE);

        $this->assertSame('show', $this->dispatchPost('cancel'));
        $this->assertFileDoesNotExist(wikiLockFN(self::PAGE));
        $this->assertFileDoesNotExist($draft);
    }

    public function testCancelAndRecoverAreAliases(): void
    {
        $this->assertSame('draftdel', $this->newAction((new Cancel())->preProcess(...)));
        $this->assertSame('edit', $this->newAction((new Recover())->preProcess(...)));
    }

    public function testSave(): void
    {
        lock(self::PAGE);

        $this->assertSame('show', $this->dispatchPost('save', [
            'wikitext' => 'saved text',
            'summary' => 'my change',
            'minor' => '1',
        ]));

        $this->assertSame('saved text', rawWiki(self::PAGE));
        $this->assertFileDoesNotExist(wikiLockFN(self::PAGE));
        $meta = p_get_metadata(self::PAGE, 'last_change');
        $this->assertIsArray($meta);
        $this->assertSame('my change', $meta['sum']);
        $this->assertSame(DOKU_CHANGE_TYPE_MINOR_EDIT, $meta['type']);
    }

    public function testSaveSection(): void
    {
        $this->dispatchPost('save', [
            'prefix' => "====== Title ======\n\nfirst\n\n.",
            'wikitext' => "===== Section =====\n\nchanged",
        ]);

        $this->assertSame("====== Title ======\n\nfirst\n\n===== Section =====\n\nchanged", rawWiki(self::PAGE));
    }

    /**
     * Record where a request would be redirected to instead of redirecting
     *
     * @return \ArrayObject<string, mixed>
     */
    private function catchRedirect(): \ArrayObject
    {
        global $EVENT_HANDLER;
        /** @var \ArrayObject<string, mixed> $opts */
        $opts = new \ArrayObject();
        $EVENT_HANDLER->register_hook('ACTION_SHOW_REDIRECT', 'BEFORE', null, function (Event $event) use ($opts) {
            if (is_array($event->data)) $opts->exchangeArray($event->data);
            $event->preventDefault();
        });
        return $opts;
    }

    public function testSaveRedirectsToPage(): void
    {
        $redirect = $this->catchRedirect();

        $this->assertSame('show', $this->dispatchPost('save', ['wikitext' => 'saved text']));
        $this->assertSame(['id' => self::PAGE, 'preact' => 'draftdel'], $redirect->getArrayCopy());
    }

    public function testSaveRedirectsToEditedSection(): void
    {
        $redirect = $this->catchRedirect();

        $this->dispatchPost('save', ['wikitext' => "== Section ==\ntext", 'hid' => 'my_section']);
        $this->assertSame('my_section', $redirect['fragment']);
    }

    public function testSaveRedirectsToSectionFromText(): void
    {
        $redirect = $this->catchRedirect();

        $this->dispatchPost('save', [
            'prefix' => "====== Title ======\n\nfirst\n\n.",
            'wikitext' => "===== Section =====\n\nchanged",
        ]);
        $this->assertSame('section', $redirect['fragment']);
    }

    public function testSaveNeedsSecurityToken(): void
    {
        $this->assertSame('preview', $this->dispatchPost('save', ['wikitext' => 'saved text', 'sectok' => 'wrong']));
        $this->assertStringNotContainsString('saved text', rawWiki(self::PAGE));
    }

    public function testSaveBlocksSpam(): void
    {
        global $lang;

        $this->assertSame('edit', $this->dispatchPost('save', ['wikitext' => 'zoosex']));
        $this->assertSame([$lang['wordblock']], $this->messages);
        $this->assertStringNotContainsString('zoosex', rawWiki(self::PAGE));
    }

    public function testSaveDetectsConflict(): void
    {
        $date = (string)(filemtime(wikiFN(self::PAGE)) - 10);

        $this->assertSame('conflict', $this->dispatchPost('save', ['wikitext' => 'mine', 'date' => $date]));
        $this->assertStringNotContainsString('mine', rawWiki(self::PAGE));
        $this->assertStringContainsString('mine', $this->content());
    }

    public function testRevertToRevision(): void
    {
        global $lang;
        $rev = $this->addRevisions('good', 'vandalized');

        $this->assertSame('show', $this->dispatchPost('revert', ['rev' => (string)$rev]));

        $this->assertSame('good', rawWiki(self::PAGE));
        $this->assertSame([sprintf($lang['restored'], dformat($rev))], $this->messages);
    }

    public function testRevertWithoutRevisionDeletesPage(): void
    {
        global $lang;

        $this->assertSame('show', $this->dispatchPost('revert'));

        $this->assertFileDoesNotExist(wikiFN(self::PAGE));
        $this->assertSame([$lang['deleted']], $this->messages);
    }

    public function testRevertToMissingRevision(): void
    {
        $this->assertSame('show', $this->dispatch('revert', ['id' => self::PAGE, 'rev' => '1000']));
        $this->assertFileExists(wikiFN(self::PAGE));
    }

    public function testRevertNeedsSecurityToken(): void
    {
        $this->assertSame('show', $this->dispatchPost('revert', ['sectok' => 'wrong']));
        $this->assertFileExists(wikiFN(self::PAGE));
    }

    public function testRevertBlocksSpam(): void
    {
        global $lang;
        $rev = $this->addRevisions('zoosex', 'clean');

        $this->assertSame('edit', $this->dispatchPost('revert', ['rev' => (string)$rev]));
        $this->assertSame('clean', rawWiki(self::PAGE));
        $this->assertSame([$lang['wordblock']], $this->messages);
    }

    public function testLockedPageShowsExpiry(): void
    {
        global $conf, $lang;
        $this->lockByOther();
        // locked 10 minutes ago
        $locktime = time() - 600;
        touch(wikiLockFN(self::PAGE), $locktime);
        clearstatcache();

        $this->dispatch('edit', ['id' => self::PAGE]);

        $this->assertStringContainsString(
            '<li><div class="li"><strong>' . $lang['lockedby'] . '</strong> ' . editorinfo('john') . '</div></li>' .
            '<li><div class="li"><strong>' . $lang['lockexpire'] . '</strong> ' .
            dformat($locktime + $conf['locktime']) . ' (' . round(($conf['locktime'] - 600) / 60) . ' min)</div></li>' .
            '</ul>' . DOKU_LF,
            $this->content()
        );
    }
}
