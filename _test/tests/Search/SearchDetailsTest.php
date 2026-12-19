<?php

namespace dokuwiki\test\Search;

use dokuwiki\Search\Collection\Term;
use dokuwiki\Search\Exception\IndexIntegrityException;
use dokuwiki\Search\Index\Lock;
use dokuwiki\Search\Indexer;
use dokuwiki\Search\MetadataSearch;
use dokuwiki\Search\Query\QueryEvaluator;
use dokuwiki\Search\Tokenizer;
use dokuwiki\test\Search\Collection\MockDirectCollection;
use dokuwiki\test\Search\Collection\MockFrequencyCollection;

/**
 * Edge cases of the indexer, the collections, the query evaluator, the page lookup and the tokenizer.
 */
class SearchDetailsTest extends \DokuWikiTest
{
    private function indexPage(string $id, string $text): void
    {
        saveWikiText($id, $text, 'created');
        (new Indexer())->addPage($id, true);
    }

    public function testDeletePageRemovesAllIndexedData(): void
    {
        $this->indexPage('sd:target', 'target page');
        $this->indexPage('sd:del', "====== Deleted Title ======\nuniqueword [[sd:target]]");
        $search = new MetadataSearch();
        $this->assertSame(['sd:del'], $search->backlinks('sd:target'));

        $messages = [];
        $indexer = (new Indexer())->setLogger(static function ($msg) use (&$messages) {
            $messages[] = $msg;
        });
        $this->assertTrue($indexer->deletePage('sd:del'));
        $this->assertSame(['Indexer: deleted sd:del from index'], $messages);
        $this->assertFileDoesNotExist(metaFN('sd:del', '.indexed'));

        $this->assertSame([], $search->backlinks('sd:target'), 'metadata is removed');
        $this->assertSame([], $search->pageLookup('Deleted Title', false, true), 'title is removed');
        $highlight = [];
        $this->assertSame([], (new \dokuwiki\Search\FulltextSearch())->pageSearch('uniqueword', $highlight));

        $messages = [];
        $this->assertFalse($indexer->deletePage('sd:del'));
        $this->assertSame(['Indexer: sd:del.indexed file does not exist, ignoring'], $messages);
    }

    public function testNeedsIndexingComparesTheVersionAndTheTime(): void
    {
        $indexer = new Indexer();
        $this->indexPage('sd:needs', 'text');
        $tag = metaFN('sd:needs', '.indexed');

        io_saveFile($tag, $indexer->getVersion() . "\n");
        touch($tag, time() + 10);
        clearstatcache();
        $this->assertFalse($indexer->needsIndexing('sd:needs'), 'whitespace around the version is ignored');

        io_saveFile($tag, 'old');
        touch($tag, time() + 10);
        clearstatcache();
        $this->assertTrue($indexer->needsIndexing('sd:needs'), 'another version');

        io_saveFile($tag, (string)$indexer->getVersion());
        touch($tag, time() - 100);
        touch(wikiFN('sd:needs'), time() - 50);
        clearstatcache();
        $this->assertTrue($indexer->needsIndexing('sd:needs'), 'page changed after indexing');
    }

    public function testAllPagesCanBeFilteredByExistence(): void
    {
        $this->indexPage('sd:keep', 'text');
        $this->indexPage('sd:gone', 'text');
        unlink(wikiFN('sd:gone'));

        $indexer = new Indexer();
        $this->assertContains('sd:gone', $indexer->getAllPages());
        $this->assertNotContains('sd:gone', $indexer->getAllPages(true));
        $this->assertContains('sd:keep', $indexer->getAllPages(true));
    }

