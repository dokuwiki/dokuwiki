<?php

namespace dokuwiki\test\Ui;

use dokuwiki\Extension\Event;
use dokuwiki\Ui\Search;

/**
 * The HTML of the search result page, dokuwiki\Ui\Search::show().
 */
class SearchViewTest extends \DokuWikiTest
{
    use StartsWithTrait;

    private const MTIME = 1000000000;

    public function setUp(): void
    {
        parent::setUp();
        global $ID;
        $ID = 'start';
        foreach (['wiki:syntax', 'wiki:dokuwiki', 'ns1:deep:page', 'ns1:other', 'toplevel'] as $page) {
            saveWikiText($page, "Some text about foo bar for $page", 'created');
            touch(wikiFN($page), self::MTIME);
        }
        clearstatcache();
    }

    public function tearDown(): void
    {
        global $INPUT;
        foreach (['min', 'max', 'srt'] as $key) $INPUT->remove($key);
        parent::tearDown();
    }

    /**
     * Render the search page for a query.
     *
     * @param array<string, string> $lookup
     * @param array<string, int> $fulltext
     * @param array<string, string> $input
     */
    private function render(string $query, array $lookup = [], array $fulltext = [], array $input = []): string
    {
        global $QUERY, $INPUT;
        $QUERY = $query;
        foreach ($input as $key => $value) $INPUT->set($key, $value);

        ob_start();
        (new Search($lookup, $fulltext, ['foo']))->show();
        return (string)ob_get_clean();
    }

    /**
     * A link of the search assistance, as SearchState::getSearchLink() builds it.
     *
     * @param array<string, string> $extra
     */
    private function searchLink(string $query, string $label, array $extra = []): string
    {
        $params = array_merge(['do' => 'search', 'sf' => '1', 'q' => $query], $extra);
        return "<a href='" . wl('start', $params, false, '&') . "' >" . $label . '</a>';
    }

    /**
     * The HTML between the opening tag of the toggle with the given current label and its end.
     */
    private function toggle(string $html, string $current): string
    {
        $start = strpos($html, '<div class="toggle" aria-haspopup="true"><div class="current');
        while ($start !== false) {
            $end = (int)strpos($html, '</ul></div>', $start);
            $toggle = substr($html, $start, $end - $start + 11);
            if (str_contains($toggle, '>' . $current . '</div>')) return $toggle;
            $start = strpos($html, '<div class="toggle" aria-haspopup="true"><div class="current', $end);
        }
        $this->fail("no toggle with current option $current");
    }

    public function testIntroWithCreatePageLink(): void
    {
        global $lang;
        $html = $this->render('foo bar');

        $intro = str_replace(
            ['@QUERY@', '@SEARCH@', '@CREATEPAGEINFO@'],
            ['foo%20bar', 'foo bar', sprintf($lang['searchcreatepage'], html_wikilink(':foo_bar?do=edit', ':foo_bar'))],
            (string)p_locale_xhtml('searchpage')
        );
        $this->assertStartsWith($intro, $html);
    }

    public function testIntroEscapesTheQueryAndHidesCreateLinkWithoutPermission(): void
    {
        global $conf, $AUTH_ACL;
        $conf['useacl'] = 1;
        $AUTH_ACL = ['*	@ALL	1'];
        $html = $this->render('a&b');

        $intro = str_replace(
            ['@QUERY@', '@SEARCH@', '@CREATEPAGEINFO@'],
            ['a%26b', 'a&amp;b', ''],
            (string)p_locale_xhtml('searchpage')
        );
        $this->assertStartsWith($intro, $html);
    }

    public function testSearchFormKeepsRequestParameters(): void
    {
        global $lang;
        $html = $this->render('foo', [], [], ['min' => '1 week ago', 'max' => '2020-01-01', 'srt' => 'mtime']);

        $this->assertStringContainsString(
            '<form method="get" action="' . wl() . '" accept-charset="utf-8" class="doku_form search-results-form">',
            $html
        );
        $this->assertStringContainsString(
            '<input type="hidden" name="do" value="search" />'
            . '<input type="hidden" name="id" value="start" />'
            . '<input type="hidden" name="sf" value="1" />'
            . '<input type="hidden" name="min" value="1 week ago" />'
            . '<input type="hidden" name="max" value="2020-01-01" />'
            . '<input type="hidden" name="srt" value="mtime" />'
            . '<fieldset class="search-form">',
            $html
        );
        $this->assertStringContainsString('<input name="q" type="text" value="foo" />', $html);
        $this->assertStringContainsString('<button value="1" type="submit">' . $lang['btn_search']
            . '</button>', $html);
        $this->assertStringContainsString(
            '<div class="advancedOptions" style="display: none;" aria-hidden="true">',
            $html
        );
    }

