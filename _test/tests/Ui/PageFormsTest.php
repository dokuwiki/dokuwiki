<?php

namespace dokuwiki\test\Ui;

use dokuwiki\Draft;
use dokuwiki\Extension\Event;
use dokuwiki\Search\Indexer;
use dokuwiki\Ui\Backlinks;
use dokuwiki\Ui\PageConflict;
use dokuwiki\Ui\PageDiff;
use dokuwiki\Ui\PageDraft;
use dokuwiki\Ui\PageView;

/**
 * Page views: draft and conflict forms, backlinks and the page itself.
 */
class PageFormsTest extends \DokuWikiTest
{
    use StartsWithTrait;

    public function setUp(): void
    {
        parent::setUp();
        global $ID, $INFO, $REV, $DATE_AT, $HIGH, $ACT;
        $ID = 'pf';
        $REV = '';
        $DATE_AT = '';
        $HIGH = '';
        $ACT = 'show';
        saveWikiText('pf', 'the current text', 'created');
        $INFO = array_merge(pageinfo(), ['client' => 'jane', 'prependTOC' => false]);
    }

    /**
     * @param callable(): void $show
     */
    private function render(callable $show): string
    {
        ob_start();
        $show();
        return (string)ob_get_clean();
    }

    /**
     * The diff PageDraft and PageConflict show below or above their form.
     */
    private function diffWith(string $text): string
    {
        $diff = (new PageDiff('pf'))->compareWith($text);
        $diff->preference('showIntro', false);
        return $this->render($diff->show(...));
    }

    public function testDraftForm(): void
    {
        global $lang;
        $draft = new Draft('pf', 'jane');
        io_saveFile($draft->getDraftFilename(), serialize(['prefix' => 'pre', 'text' => 'draft text', 'suffix' => '']));
        $date = time() + 10; // a draft older than the page is thrown away
        touch($draft->getDraftFilename(), $date);
        clearstatcache();

        $text = $draft->getDraftText();
        $html = $this->render(static fn() => (new PageDraft())->show());
        $draft->deleteDraft();

        $this->assertSame(
            p_locale_xhtml('draft') . $this->diffWith($text)
            . '<form id="dw__editform" action="' . wl('pf')
            . '" method="post" accept-charset="utf-8" class="doku_form">'
            . '<input type="hidden" name="sectok" value="" /><input type="hidden" name="id" value="pf" />'
            . '<input type="hidden" name="date" value="' . $date . '" />'
            . '<input type="hidden" name="wikitext" value="' . formText($text) . '" />'
            . '<div class="no"><div id="draft__status">' . $lang['draftdate'] . ' ' . dformat($date) . '</div>'
            . '<button name="do[recover]" value="1" type="submit" tabindex="1">' . $lang['btn_recover'] . '</button>'
            . '<button name="do[draftdel]" value="1" type="submit" tabindex="2">' . $lang['btn_draftdel'] . '</button>'
            . '<button name="do[show]" value="1" type="submit" tabindex="3">' . $lang['btn_cancel'] . '</button>'
            . '</div></form>',
            $html
        );
    }

    public function testConflictForm(): void
    {
        global $lang;
        $html = $this->render(static fn() => (new PageConflict('my <text>', 'my sum'))->show());

        $this->assertSame(
            p_locale_xhtml('conflict')
            . '<form id="dw__editform" action="' . wl('pf')
            . '" method="post" accept-charset="utf-8" class="doku_form">'
            . '<input type="hidden" name="sectok" value="" /><input type="hidden" name="id" value="pf" />'
            . '<input type="hidden" name="wikitext" value="my &lt;text&gt;" />'
            . '<input type="hidden" name="summary" value="my sum" /><div class="no">'
            . '<button name="do[save]" value="1" type="submit" accesskey="s">' . $lang['btn_save'] . '</button>'
            . '<button name="do[cancel]" value="1" type="submit">' . $lang['btn_cancel'] . '</button></div></form>'
            . '<br /><br /><br /><br />' . $this->diffWith('my <text>'),
            $html
        );
    }