    public function testRenameLogsAndReleasesTheLock(): void
    {
        $messages = [];
        $indexer = (new Indexer())->setLogger(static function ($msg) use (&$messages) {
            $messages[] = $msg;
        });
        $this->assertFalse($indexer->renamePage('sd:never', 'sd:other'));
        $this->assertSame(['Indexer: sd:never is not in the index, nothing to rename'], $messages);
        Lock::acquire('page');
        Lock::release('page');

        $this->indexPage('sd:from', 'renamed words');
        $this->indexPage('sd:to', 'existing words');
        $messages = [];
        $this->assertTrue($indexer->renamePage('sd:from', 'sd:to'));
        $this->assertSame(
            ['Indexer: deleted sd:to from index', 'Indexer: renamed sd:from to sd:to in index'],
            $messages
        );
        Lock::acquire('page');
        Lock::release('page');

        $highlight = [];
        $found = (new \dokuwiki\Search\FulltextSearch())->pageSearch('renamed', $highlight);
        $this->assertSame(['sd:to'], array_keys($found));
        $this->assertSame([], (new \dokuwiki\Search\FulltextSearch())->pageSearch('existing', $highlight));
    }

    public function testClearRemovesTheMetadataIndexes(): void
    {
        global $conf;
        $this->indexPage('sd:clear', '[[sd:target]] {{wiki:dokuwiki-128.png}}');
        foreach (['relation_references', 'relation_media'] as $key) {
            foreach (['_w', '_i', '_p'] as $suffix) {
                $this->assertFileExists($conf['indexdir'] . "/$key$suffix.idx");
            }
        }

        (new Indexer())->clear();
        foreach (['relation_references', 'relation_media'] as $key) {
            foreach (['_w', '_i', '_p'] as $suffix) {
                $this->assertFileDoesNotExist($conf['indexdir'] . "/$key$suffix.idx");
            }
        }
        $this->assertTrue((new Indexer())->isIndexEmpty());
    }

    public function testCheckIntegrityCoversTheMetadataIndexes(): void
    {
        global $conf;
        $this->indexPage('sd:integrity', '[[sd:target]]');
        (new Indexer())->checkIntegrity();

        unlink($conf['indexdir'] . '/relation_references_i.idx');
        $this->expectException(IndexIntegrityException::class);
        $this->expectExceptionMessage('Group 0: missing frequency index');
        (new Indexer())->checkIntegrity();
    }

    public function testMissingTokenIndexIsReported(): void
    {
        global $conf;
        $collection = new MockFrequencyCollection('ci_page', 'ci_w', 'ci_i', 'ci_pw');
        $collection->lock()->addEntity('p:a', ['apple', 'kiwi'])->unlock();
        unlink($conf['indexdir'] . '/ci_w4.idx');

        $this->expectException(IndexIntegrityException::class);
        $this->expectExceptionMessage('Group 4: missing token index');
        $collection->checkIntegrity();
    }

    public function testEntityAndReverseCountsAreChecked(): void
    {
        global $conf;
        $collection = new MockFrequencyCollection('cr_page', 'cr_w', 'cr_i', 'cr_pw');
        $collection->lock()->addEntity('p:a', ['apple'])->addEntity('p:b', ['apple'])->unlock();
        file_put_contents($conf['indexdir'] . '/cr_pw.idx', "x\n");

        $this->expectException(IndexIntegrityException::class);
        $this->expectExceptionMessage('Entity count (2) != reverse count (1)');
        $collection->checkIntegrity();
    }

    public function testReverseAssignmentsKeepTheGroups(): void
    {
        $collection = new MockFrequencyCollection('ra_page', 'ra_w', 'ra_i', 'ra_pw');
        $collection->lock()->addEntity('p:a', ['apple', 'apple', 'kiwi'])->unlock();
        $this->assertSame([5 => [0 => 0], 4 => [0 => 0]], $collection->getReverseAssignments('p:a'));

        // an unknown entity needs the lock, without it getRowID() returns null and the call fails
        $collection->lock();
        $this->assertSame([], $collection->getReverseAssignments('p:none'));
        $collection->unlock();
    }

    public function testDeletedEntitiesHaveNoData(): void
    {
        $collection = new MockFrequencyCollection('ed_page', 'ed_w', 'ed_i', 'ed_pw');
        $collection->lock()->addEntity('p:a', ['apple'])->addEntity('p:b', ['kiwi'])->addEntity('p:a', [])->unlock();
        $this->assertSame(['p:b'], $collection->getEntitiesWithData());

        $direct = new MockDirectCollection('edd_entity', 'edd_token');
        $direct->lock()->addEntity('p:a', ['Title'])->addEntity('p:b', ['Other'])->addEntity('p:a', [])->unlock();
        $this->assertSame(['p:b'], $direct->getEntitiesWithData());
    }

