<?php

namespace dokuwiki\test;

use dokuwiki\Ajax;
use dokuwiki\Extension\Event;
use dokuwiki\Input\Input;
use DokuWikiTest;

/**
 * The builtin AJAX calls, called directly instead of through lib/exe/ajax.php
 */
class AjaxTest extends DokuWikiTest
{
    /** @var array<string, mixed>|null the data of the last page lookup */
    private ?array $lookup = null;

    /**
     * Run a call and return what it printed
     *
     * @param array<string, string> $post
     * @param array<string, string> $get
     */
    private function ajax(string $call, array $post = [], array $get = []): string
    {
        global $INPUT;
        $_POST = $post;
        $_GET = $get;
        $_REQUEST = array_merge($get, $post);
        $INPUT = new Input();

        ob_start();
        new Ajax($call);
        return (string)ob_get_clean();
    }

    /**
     * Answer page lookups with the given pages instead of asking the index
     *
     * @param array<string, string> $pages page id => title
     */
    private function fakeLookup(array $pages): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook(
            'SEARCH_QUERY_PAGELOOKUP',
            'BEFORE',
            null,
            function (Event $event) use ($pages) {
                /** @var array<string, mixed> $data */
                $data = $event->data;
                $this->lookup = $data;
                $event->result = $pages;
                $event->preventDefault();
            }
        );
    }

    /**
     * @return array<string, string>
     */
    private function manyPages(int $count): array
    {
        $pages = [];
        for ($i = 1; $i <= $count; $i++) {
            $pages[sprintf('many:p%02d', $i)] = 'Title ' . $i;
        }
        return $pages;
    }

    /**
     * A value of the last page lookup
     *
     * @phpstan-impure
     */
    private function looked(string $key): mixed
    {
        return $this->lookup[$key] ?? null;
    }

    public function testUnknownCallIsEscaped(): void
    {
        $this->assertSame("AJAX call '&lt;b&gt;' unknown!\n", $this->ajax('<b>'));
    }

    public function testUnknownCallCanBeHandled(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('AJAX_CALL_UNKNOWN', 'BEFORE', null, static function (Event $event) {
            $event->preventDefault();
        });
        $EVENT_HANDLER->register_hook('AJAX_CALL_UNKNOWN', 'AFTER', null, static function (Event $event) {
            echo 'handled ' . (is_string($event->data) ? $event->data : '');
        });

        $this->assertSame('handled mycall', $this->ajax('mycall'));
    }

    public function testQuickSearchAsksTheIndex(): void
    {
        global $conf;
        $this->fakeLookup(['start' => 'Start', 'wiki:syntax' => 'Syntax']);

        $html = $this->ajax('qsearch', [], ['q' => 'synt%61x']);
        $this->assertIsArray($this->lookup);
        $this->assertSame('syntax', $this->looked('id'), 'the query is url decoded and may come from GET');
        $this->assertTrue($this->looked('in_ns'));
        $this->assertFalse($this->looked('in_title'));
        $this->assertStringContainsString('>start</a></li>', $html, 'a root page has no namespace');
        $this->assertStringContainsString('>syntax (wiki)</a></li>', $html);

        $conf['useheading'] = 'navigation';
        $html = $this->ajax('qsearch', ['q' => 'syntax']);
        $this->assertTrue($this->looked('in_title'));
        $this->assertStringContainsString('>Start</a></li>', $html);
        $this->assertStringContainsString('>Syntax</a></li>', $html);
    }

    public function testQuickSearchShowsAtMost51Hits(): void
    {
        $this->fakeLookup($this->manyPages(51));
        $html = $this->ajax('qsearch', ['q' => 'p']);
        $this->assertSame(52, substr_count($html, '<li>'));
        $this->assertStringEndsWith('<li>...</li></ul>', $html);

        $this->fakeLookup($this->manyPages(50));
        $html = $this->ajax('qsearch', ['q' => 'p']);
        $this->assertSame(50, substr_count($html, '<li>'));
        $this->assertStringNotContainsString('<li>...</li>', $html);
    }

    public function testSuggestionsAreShortUniqueAndSorted(): void
    {
        $pages = ['b:zeta' => '', 'a:zeta' => '', 'alpha' => '', 'c:beta' => ''];
        for ($i = 1; $i <= 11; $i++) {
            $pages[sprintf('d:gamma%02d', $i)] = '';
        }
        $pages['e:omega'] = '';
        $this->fakeLookup($pages);

        $json = json_decode($this->ajax('suggestions', [], ['q' => 'Some Query']), true, 512, JSON_THROW_ON_ERROR);
        $this->assertIsArray($json);
        $this->assertSame('some_query', $json[0]);
        $this->assertSame('some_query', $this->looked('id'));

        $expected = ['alpha', 'beta'];
        for ($i = 1; $i <= 11; $i++) {
            $expected[] = sprintf('gamma%02d', $i);
        }
        $expected[] = 'zeta';
        // only the first 15 hits are used, so omega is missing, and zeta is listed once
        $this->assertSame($expected, $json[1]);
        $this->assertSame([], $json[2]);
        $this->assertSame([], $json[3]);
    }

    public function testLockReportsDraftErrors(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('DRAFT_SAVE', 'BEFORE', null, static function (Event $event) {
            /** @var array{errors: string[]} $data */
            $data = &$event->data;
            $data['errors'][] = 'no drafts today';
            $event->preventDefault();
        });

        $json = json_decode($this->ajax('lock', ['id' => 'ajax:lock', 'wikitext' => 'text']), true);
        $this->assertSame(['errors' => ['no drafts today'], 'lock' => '1', 'draft' => ''], $json);
    }

    public function testMediaNamespacesListOnlyTheNextLevel(): void
    {
        global $conf;
        io_saveFile($conf['mediadir'] . '/ajaxns/sub/deeper/file.png', 'x');
        io_saveFile($conf['mediadir'] . '/ajaxns/other/file.png', 'x');
        io_saveFile($conf['mediadir'] . '/ajaxns/top.png', 'x');

        $html = $this->ajax('medians', ['ns' => 'ajaxns']);
        $this->assertStringContainsString('<li class="media level2 closed">', $html);
        $this->assertStringContainsString('mediamanager.php?ns=ajaxns:sub" class="idx_dir">sub</a>', $html);
        $this->assertStringContainsString('mediamanager.php?ns=ajaxns:other" class="idx_dir">other</a>', $html);
        $this->assertStringNotContainsString('deeper', $html);
        $this->assertStringNotContainsString('top', $html);
    }

    public function testMediaListShowsTheFiles(): void
    {
        global $conf;
        touch($conf['mediadir'] . '/wiki/dokuwiki-128.png', 1_000_000);
        touch($conf['mediadir'] . '/wiki/test.svg', 2_000_000_000);
        clearstatcache();

        $natural = $this->ajax('medialist', ['ns' => 'wiki']);
        $recent = $this->ajax('medialist', ['ns' => 'wiki', 'recent' => '1']);
        $this->assertLessThan(strpos($natural, 'test.svg'), strpos($natural, 'dokuwiki-128.png'));
        $this->assertLessThan(strpos($recent, 'dokuwiki-128.png'), strpos($recent, 'test.svg'));

        $manager = $this->ajax('medialist', ['ns' => 'wiki', 'do' => 'media']);
        $this->assertStringContainsString('<div class="panelHeader">', $manager);
        $this->assertStringNotContainsString('<div class="panelHeader">', $natural);
    }

    public function testMediaUploadCreatesTheNamespace(): void
    {
        global $conf;
        $json = json_decode($this->ajax('mediaupload', ['ns' => 'Up NS'], ['qqfile' => 'sub:x.foo']), true);
        $this->assertIsArray($json);
        $this->assertSame('up_ns', $json['ns']);
        $this->assertDirectoryExists($conf['mediadir'] . '/up_ns/sub');
    }

    public function testMediaUploadNeedsUploadPermission(): void
    {
        global $conf, $AUTH_ACL;
        $conf['useacl'] = 1;
        $AUTH_ACL = ['*  @ALL  1'];

        $this->ajax('mediaupload', ['ns' => 'denied'], ['qqfile' => 'x.png']);
        $this->assertDirectoryDoesNotExist($conf['mediadir'] . '/denied');
    }

    public function testMediaUploadJoinsAllMessages(): void
    {
        global $MSG;
        $MSG = [['msg' => 'first. '], ['msg' => 'second.']];

        $json = json_decode($this->ajax('mediaupload', ['ns' => 'up'], ['qqfile' => 'x.foo']), true);
        $this->assertIsArray($json);
        $this->assertIsString($json['error']);
        $this->assertStringStartsWith('first. second.', $json['error']);
        $this->assertSame('up', $json['ns']);
    }

    public function testMediaUploadIgnoresFailedFiles(): void
    {
        $_FILES['qqfile'] = ['name' => 'x.png', 'tmp_name' => '/nonexistent', 'error' => 4];
        try {
            $json = json_decode($this->ajax('mediaupload', ['ns' => 'up']), true);
        } finally {
            unset($_FILES['qqfile']);
        }
        $this->assertSame(['error' => '', 'ns' => 'up'], $json);
    }

    public function testIndexListsOnlyTheNextLevel(): void
    {
        saveWikiText('ajaxidx:sub:deeper:page', 'text', 'test');
        saveWikiText('ajaxidx:page', 'text', 'test');

        $html = $this->ajax('index', ['idx' => 'ajaxidx']);
        $this->assertStringStartsWith(
            '<li class="closed"><div class="li"><a href="' . DOKU_BASE . 'doku.php?idx=ajaxidx%3Asub"',
            $html
        );
        $this->assertStringContainsString(
            '<li class="level2" ><div class="li">' . html_wikilink('ajaxidx:page'),
            $html
        );
        $this->assertStringNotContainsString('deeper', $html);
    }

    public function testLinkWizardSearchesTitles(): void
    {
        global $conf;
        $this->fakeLookup(['wiki:syntax' => 'Formatting Syntax', 'wiki:sub:page' => '']);

        $html = $this->ajax('linkwiz', ['q' => ' :syn ']);
        $this->assertSame('syn', $this->looked('id'), 'the query is trimmed');
        $this->assertFalse($this->looked('in_title'));
        $this->assertStringContainsString(
            '<div class="odd type_f"><a href="' . wl('wiki:syntax') . '" title="wiki:syntax" class="wikilink1">' .
            'wiki:syntax</a><span>Formatting Syntax</span></div>',
            $html
        );
        $this->assertStringContainsString(
            '<div class="even type_f"><a href="' . wl('wiki:sub:page') . '" title="wiki:sub:page" class="wikilink1">' .
            'wiki:sub:page</a></div>',
            $html
        );

        foreach (['1', 'content'] as $useheading) {
            $conf['useheading'] = $useheading;
            $this->ajax('linkwiz', ['q' => 'syn']);
            $this->assertTrue($this->looked('in_title'), $useheading);
        }
        $conf['useheading'] = 'navigation';
        $this->ajax('linkwiz', ['q' => 'syn']);
        $this->assertFalse($this->looked('in_title'));
    }

    public function testLinkWizardListsMatchingNamespaces(): void
    {
        $this->fakeLookup(['sub:page' => '', 'other:sub:page' => '', 'sub:two' => '']);

        $html = $this->ajax('linkwiz', ['q' => 'sub']);
        $this->assertSame(
            '<div class="odd type_d"><a href="' . wl('sub:') . '" title="sub:" class="wikilink1">sub:</a></div>' .
            '<div class="even type_d"><a href="' . wl('other:sub:') . '" title="other:sub:" class="wikilink1">' .
            'other:sub:</a></div>',
            $html
        );
    }

    public function testLinkWizardBrowsesANamespace(): void
    {
        global $lang;
        saveWikiText('lw:sub:page', 'text', 'test');
        saveWikiText('lw:apple', 'text', 'test');
        saveWikiText('lw:banana', 'text', 'test');

        $html = $this->ajax('linkwiz', ['q' => 'lw:a']);
        $this->assertSame(
            '<div class="odd type_u"><a href="' . wl(':') . '" title=":" class="wikilink1">' .
            $lang['upperns'] . '</a></div>' .
            '<div class="even type_f"><a href="' . wl('lw:apple') . '" title="lw:apple" class="wikilink1">' .
            'lw:apple</a></div>',
            $html
        );

        $html = $this->ajax('linkwiz', ['q' => 'lw:sub:']);
        $this->assertStringStartsWith(
            '<div class="odd type_u"><a href="' . wl('lw:') . '" title="lw:" class="wikilink1">',
            $html
        );
    }
}
