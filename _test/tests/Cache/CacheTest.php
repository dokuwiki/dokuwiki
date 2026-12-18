<?php

namespace dokuwiki\test\Cache;

use dokuwiki\Cache\Cache;
use dokuwiki\Cache\CacheInstructions;
use dokuwiki\Cache\CacheParser;
use dokuwiki\Cache\CacheRenderer;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

/**
 * Cache statistics and the stored data of the instruction and parser caches
 */
class CacheTest extends \DokuWikiTest
{
    // the statistics are kept in a static variable once loaded
    #[RunInSeparateProcess]
    public function testStatisticsAreCountedPerExtension(): void
    {
        global $conf;
        $conf['allowdebug'] = 1;
        $file = $conf['cachedir'] . '/cache_stats.txt';
        io_saveFile($file, ".other,5,3\n.stats,1,1");

        $cache = new Cache('cache-stats-test', '.stats');
        $cache->storeCache('data');
        $this->assertTrue($cache->useCache());
        $this->assertFalse($cache->useCache(['age' => -1]));

        $this->assertSame(".other,5,3\n.stats,3,2", io_readFile($file));
    }

    public function testInstructionsAreRestored(): void
    {
        $instructions = [['cdata', ["line\r\nbreak"]], (object)['key' => 'value']];
        $cache = new CacheInstructions('cache-test', wikiFN('cache:test'));

        $this->assertTrue($cache->storeCache($instructions));
        $this->assertEquals($instructions, $cache->retrieveCache());
    }

    public function testParserCacheNeedsSource(): void
    {
        $cache = new CacheParser('cache-test', wikiFN('cache:missing'), 'xhtml');
        $cache->storeCache('data');

        $this->assertFalse($cache->useCache());
    }

    public function testRendererCacheChecksMetadataAndLinks(): void
    {
        global $conf;
        saveWikiText('cache:renderer', '[[cache:target]]', 'create');
        p_get_metadata('cache:renderer', '', METADATA_RENDER_UNLIMITED);
        $cache = new CacheRenderer('cache:renderer', wikiFN('cache:renderer'), 'xhtml');
        $cache->storeCache('rendered');
        $purge = $conf['cachedir'] . '/purgefile';

        // newer than everything it depends on
        touch($cache->cache, time() + 10);
        touch($purge, time() - 10);
        clearstatcache();
        $this->assertTrue($this->freshRenderer()->useCache());

        // links may have changed since the cache was made, the metadata is refreshed and still matches
        touch($purge, time() + 20);
        clearstatcache();
        $this->assertTrue($this->freshRenderer()->useCache());

        // metadata newer than the cache
        touch($purge, time() - 10);
        touch(metaFN('cache:renderer', '.meta'), time() + 30);
        clearstatcache();
        $this->assertFalse($this->freshRenderer()->useCache());
    }

    public function testRendererCacheWithoutPage(): void
    {
        $cache = new CacheRenderer('', mediaFN('wiki:dokuwiki-128.png'), 'xhtml');
        $cache->storeCache('rendered');
        touch($cache->cache, time() + 10);
        clearstatcache();

        $this->assertTrue((new CacheRenderer('', mediaFN('wiki:dokuwiki-128.png'), 'xhtml'))->useCache());
    }

    private function freshRenderer(): CacheRenderer
    {
        return new CacheRenderer('cache:renderer', wikiFN('cache:renderer'), 'xhtml');
    }
}