    public function testHistogramBoundaries(): void
    {
        $collection = new MockFrequencyCollection('hb_page', 'hb_w', 'hb_i', 'hb_pw');
        $collection->lock()->addEntity('p:a', ['apple', 'apple', 'kiwi', 'fig', 'xy'])->unlock();

        // equal counts have no fixed order
        $this->assertEquals(['apple' => 2, 'kiwi' => 1, 'fig' => 1], $collection->histogram());
        $this->assertEquals(['apple' => 2, 'kiwi' => 1, 'fig' => 1, 'xy' => 1], $collection->histogram(0, 0, 0));
        $this->assertSame(['apple' => 2], $collection->histogram(2, 2, 3));
        $this->assertEquals(['apple' => 2, 'kiwi' => 1, 'fig' => 1], $collection->histogram(1, 0, 3));
        $this->assertSame(['apple' => 2], $collection->histogram(2, 1));
        $this->assertSame(['apple' => 2], $collection->histogram(1, 0, 5));

        $direct = new MockDirectCollection('hbd_entity', 'hbd_token');
        $direct->lock()->addEntity('p:a', ['abc'])->addEntity('p:b', ['abc'])->addEntity('p:c', ['ab'])
            ->addEntity('p:d', ['abcdef'])->unlock();
        $this->assertSame(['abc' => 2, 'abcdef' => 1], $direct->histogram());
        $this->assertEquals(['abc' => 2, 'abcdef' => 1, 'ab' => 1], $direct->histogram(0, 0, 0));
        $this->assertSame(['abc' => 2], $direct->histogram(2, 2, 3));
        $this->assertSame(['abc' => 2], $direct->histogram(2, 1));
        $this->assertSame(['abcdef' => 1], $direct->histogram(1, 1, 4));
        $this->assertSame(['abcdef' => 1], $direct->histogram(1, 0, 6));
    }

    /**
     * @param array<string, int> $frequencies
     */
    private function term(string $word, array $frequencies): Term
    {
        $term = new Term($word);
        foreach ($frequencies as $page => $freq) $term->addMatch($page, $word, $freq);
        return $term;
    }

    /**
     * @param string[] $rpn
     * @param Term[] $terms
     * @return array<string, int>
     */
    private function evaluate(array $rpn, array $terms): array
    {
        $result = (new QueryEvaluator($rpn, $terms))->evaluate();
        ksort($result);
        return $result;
    }

    public function testEvaluatorOperandCombinations(): void
    {
        $terms = [
            'foo' => $this->term('foo', ['a:one' => 1, 'b:two' => 2]),
            'bar' => $this->term('bar', ['a:one' => 3, 'c:three' => 4]),
        ];
        $this->assertSame(
            ['a:one' => 4, 'b:two' => 2, 'c:three' => 4],
            $this->evaluate(['W+:foo', 'W+:bar', 'OR'], $terms)
        );
        $this->assertSame(['a:one' => 1], $this->evaluate(['N+:a', 'W+:foo', 'AND'], $terms), 'namespace on the left');
        $this->assertSame(['a:one' => 1, 'b:two' => 2], $this->evaluate(['W+:foo', 'W+:none', 'OR'], $terms));
        $this->assertSame(['a:one' => 3, 'c:three' => 4], $this->evaluate(['W+:none', 'W+:bar', 'OR'], $terms));
        $this->assertSame([], $this->evaluate(['W+:none', 'W+:other', 'OR'], $terms));
        $this->assertSame([], $this->evaluate(['W+:none', 'W+:other', 'AND'], $terms));
        $this->assertSame([], $this->evaluate(['W+:none', 'NOT'], $terms));
        $this->assertSame(['b:two' => 2], $this->evaluate(['W+:foo', 'N-:a', 'NOT', 'AND'], $terms));
        // negation on the left
        $this->assertSame(['b:two' => 2], $this->evaluate(['N-:a', 'NOT', 'W+:foo', 'AND'], $terms));
    }

