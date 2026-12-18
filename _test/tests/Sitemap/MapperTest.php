<?php

namespace dokuwiki\test\Sitemap;

use dokuwiki\Extension\Event;
use dokuwiki\Search\Indexer;
use dokuwiki\Sitemap\Mapper;
use DokuWikiTest;

/**
 * Generating the sitemap from the page index
 */
class MapperTest extends DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        global $conf, $AUTH_ACL;
        // every test builds its own index and sitemap
        self::setupDataDir();
        $conf['sitemap'] = 1;
        $conf['compression'] = 0;
        $conf['hidepages'] = '^:hidden:';
        $AUTH_ACL = ["*\t@ALL\t1", "private:*\t@ALL\t0"];
        foreach (['sitemap:page', 'hidden:page', 'private:page'] as $id) {
            saveWikiText($id, 'text', 'create');
            (new Indexer())->addPage($id);
        }
        // indexed, but deleted outside DokuWiki later
        saveWikiText('sitemap:gone', 'text', 'create');
        (new Indexer())->addPage('sitemap:gone');
        unlink(wikiFN('sitemap:gone'));
    }

    public function testGeneratesPublicPages(): void
    {
        $this->assertTrue(Mapper::generate());

        $xml = (string)file_get_contents(Mapper::getFilePath());
        $this->assertStringStartsWith(
            '<?xml version="1.0" encoding="UTF-8"?>' . NL .
            '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . NL,
            $xml
        );
        $this->assertStringContainsString('<loc>' . wl('sitemap:page', '', true) . '</loc>', $xml);
        $this->assertStringNotContainsString('hidden', $xml);
        $this->assertStringNotContainsString('private', $xml);
        $this->assertStringNotContainsString('gone', $xml);
        $this->assertStringEndsWith('</urlset>' . NL, $xml);
    }

    public function testUpToDateSitemapIsKept(): void
    {
        global $conf;
        $this->assertTrue(Mapper::generate());
        $this->assertFalse(Mapper::generate());

        // older than the configured number of days
        touch(Mapper::getFilePath(), time() - 2 * 86400);
        clearstatcache();
        $this->assertTrue(Mapper::generate());

        $conf['sitemap'] = 3;
        $this->assertFalse(Mapper::generate());
    }

    public function testDisabled(): void
    {
        global $conf;
        $conf['sitemap'] = 0;
        $this->assertFalse(Mapper::generate());

        $conf['sitemap'] = 'daily';
        $this->assertFalse(Mapper::generate());
        $this->assertFileDoesNotExist(Mapper::getFilePath());
    }

    public function testCompressedSitemap(): void
    {
        global $conf;
        $conf['compression'] = 'gz';

        $this->assertTrue(Mapper::sitemapIsCompressed());
        $this->assertStringEndsWith('/sitemap.xml.gz', Mapper::getFilePath());
        $this->assertTrue(Mapper::generate());
        $this->assertStringContainsString('<urlset', (string)io_readFile(Mapper::getFilePath()));

        $conf['compression'] = 'bz2';
        $this->assertTrue(Mapper::sitemapIsCompressed());
        $conf['compression'] = 0;
        $this->assertFalse(Mapper::sitemapIsCompressed());
        $this->assertStringEndsWith('/sitemap.xml', Mapper::getFilePath());
    }

    public function testPluginsCanChangeTheItems(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('SITEMAP_GENERATE', 'BEFORE', null, static function (Event $event) {
            /** @var array{items: array<mixed>} $data */
            $data = &$event->data;
            $data['items'] = [];
        });

        $this->assertTrue(Mapper::generate());
        $this->assertStringNotContainsString('<url>', (string)file_get_contents(Mapper::getFilePath()));
    }

    public function testPluginsCanPreventSaving(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('SITEMAP_GENERATE', 'BEFORE', null, static function (Event $event) {
            $event->preventDefault();
        });

        // the plugin decides the result, nothing set means null
        $this->assertNotTrue(Mapper::generate());
        $this->assertFileDoesNotExist(Mapper::getFilePath());
    }

    public function testPingIsHandledByPlugins(): void
    {
        global $EVENT_HANDLER;
        $urls = [];
        $EVENT_HANDLER->register_hook('SITEMAP_PING', 'BEFORE', null, static function (Event $event) use (&$urls) {
            /** @var array{ping_urls: array<string, string>} $data */
            $data = $event->data;
            $urls = $data['ping_urls'];
            $event->preventDefault(); // no requests to the search engines
        });

        $this->assertTrue(Mapper::pingSearchEngines());
        $encoded = urlencode(wl('', ['do' => 'sitemap'], true, '&'));
        $this->assertSame([
            'google' => 'https://www.google.com/ping?sitemap=' . $encoded,
            'yandex' => 'https://webmaster.yandex.com/ping?sitemap=' . $encoded,
        ], $urls);
    }
}