    public function testFormWithoutOptionalParameters(): void
    {
        $html = $this->render('foo');
        $this->assertStringContainsString(
            '<input type="hidden" name="sf" value="1" /><fieldset class="search-form">',
            $html
        );
    }

    public function testFragmentOptionsForExactQuery(): void
    {
        global $lang;
        $html = $this->render('foo -bar');
        $toggle = $this->toggle($html, $lang['search_exact_match']);

        $this->assertStringStartsWith(
            '<div class="toggle" aria-haspopup="true"><div class="current">' . $lang['search_exact_match'] . '</div>',
            $toggle
        );
        $this->assertSame(
            '<div class="toggle" aria-haspopup="true"><div class="current">' . $lang['search_exact_match'] . '</div>'
            . '<ul aria-expanded="false">'
            . '<li class="active">' . $lang['search_exact_match'] . '</li>'
            . '<li >' . $this->searchLink('foo* -bar*', $lang['search_starts_with']) . '</li>'
            . '<li >' . $this->searchLink('*foo -*bar', $lang['search_ends_with']) . '</li>'
            . '<li >' . $this->searchLink('*foo* -*bar*', $lang['search_contains']) . '</li>'
            . '</ul></div>',
            $toggle
        );
    }

    public function testFragmentOptionsDetectActiveAndCustom(): void
    {
        global $lang;
        $toggle = $this->toggle($this->render('*foo*'), $lang['search_contains']);
        $this->assertStringStartsWith(
            '<div class="toggle" aria-haspopup="true"><div class="current changed">',
            $toggle
        );
        $this->assertStringContainsString('<li class="active">' . $lang['search_contains'] . '</li>', $toggle);
        $this->assertStringContainsString('<li >' . $this->searchLink('foo', $lang['search_exact_match'])
            . '</li>', $toggle);

        $this->assertStringContainsString('<li class="active">' . $lang['search_starts_with']
            . '</li>', $this->render('foo*'));
        $this->assertStringContainsString('<li class="active">' . $lang['search_ends_with']
            . '</li>', $this->render('*foo'));

        // mixed fragments are a custom match, which comes first
        $toggle = $this->toggle($this->render('foo* *bar'), $lang['search_custom_match']);
        $this->assertStringContainsString(
            '<ul aria-expanded="false"><li class="active">' . $lang['search_custom_match'] . '</li>'
            . '<li >' . $this->searchLink('foo bar', $lang['search_exact_match']) . '</li>',
            $toggle
        );
    }

    public function testNoFragmentOrNamespaceAssistanceForComplexQueries(): void
    {
        global $lang;
        // queries with "|" are left out: QueryParser::convert() warns about the OR token
        foreach (['(foo bar)', '"foo bar"'] as $query) {
            $html = $this->render($query, [], ['wiki:syntax' => 1]);
            $this->assertStringNotContainsString($lang['search_exact_match'], $html, $query);
        }
        $html = $this->render('(foo bar)', [], ['wiki:syntax' => 1]);
        $this->assertStringNotContainsString($lang['search_any_ns'], $html);
        $this->assertStringNotContainsString('@wiki', $html);
        // phrases still allow the namespace selector
        $this->assertStringContainsString($lang['search_any_ns'], $this->render('"foo bar"'));
    }

    public function testNamespaceSelectorWithoutNamespace(): void
    {
        global $lang;
        $results = ['wiki:syntax' => 3, 'wiki:dokuwiki' => 2, 'ns1:deep:page' => 1, 'toplevel' => 1];
        $toggle = $this->toggle($this->render('foo', [], $results), $lang['search_any_ns']);

        $this->assertSame(
            '<div class="toggle" aria-haspopup="true"><div class="current">' . $lang['search_any_ns'] . '</div>'
            . '<ul aria-expanded="false">'
            // the current option is not marked active here, unlike in the other toggles
            . '<li >' . $lang['search_any_ns'] . '</li>'
            . '<li >' . $this->searchLink('foo @wiki', 'wiki <bdi>(2)</bdi>') . '</li>'
            . '<li >' . $this->searchLink('foo @ns1', 'ns1 <bdi>(1)</bdi>') . '</li>'
            . '</ul></div>',
            $toggle
        );
    }