    public function testEvaluatorNegatesAgainstAllPages(): void
    {
        $this->indexPage('neg:one', 'alpha');
        $this->indexPage('neg:two', 'beta');
        $terms = ['alpha' => $this->term('alpha', ['neg:one' => 1])];

        $result = $this->evaluate(['W-:alpha', 'NOT'], $terms);
        $this->assertArrayHasKey('neg:two', $result);
        $this->assertArrayNotHasKey('neg:one', $result);
        $this->assertSame(0, $result['neg:two']);

        $both = $this->evaluate(['W+:alpha', 'W-:alpha', 'NOT', 'OR'], $terms);
        $this->assertSame(1, $both['neg:one']);
        $this->assertSame(0, $both['neg:two']);
    }

    public function testPageLookupWithNamespaces(): void
    {
        foreach (['lk:apple', 'lk:sub:apple', 'other:apple', 'apple', 'lk:pear'] as $id) $this->indexPage($id, 'x');
        $search = new MetadataSearch();

        // shallow pages first, then alphabetically
        $this->assertSame(
            ['apple', 'lk:apple', 'other:apple', 'lk:sub:apple'],
            array_keys($search->pageLookup('apple'))
        );
        $this->assertSame(['lk:apple', 'lk:sub:apple'], array_keys($search->pageLookup('apple @lk')));
        $this->assertSame(['apple', 'other:apple'], array_keys($search->pageLookup('apple ^lk')));
        $this->assertSame([], $search->pageLookup('lk'), 'only the page name is matched');
        $this->assertSame(['lk:apple', 'lk:pear', 'lk:sub:apple'], array_keys($search->pageLookup('lk', true)));
        $this->assertSame([], $search->pageLookup('...'));
    }

    public function testPageLookupInTitles(): void
    {
        $this->indexPage('tl:page', "====== Fancy Heading ======\ntext");
        $this->indexPage('tl:other', "====== Fancy Other ======\ntext");
        $this->indexPage('xx:page', "====== Fancy Elsewhere ======\ntext");
        $search = new MetadataSearch();

        $this->assertSame([], $search->pageLookup('fancy'));
        $this->assertSame(
            ['tl:other' => 'Fancy Other', 'tl:page' => 'Fancy Heading', 'xx:page' => 'Fancy Elsewhere'],
            $search->pageLookup('fancy', false, true)
        );
        $this->assertSame(['xx:page'], array_keys($search->pageLookup('fancy ^tl', false, true)));
        $this->assertSame(['tl:other', 'tl:page'], array_keys($search->pageLookup('fancy @tl', false, true)));
    }

    public function testPageLookupEventSeesTheTitleFlag(): void
    {
        global $EVENT_HANDLER;
        $seen = null;
        $EVENT_HANDLER->register_hook('SEARCH_QUERY_PAGELOOKUP', 'BEFORE', null, static function ($event) use (&$seen) {
            /** @var array<string, mixed> $data */
            $data = $event->data;
            $seen = [$data['has_titles'], $data['in_title']];
        });
        (new MetadataSearch())->pageLookup('x');
        $this->assertSame([true, false], $seen);
    }

    public function testFilterPagesTimeLimitsAreInclusive(): void
    {
        saveWikiText('sd:time', 'x', 'created');
        touch(wikiFN('sd:time'), 1000000000);
        clearstatcache();
        $pages = ['sd:time' => 1];

        $this->assertSame($pages, MetadataSearch::filterPages($pages, true, 1000000000, 1000000000));
        $this->assertSame([], MetadataSearch::filterPages($pages, true, 1000000001));
        $this->assertSame([], MetadataSearch::filterPages($pages, true, null, 999999999));
    }

    public function testSearchTermValidity(): void
    {
        $this->assertFalse(Tokenizer::isValidSearchTerm('**'));
        $this->assertTrue(Tokenizer::isValidSearchTerm('7'));
        $this->assertTrue(Tokenizer::isValidSearchTerm('*42*'));
        $this->assertFalse(Tokenizer::isValidSearchTerm('a*'));
        $this->assertTrue(Tokenizer::isValidSearchTerm('abc*'));
    }

    public function testStopwordsComeFromTheLanguage(): void
    {
        $this->assertContains('the', Tokenizer::getStopwords());
        $this->assertSame([], array_diff(['the', 'and'], Tokenizer::getStopwords()));
    }
}
