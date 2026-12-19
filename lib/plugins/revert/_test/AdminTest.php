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

    /**
     * A language string of the plugin.
     */
    private function lang(string $key): string
    {
        return (new \admin_plugin_revert())->getLang($key);
    }

    public function testSearchFormHtml(): void
    {
        global $lang;
        $html = $this->html(['filter' => 'a "b"']);

        $this->assertStringStartsWith(
            (new \admin_plugin_revert())->locale_xhtml('intro')
            . '<form action="" method="post"><div class="no">'
            . '<label>' . $this->lang('filter') . ': </label>'
            . '<input type="text" name="filter" class="edit" value="a &quot;b&quot;" /> '
            . '<button type="submit">' . $lang['btn_search'] . '</button> '
            . '<span>' . $this->lang('note1') . '</span>'
            . '</div></form><br /><br /><hr /><br />',
            $html
        );
    }

    public function testListItemHtml(): void
    {
        global $lang;
        $this->waitForTick(true);
        saveWikiText('revert:spammed', 'SPAM <three>', 'more & more', true);
        $date = filemtime(wikiFN('revert:spammed'));

        $html = $this->html(['filter' => 'SPAM']);
        $this->assertStringContainsString(
            '<form action="" method="post"><div class="no"><input type="hidden" name="filter" value="SPAM" />'
            . '<div class="no"><input type="hidden" name="sectok" value="' . getSecurityToken() . '" /></div>' . NL
            . '<ul>'
            . '<li class="minor"><div class="li">'
            . '<input type="checkbox" name="revert[]" value="revert:spammed" checked="checked" id="revert__1" />'
            . ' <label for="revert__1">' . dformat((int)$date) . '</label> '
            . '<a href="' . wl('revert:spammed', 'do=diff') . '"><img src="' . DOKU_BASE . 'lib/images/diff.png"'
            . ' width="15" height="11" title="' . $lang['diff'] . '" alt="' . $lang['diff'] . '" /></a> '
            . '<a href="' . wl('revert:spammed', 'do=revisions') . '"><img src="' . DOKU_BASE
            . 'lib/images/history.png"'
            . ' width="12" height="14" title="' . $lang['btn_revs'] . '" alt="' . $lang['btn_revs'] . '" /></a> '
            . html_wikilink(':revert:spammed', 'revert:spammed') . ' – more &amp; more'
            . ' <span class="user">jane ' . clientIP(true) . '</span></div></li>'
            . '<li><div class="li">'
            . '<input type="checkbox" name="revert[]" value="revert:allspam" checked="checked" id="revert__2" />',
            $html
        );
        $this->assertStringEndsWith(
            '</div></li></ul><p><button type="submit">' . $this->lang('revert') . '</button> '
            . sprintf($this->lang('note2'), 'SPAM') . '</p></div></form>',
            $html
        );
    }

    public function testListUsesHeadingsWhenConfigured(): void
    {
        global $conf;
        $conf['useheading'] = 'navigation';
        saveWikiText('revert:spammed', "====== Title ======\nSPAM", 'edit');

        $html = $this->html(['filter' => 'SPAM']);
        $this->assertStringContainsString(html_wikilink(':revert:spammed') . ' – edit', $html);
    }

    public function testRevertOutput(): void
    {
        $this->saveRevisions('revert:spammed', ['clean text', 'SPAM one']);
        $clean = (new \dokuwiki\ChangeLog\PageChangeLog('revert:spammed'))->getRevisions(0, 1)[0];

        $html = $this->html([
            'filter' => 'SPAM',
            'revert' => ['revert:spammed', 'revert:allspam'],
            'sectok' => getSecurityToken(),
        ]);

        $this->assertStringEndsWith(
            '<hr /><br /><p>' . $this->lang('revstart') . '</p><ul>'
            . '<li><div class="li">' . sprintf($this->lang('reverted'), 'revert:spammed', $clean) . '</div></li>'
            . '<li><div class="li">' . sprintf($this->lang('removed'), 'revert:allspam') . '</div></li>'
            . '</ul><p>' . $this->lang('revstop') . '</p>',
            $html
        );
        $info = (new \dokuwiki\ChangeLog\PageChangeLog('revert:spammed'))->getCurrentRevisionInfo();
        $this->assertIsArray($info);
        $this->assertSame('old revision restored', $info['sum']);
    }

    public function testRevertWithoutCleanRevisionRestoresTheOldestSearchedOne(): void
    {
        // all old revisions contain the term: the oldest one is restored, spam included
        $this->saveRevisions('revert:spammed', ['SPAM a', 'SPAM b']);
        $this->html(['filter' => 'SPAM', 'revert' => ['revert:spammed'], 'sectok' => getSecurityToken()]);

        $this->assertSame('SPAM two', rawWiki('revert:spammed'));
    }

    public function testRevertNormalizesTheId(): void
    {
        $this->saveRevisions('revert:spammed', ['clean text', 'SPAM one']);
        $this->html(['filter' => 'SPAM', 'revert' => ['Revert:Spammed'], 'sectok' => getSecurityToken()]);

        $this->assertSame('clean text', rawWiki('revert:spammed'));
    }

    public function testOnlyTheConfiguredNumberOfOldRevisionsIsSearched(): void
    {
        // an anonymous subclass would break the plugin name, which comes from the class name
        $plugin = new \admin_plugin_revert();
        (new \ReflectionProperty($plugin, 'max_revs'))->setValue($plugin, 1);
        $this->saveRevisions('revert:spammed', ['clean text', 'SPAM one', 'SPAM current']);
        global $INPUT;
        $_REQUEST = $_POST = ['filter' => 'SPAM', 'revert' => ['revert:spammed'], 'sectok' => getSecurityToken()];
        $INPUT = new Input();
        ob_start();
        $plugin->html();
        ob_end_clean();

        // the only searched revision contains the term, so its text is restored
        $this->assertSame('SPAM one', rawWiki('revert:spammed'));
    }
}
