<?php

namespace dokuwiki\test\Search;

use dokuwiki\Extension\Event;
use dokuwiki\Search\FulltextSearch;
use dokuwiki\Search\Indexer;

/**
 * The fulltext search and its snippets, dokuwiki\Search\FulltextSearch.
 */
class FulltextSearchTest extends \DokuWikiTest
{
    /**
     * @param string[] $highlight
     */
    private function snippet(string $text, array $highlight): string
    {
        saveWikiText('ft:snippet', $text, 'created');
        $snippet = (new FulltextSearch())->snippet('ft:snippet', $highlight);
        $this->assertIsString($snippet);
        return $snippet;
    }

    private function hit(string $word): string
    {
        return '<strong class="search_hit">' . $word . '</strong>';
    }

    public function testShortTextIsTheWholeSnippet(): void
    {
        $this->assertSame(
            'a short text with ' . $this->hit('foo') . ' &amp; ' . $this->hit('FOO') . ' inside',
            $this->snippet('a short text with foo & FOO inside', ['foo', ''])
        );
    }

    public function testSoftHyphensAreRemoved(): void
    {
        $this->assertSame($this->hit('longword'), $this->snippet("long\u{AD}word", ['longword']));
    }

    public function testContextAroundAMatchInALongText(): void
    {
        $before = str_repeat('a ', 60);
        $after = str_repeat(' b', 60);
        $this->assertSame(
            str_repeat('a ', 25) . $this->hit('foo') . str_repeat(' b', 25),
            $this->snippet($before . 'foo' . $after, ['foo'])
        );
    }

    public function testShortContextOnOneSideGivesMoreToTheOther(): void
    {
        $this->assertSame(
            'x ' . $this->hit('foo') . str_repeat(' b', 49),
            $this->snippet('x foo' . str_repeat(' b', 100), ['foo'])
        );
        $this->assertSame(
            str_repeat('a ', 49) . $this->hit('foo') . ' y',
            $this->snippet(str_repeat('a ', 100) . 'foo y', ['foo'])
        );
    }

    public function testDistantMatchesGiveSeparateSnippets(): void
    {
        $filler = str_repeat(' c', 150) . ' ';
        $context = str_repeat(' c', 25);
        $this->assertSame(
            str_repeat('c ', 25) . $this->hit('foo') . $context . '... ' . str_repeat('c ', 25) . $this->hit('bar')
                . $context,
            $this->snippet($filler . 'foo' . $filler . 'bar' . $filler, ['foo', 'bar'])
        );
    }

    public function testNearbyMatchesShareOneSnippet(): void
    {
        $filler = str_repeat(' c', 100) . ' ';
        $context = str_repeat(' c', 25);
        $this->assertSame(
            str_repeat('c ', 25) . $this->hit('foo') . ' some words ' . $this->hit('bar') . ' and ' . $this->hit('baz')
                . $context,
            $this->snippet($filler . 'foo some words bar and baz' . $filler, ['foo', 'bar', 'baz'])
        );
    }

    public function testAtMostFourSnippets(): void
    {
        $filler = str_repeat(' c', 100) . ' ';
        $html = $this->snippet(str_repeat('foo' . $filler, 6), ['foo']);
        $this->assertSame(4, substr_count($html, $this->hit('foo')));
        $this->assertSame(3, substr_count($html, '... '));
    }

    public function testWildcardHighlights(): void
    {
        $this->assertSame(
            // only the given part of the word is marked
            $this->hit('foo') . 'bar and bar' . $this->hit('foo') . ' but not bar',
            $this->snippet('foobar and barfoo but not bar', ['foo*', '*foo'])
        );
    }

    public function testEventCanProvideTheSnippet(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('FULLTEXT_SNIPPET_CREATE', 'BEFORE', null, static function (Event $event) {
            $event->preventDefault();
            /** @var array{id: string, highlight: string[], snippet: string} $data */
            $data = &$event->data;
            $data['snippet'] = 'mine for ' . $data['id'] . ' ' . implode(',', $data['highlight']);
        });
        $this->assertSame('mine for ft:snippet foo', $this->snippet('foo', ['foo']));
    }

    public function testPageSearchSortsByHitsOrModificationTime(): void
    {
        $indexer = new Indexer();
        foreach (['ft:one' => 'apple', 'ft:two' => 'apple apple apple', 'ft:three' => 'apple apple'] as $id => $text) {
            saveWikiText($id, $text, 'created');
            $indexer->addPage($id, true);
        }
        touch(wikiFN('ft:one'), 3000);
        touch(wikiFN('ft:two'), 1000);
        touch(wikiFN('ft:three'), 2000);
        clearstatcache();

        $search = new FulltextSearch();
        $highlight = [];
        $this->assertSame(['ft:two' => 3, 'ft:three' => 2, 'ft:one' => 1], $search->pageSearch('apple', $highlight));
        $this->assertSame(['apple'], $highlight);
        $this->assertSame(['ft:one', 'ft:three', 'ft:two'], array_keys($search->pageSearch(
            'apple',
            $highlight,
            'mtime'
        )));
        $this->assertSame(['ft:one', 'ft:three'], array_keys($search->pageSearch('apple', $highlight, 'mtime', 1500)));
        $this->assertSame([], $search->pageSearch('-apple', $highlight));
        $this->assertSame([], $search->pageSearch('', $highlight));
        $this->assertSame(['ft:two' => 3], $search->pageSearch('apple a -ft', $highlight, null, null, 1500));
    }

    public function testMaxSnippets(): void
    {
        $search = new FulltextSearch();
        $this->assertSame(15, $search->getMaxSnippets());
        $search->setMaxSnippets(3);
        $this->assertSame(3, $search->getMaxSnippets());
    }
}
