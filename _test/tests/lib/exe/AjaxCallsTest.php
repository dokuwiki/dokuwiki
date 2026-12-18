<?php

use dokuwiki\Draft;
use dokuwiki\Input\Input;
use dokuwiki\Search\Indexer;

/**
 * Search, suggestion, link wizard and draft calls of lib/exe/ajax.php
 */
class AjaxCallsTest extends DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        foreach (['wiki:syntax', 'wiki:dokuwiki', 'mailinglist'] as $id) {
            (new Indexer())->addPage($id);
        }
    }

    /**
     * @param array<string, string> $post
     */
    private function call(array $post, string $user = ''): string
    {
        $request = new TestRequest();
        if ($user !== '') $request->setServer('REMOTE_USER', $user);
        return $request->post($post, '/lib/exe/ajax.php')->getContent();
    }

    public function testQuickSearch(): void
    {
        global $lang;
        $html = $this->call(['call' => 'qsearch', 'q' => 'synt']);

        $this->assertStringStartsWith('<strong>' . $lang['quickhits'] . '</strong><ul><li>', $html);
        $this->assertStringContainsString('>syntax (wiki)</a></li>', $html);
        $this->assertStringEndsWith('</ul>', $html);
    }

    public function testQuickSearchWithoutResults(): void
    {
        $this->assertSame('', $this->call(['call' => 'qsearch', 'q' => 'nosuchpageanywhere']));
        $this->assertSame('', $this->call(['call' => 'qsearch', 'q' => '']));
    }

    public function testQuickSearchShowsTitles(): void
    {
        global $conf;
        $conf['useheading'] = 1;
        p_get_metadata('wiki:syntax', '', METADATA_RENDER_UNLIMITED);

        $this->assertStringContainsString('>Formatting Syntax</a>', $this->call(['call' => 'qsearch', 'q' => 'synt']));
    }

    public function testSuggestions(): void
    {
        $json = json_decode($this->call(['call' => 'suggestions', 'q' => 'Wiki']), true, 512, JSON_THROW_ON_ERROR);

        $this->assertSame(['wiki', ['dokuwiki'], [], []], $json);
        $this->assertSame('', $this->call(['call' => 'suggestions', 'q' => 'nosuchpageanywhere']));
    }

    public function testLinkWizardListsNamespace(): void
    {
        global $lang;
        $html = $this->call(['call' => 'linkwiz', 'q' => 'wiki:']);

        $this->assertStringStartsWith(
            '<div class="odd type_u"><a href="' . wl(':') . '" title=":" class="wikilink1">' .
            $lang['upperns'] . '</a>',
            $html
        );
        $this->assertStringContainsString('title="wiki:syntax" class="wikilink1">wiki:syntax</a>', $html);
        $this->assertStringContainsString('<div class="even type_f">', $html);
    }

    public function testLinkWizardFiltersNamespace(): void
    {
        $html = $this->call(['call' => 'linkwiz', 'q' => 'wiki:synt']);

        $this->assertStringContainsString('>wiki:syntax</a>', $html);
        $this->assertStringNotContainsString('>wiki:dokuwiki</a>', $html);
    }

    public function testLinkWizardSearchesTheIndex(): void
    {
        $pages = $this->call(['call' => 'linkwiz', 'q' => 'mailing']);
        $this->assertStringContainsString('<div class="odd type_f"><a href="' . wl('mailinglist') . '"', $pages);

        // a match in the namespace lists the namespace
        $dirs = $this->call(['call' => 'linkwiz', 'q' => 'wik']);
        $this->assertStringContainsString('type_d"><a href="' . wl('wiki:') . '" title="wiki:"', $dirs);
    }

    public function testDraftDelete(): void
    {
        global $INPUT, $conf;
        $conf['usedraft'] = 1;
        $_SERVER['REMOTE_USER'] = 'testuser';
        $INPUT = new Input();
        $token = getSecurityToken();
        $INPUT->post->set('wikitext', 'draft text');
        $draft = new Draft('ajax:draft', 'testuser');
        $draft->saveDraft();
        unset($_SERVER['REMOTE_USER']);

        $this->call(['call' => 'draftdel', 'id' => 'ajax:draft', 'sectok' => 'wrong'], 'testuser');
        $this->assertTrue($draft->isDraftAvailable());

        $this->call(['call' => 'draftdel', 'id' => 'ajax:draft', 'sectok' => $token], 'testuser');
        $this->assertFalse($draft->isDraftAvailable());
    }
}