    public function testNamespaceSelectorWithNamespace(): void
    {
        global $lang;
        $results = ['ns1:deep:page' => 1, 'ns1:other' => 1];
        $toggle = $this->toggle($this->render('foo @ns1', [], $results), '@ns1');

        $this->assertSame(
            '<div class="toggle" aria-haspopup="true"><div class="current changed">@ns1</div>'
            . '<ul aria-expanded="false">'
            . '<li class="active">' . $this->searchLink('foo', $lang['search_any_ns']) . '</li>'
            . '<li >' . $this->searchLink('foo @ns1:deep', 'ns1:deep <bdi>(1)</bdi>') . '</li>'
            . '</ul></div>',
            $toggle
        );
    }

    public function testDateSelector(): void
    {
        global $lang;
        $toggle = $this->toggle($this->render('foo'), $lang['search_any_time']);
        $this->assertSame(
            '<div class="toggle" aria-haspopup="true"><div class="current">' . $lang['search_any_time'] . '</div>'
            . '<ul aria-expanded="false">'
            . '<li class="active">' . $lang['search_any_time'] . '</li>'
            . '<li >' . $this->searchLink('foo', $lang['search_past_7_days'], ['min' => '1 week ago']) . '</li>'
            . '<li >' . $this->searchLink('foo', $lang['search_past_month'], ['min' => '1 month ago']) . '</li>'
            . '<li >' . $this->searchLink('foo', $lang['search_past_year'], ['min' => '1 year ago']) . '</li>'
            . '</ul></div>',
            $toggle
        );

        $toggle = $this->toggle($this->render('foo', [], [], ['min' => '1 month ago']), $lang['search_past_month']);
        $this->assertStringStartsWith(
            '<div class="toggle" aria-haspopup="true"><div class="current changed">',
            $toggle
        );
        $this->assertStringContainsString('<li class="active">' . $lang['search_past_month'] . '</li>', $toggle);
        $this->assertStringContainsString('<li >' . $this->searchLink('foo', $lang['search_any_time'])
            . '</li>', $toggle);
    }

    public function testDateSelectorWithOnlyMax(): void
    {
        global $lang;
        $toggle = $this->toggle($this->render('foo', [], [], ['max' => '2020-01-01']), $lang['search_any_time']);
        $this->assertStringStartsWith(
            '<div class="toggle" aria-haspopup="true"><div class="current changed">',
            $toggle
        );
    }

    public function testSortTool(): void
    {
        global $lang;
        $toggle = $this->toggle($this->render('foo'), $lang['search_sort_by_hits']);
        $this->assertSame(
            '<div class="toggle" aria-haspopup="true"><div class="current">' . $lang['search_sort_by_hits'] . '</div>'
            . '<ul aria-expanded="false">'
            . '<li class="active">' . $lang['search_sort_by_hits'] . '</li>'
            . '<li >' . $this->searchLink('foo', $lang['search_sort_by_mtime'], ['srt' => 'mtime']) . '</li>'
            . '</ul></div>',
            $toggle
        );

        $toggle = $this->toggle($this->render('foo', [], [], ['srt' => 'mtime']), $lang['search_sort_by_mtime']);
        $this->assertStringStartsWith(
            '<div class="toggle" aria-haspopup="true"><div class="current changed">',
            $toggle
        );
        $this->assertStringContainsString('<li class="active">' . $lang['search_sort_by_mtime'] . '</li>', $toggle);
    }

    public function testPageLookupResults(): void
    {
        global $lang;
        $html = $this->render('foo', ['wiki:syntax' => 'Syntax', 'toplevel' => 'Top']);

        $this->assertStringContainsString(
            '<div class="search_quickresult"><h2>' . $lang['quickhits'] . ':</h2><ul class="search_quickhits">'
            . '<li>' . html_wikilink(':wiki:syntax', 'syntax (wiki)') . '</li>'
            . '<li>' . html_wikilink(':toplevel') . '</li>'
            . '</ul> <div class="clearer"></div></div>',
            $html
        );
    }

    public function testPageLookupUsesHeadingsWhenConfigured(): void
    {
        global $conf;
        $conf['useheading'] = 'navigation';
        $html = $this->render('foo', ['wiki:syntax' => 'Syntax']);
        $this->assertStringContainsString('<li>' . html_wikilink(':wiki:syntax') . '</li>', $html);
    }