    public function testBacklinks(): void
    {
        global $conf;
        saveWikiText('bl:one', '[[:pf]]', 'created');
        saveWikiText('bl:two', '====== Two ======' . "\n[[:pf]]", 'created');
        $indexer = new Indexer();
        $indexer->addPage('bl:one', true);
        $indexer->addPage('bl:two', true);

        $this->assertSame(
            p_locale_xhtml('backlinks') . '<ul class="idx">'
            . '<li><div class="li">' . html_wikilink(':bl:one', 'bl:one') . '</div></li>'
            . '<li><div class="li">' . html_wikilink(':bl:two', 'bl:two') . '</div></li></ul>',
            $this->render(static fn() => (new Backlinks())->show())
        );

        $conf['useheading'] = 'navigation';
        $this->assertStringContainsString(
            '<li><div class="li">' . html_wikilink(':bl:two') . '</div></li>',
            $this->render(static fn() => (new Backlinks())->show())
        );
    }

    public function testNoBacklinks(): void
    {
        global $lang, $ID;
        $ID = 'nobody:links:here'; // the search index survives between tests
        $this->assertSame(
            p_locale_xhtml('backlinks') . '<div class="level1"><p>' . $lang['nothingfound'] . '</p></div>',
            $this->render(static fn() => (new Backlinks())->show())
        );
    }

    public function testPreview(): void
    {
        global $INFO;
        $text = "====== Head ======\nsome **text**";
        $html = $this->render(static fn() => (new PageView($text))->show());

        // no section edit buttons in the preview
        $rendered = html_secedit((string)p_render('xhtml', p_get_instructions($text), $info), false);
        $this->assertSame(
            '<br id="scroll__here" />' . p_locale_xhtml('preview') . '<div class="preview"><div class="pad">'
            . $rendered . '<div class="clearer"></div></div></div>',
            $html
        );

        $INFO['prependTOC'] = true;
        $html = $this->render(static fn() => (new PageView($text))->show());
        $this->assertStringContainsString('<div class="preview"><div class="pad">' . tpl_toc(true) . $rendered, $html);
    }

    public function testCurrentPageWithHighlightAndSectionEdit(): void
    {
        global $HIGH, $INFO;
        saveWikiText(
            'pf',
            "====== Head ======\nthe current text\n===== Two =====\nmore\n===== Three =====\nend",
            'edited'
        );
        $HIGH = ['current'];

        $html = $this->render(static fn() => (new PageView())->show());
        $this->assertSame(html_hilight(html_secedit((string)p_wiki_xhtml('pf', '', true), true), ['current']), $html);
        $this->assertStringContainsString('<span class="search_hit">current</span>', $html);
        $this->assertStringContainsString('class="secedit', $html);

        $INFO['prependTOC'] = true;
        $html = $this->render(static fn() => (new PageView())->show());
        $this->assertStartsWith(tpl_toc(true), $html);
    }

    public function testOldRevisionShowsTheRevisionWarning(): void
    {
        global $REV, $EVENT_HANDLER;
        saveWikiText('pf', "====== Head ======\nold", 'edited');
        $REV = filemtime(wikiFN('pf'));
        $this->waitForTick(true);
        saveWikiText('pf', "====== Head ======\nnew", 'edited');

        $seen = null;
        $EVENT_HANDLER->register_hook(
            'HTML_SHOWREV_OUTPUT',
            'BEFORE',
            null,
            static function (Event $event) use (&$seen) {
                /** @var array{rev: int, date_at: string} $data */
                $data = $event->data;
                $seen = [$data['rev'], $data['date_at']];
            }
        );
        $html = $this->render(static fn() => (new PageView())->show());

        $this->assertSame([$REV, ''], $seen);
        $this->assertStartsWith(p_locale_xhtml('showrev'), $html);
        $this->assertStringContainsString('old', $html);
        $this->assertStringNotContainsString('class="secedit', $html);
    }

    public function testDateAtShowsTheRevisionWarning(): void
    {
        global $DATE_AT;
        $DATE_AT = time();
        $html = $this->render(static fn() => (new PageView())->show());
        $this->assertStartsWith(p_locale_xhtml('showrev'), $html);
    }
}
