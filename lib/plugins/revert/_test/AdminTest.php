<?php

namespace dokuwiki\plugin\revert\test;

use dokuwiki\Input\Input;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\Group;

/**
 * Listing and reverting spam edits
 *
 * jane (group user) may edit, but not create, everything except the locked namespace.
 */
#[Group('plugin_revert')]
#[Group('plugins')]
class AdminTest extends DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        global $conf, $AUTH_ACL, $USERINFO;
        // every test edits the same pages
        self::setupDataDir();
        $conf['useacl'] = 1;
        $AUTH_ACL = ["*\t@ALL\t1", "*\t@user\t2", "locked:*\t@user\t1"];
        $_SERVER['REMOTE_USER'] = 'jane';
        $USERINFO = ['grps' => ['user']];

        saveWikiText('revert:spammed', 'SPAM two', 'edit');
        saveWikiText('revert:allspam', 'SPAM only', 'edit');
        saveWikiText('revert:clean', 'nothing to see', 'edit');
        saveWikiText('locked:spammed', 'locked SPAM', 'edit');
    }

    public function tearDown(): void
    {
        global $USERINFO;
        unset($_SERVER['REMOTE_USER']);
        $USERINFO = null;
        parent::tearDown();
    }

    /**
     * @param string[] $texts
     */
    private function saveRevisions(string $id, array $texts): void
    {
        foreach ($texts as $text) {
            $this->waitForTick(true);
            saveWikiText($id, $text, 'edit');
        }
    }

    /**
     * @param array<string, mixed> $request
     */
    private function html(array $request): string
    {
        global $INPUT;
        $_REQUEST = $request;
        $_POST = $request;
        $INPUT = new Input();

        $plugin = new \admin_plugin_revert();
        ob_start();
        $plugin->html();
        return (string)ob_get_clean();
    }

    public function testMenu(): void
    {
        $plugin = new \admin_plugin_revert();

        $this->assertSame(40, $plugin->getMenuSort());
        $this->assertFalse($plugin->forAdminOnly());
    }

    public function testShowsSearchForm(): void
    {
        $html = $this->html([]);

        $this->assertStringContainsString('<input type="text" name="filter" class="edit" value="" />', $html);
        $this->assertStringNotContainsString('name="revert[]"', $html);
    }

    public function testListsEditablePagesMatchingTheFilter(): void
    {
        $html = $this->html(['filter' => 'SPAM']);

        $this->assertStringContainsString('<input type="hidden" name="filter" value="SPAM" />', $html);
        $this->assertStringContainsString('name="revert[]" value="revert:spammed" checked="checked"', $html);
        $this->assertStringContainsString('name="revert[]" value="revert:allspam" checked="checked"', $html);
        $this->assertStringNotContainsString('value="revert:clean"', $html);
        $this->assertStringNotContainsString('value="locked:spammed"', $html);
        $this->assertStringContainsString('name="sectok"', $html);
    }

    public function testMinorEditsAreMarked(): void
    {
        $this->waitForTick(true);
        saveWikiText('revert:clean', 'nothing to see.', 'typo', true);

        $this->assertMatchesRegularExpression(
            '/<li class="minor">.{0,120}value="revert:clean"/',
            $this->html(['filter' => ''])
        );
    }

    public function testListsAllEditablePagesWithoutFilter(): void
    {
        $html = $this->html(['filter' => '']);

        $this->assertStringContainsString('value="revert:clean"', $html);
        $this->assertStringNotContainsString('value="locked:spammed"', $html);
    }

    public function testRevertsToLastCleanRevisionOrRemoves(): void
    {
        $this->saveRevisions('revert:spammed', ['clean text', 'SPAM one']);
        $this->saveRevisions('locked:spammed', ['locked clean', 'locked SPAM']);

        $html = $this->html([
            'filter' => 'SPAM',
            'revert' => ['locked:spammed', 'revert:spammed', 'revert:allspam'],
            'sectok' => getSecurityToken(),
        ]);

        $this->assertSame('clean text', rawWiki('revert:spammed'));
        $info = (new \dokuwiki\ChangeLog\PageChangeLog('revert:spammed'))->getCurrentRevisionInfo();
        $this->assertIsArray($info);
        $this->assertSame(DOKU_CHANGE_TYPE_REVERT, $info['type']);
        $this->assertSame('', rawWiki('revert:allspam'));
        $this->assertSame('locked SPAM', rawWiki('locked:spammed'));
        $this->assertStringContainsString('revert:spammed', $html);
        $this->assertStringContainsString('revert:allspam', $html);
        $this->assertStringNotContainsString('locked:spammed', $html);
    }

    public function testRevertNeedsSecurityToken(): void
    {
        $this->html(['filter' => 'SPAM', 'revert' => ['revert:spammed'], 'sectok' => 'wrong']);

        $this->assertSame('SPAM two', rawWiki('revert:spammed'));
    }
}