    public function testPageLookupEventCanChangeTheItem(): void
    {
        $handler = static function (Event $event) {
            /** @var array{listItemContent: string[], page: string} $data */
            $data = &$event->data;
            $data['listItemContent'][] = ' (' . $data['page'] . ')';
        };
        $this->registerHandler('SEARCH_RESULT_PAGELOOKUP', $handler);
        $html = $this->render('foo', ['toplevel' => 'Top']);
        $this->assertStringContainsString('<li>' . html_wikilink(':toplevel') . ' (toplevel)</li>', $html);
    }

    public function testNothingFound(): void
    {
        global $lang;
        $this->assertStringEndsWith('<div class="nothing">' . $lang['nothingfound'] . '</div>', $this->render('foo'));
    }

    public function testFulltextResults(): void
    {
        global $lang;
        $html = $this->render('foo', [], ['wiki:syntax' => 2, 'toplevel' => 1]);

        $time = '<time datetime="' . date_iso8601(self::MTIME) . '" title="' . dformat(self::MTIME) . '">'
            . dformat(self::MTIME, '%f') . '</time>';
        $this->assertStringContainsString(
            '<div class="search_fulltextresult"><h2>' . $lang['search_fullresults']
                . ':</h2><dl class="search_results">'
            . '<div class="search_fullpage_result"><dt>' . html_wikilink(':wiki:syntax', null, ['foo']) . ' '
            . $this->searchLink('foo @wiki', '@wiki') . '</dt>'
            . '<dd class="meta"><span class="hits">2 ' . $lang['hits'] . '</span>, '
            . '<span class="lastmod">' . $lang['lastmod'] . '</span> ' . $time . '</dd>'
            . '<dd class="snippet">',
            $html
        );
        $this->assertStringContainsString(
            '<div class="search_fullpage_result"><dt>' . html_wikilink(':toplevel', null, ['foo']) . '</dt>'
            . '<dd class="meta"><span class="hits">1 ' . $lang['hits'] . '</span>, '
            . '<span class="lastmod">' . $lang['lastmod'] . '</span> ' . $time . '</dd><dd class="snippet">',
            $html
        );
        $this->assertStringEndsWith('</dd></div></dl></div>', $html);
    }

    public function testFulltextResultWithoutHitsAndInsideTheSearchedNamespace(): void
    {
        global $lang;
        $html = $this->render('foo @wiki', [], ['wiki:syntax' => 0]);
        $this->assertStringContainsString(
            '<dt>' . html_wikilink(':wiki:syntax', null, ['foo']) . '</dt>'
            . '<dd class="meta"><span class="lastmod">' . $lang['lastmod'] . '</span> ',
            $html
        );
    }

    public function testFulltextEventCanSetClassAndRow(): void
    {
        $handler = static function (Event $event) {
            $event->preventDefault();
            /** @var array<string, mixed> $data */
            $data = &$event->data;
            $data['class'] = 'media <doc>';
            $data['resultHeader'] = ['first', 'second'];
            $data['resultBody'] = ['meta' => 'about', 'extra' => 'more'];
        };
        $this->registerHandler('SEARCH_RESULT_FULLPAGE', $handler);
        $html = $this->render('foo', [], ['some:file.pdf' => 3]);

        $this->assertStringContainsString(
            '<div class="search_fullpage_result media &lt;doc&gt;"><dt>first second</dt>'
            . '<dd class="meta">about</dd><dd class="extra">more</dd></div>',
            $html
        );
    }

    public function testFulltextEventGetsPositionAndSnippetFlag(): void
    {
        $seen = [];
        $handler = static function (Event $event) use (&$seen) {
            $event->preventDefault();
            /** @var array<string, mixed> $data */
            $data = $event->data;
            $seen[] = [$data['page'], $data['score'], $data['position'], $data['showsnippet'], $data['highlight']];
        };
        $this->registerHandler('SEARCH_RESULT_FULLPAGE', $handler);
        $results = [];
        for ($i = 1; $i <= 16; $i++) $results["page$i"] = 20 - $i;
        $this->render('foo', [], $results);

        // FulltextSearch shows 15 snippets
        $this->assertCount(16, $seen);
        $this->assertSame(['page1', 19, 1, true, ['foo']], $seen[0]);
        $this->assertSame(['page15', 5, 15, true, ['foo']], $seen[14]);
        $this->assertSame(['page16', 4, 16, false, ['foo']], $seen[15]);
    }

    /**
     * Register a BEFORE handler for the test.
     */
    private function registerHandler(string $event, callable $handler): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook($event, 'BEFORE', null, $handler);
    }
}
