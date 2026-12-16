<?php

namespace dokuwiki\plugin\extension\test;

use dokuwiki\Extension\Event;
use dokuwiki\Extension\PluginController;
use dokuwiki\plugin\extension\Repository;
use dokuwiki\test\mock\LocalHttpServer;
use DokuWikiTest;
use splitbrain\PHPArchive\Archive;
use splitbrain\PHPArchive\Tar;
use splitbrain\PHPArchive\Zip;

/**
 * Runs the extension manager against a local stand-in for the plugin repository and download servers
 *
 * Requests to the repository API and to https://example.com/ are rewritten to the local server
 * (see httpserver/router.php for the repository data). Test extensions are named dwtest* and are
 * removed from lib/plugins and lib/tpl after each test.
 */
abstract class ExtensionTestCase extends DokuWikiTest
{
    /** @var string[] */
    protected $pluginsEnabled = ['extension'];

    protected static LocalHttpServer $server;

    /** directory with the archives the server offers for download */
    protected static string $archives;

    /** where requests to the repository API go, relative to the server */
    protected string $apiPath = '/api.php';

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        self::$archives = TMP_DIR . '/extension-archives';
        io_mkdir_p(self::$archives);
        self::createArchives();
        self::$server = new LocalHttpServer(__DIR__ . '/httpserver/router.php', [
            'EXTENSION_TEST_DIR' => self::$archives,
        ]);
    }

    public static function tearDownAfterClass(): void
    {
        self::$server->stop();
        parent::tearDownAfterClass();
    }

    public function setUp(): void
    {
        parent::setUp();
        global $EVENT_HANDLER, $conf;

        // a fresh repository with an empty cache
        self::setInaccessibleProperty(Repository::getInstance(), 'instance', null);
        foreach ((array)glob($conf['cachedir'] . '/*/*.repo') as $file) {
            unlink((string)$file);
        }
        @unlink(self::$archives . '/requests.log');

        $EVENT_HANDLER->register_hook('HTTPCLIENT_REQUEST_SEND', 'BEFORE', null, function (Event $event) {
            /** @var array{url: string} $data */
            $data = &$event->data;
            $data['url'] = str_replace(
                [Repository::EXTENSION_REPOSITORY_API, 'https://example.com/'],
                [self::$server->url . $this->apiPath, self::$server->url . '/'],
                $data['url']
            );
        });
    }

    public function tearDown(): void
    {
        foreach ([DOKU_PLUGIN, DOKU_INC . 'lib/tpl/'] as $dir) {
            foreach ((array)glob($dir . 'dwtest*', GLOB_ONLYDIR) as $installed) {
                io_rmdir((string)$installed, true);
            }
        }
        parent::tearDown();
    }

    /**
     * A language string of the extension manager
     */
    protected function lang(string $key, string|int ...$args): string
    {
        $helper = plugin_load('helper', 'extension');
        if (!$helper instanceof \helper_plugin_extension) throw new \RuntimeException('no extension helper');
        $text = (string)$helper->getLang($key);
        return $args ? vsprintf($text, $args) : $text;
    }

    /**
     * The requests the server got since the test started
     *
     * @return string[] method and URI
     */
    protected function requests(): array
    {
        $log = @file(self::$archives . '/requests.log', FILE_IGNORE_NEW_LINES);
        return $log === false ? [] : $log;
    }

    /**
     * The URL of an archive on the server, as the repository would announce it
     */
    protected function downloadUrl(string $file): string
    {
        return 'https://example.com/download/' . $file;
    }

    /**
     * Let the plugin controller see newly installed plugins as enabled, like the next request would
     */
    protected function registerPlugins(string ...$bases): void
    {
        /** @var PluginController $plugin_controller */
        global $plugin_controller;
        foreach ($bases as $base) {
            $plugin_controller->enable($base);
        }
    }

    /**
     * The info file of a test plugin or template
     *
     * @param array<string, string> $extra additional keys
     */
    protected static function info(string $base, string $date, array $extra = []): string
    {
        $info = [
            'base' => $base,
            'author' => 'Alice Example',
            'email' => 'alice@example.com',
            'date' => $date,
            'name' => ucfirst($base),
            'desc' => "Test extension $base",
            'url' => "https://www.dokuwiki.org/plugin:$base",
        ] + $extra;
        return implode('', array_map(static fn($key, $value) => "$key $value\n", array_keys($info), $info));
    }

    /**
     * @param array<string, string> $files path => content
     */
    protected static function archive(Archive $archive, string $name, array $files): void
    {
        $archive->create(self::$archives . '/' . $name);
        foreach ($files as $path => $content) {
            $archive->addData($path, $content);
        }
        $archive->close();
    }

    protected static function createArchives(): void
    {
        self::archive(new Tar(), 'dwtestalpha.tgz', [
            'dwtestalpha/plugin.info.txt' => self::info('dwtestalpha', '2026-11-01'),
            'dwtestalpha/script.js' => '// alpha',
            'dwtestalpha/old.js' => '// removed in the next version',
        ]);
        self::archive(new Tar(), 'dwtestalpha-next.tar.gz', [
            'dwtestalpha/plugin.info.txt' => self::info('dwtestalpha', '2026-12-01'),
            'dwtestalpha/script.js' => '// alpha, next version',
            'dwtestalpha/deleted.files' => "# outdated files\nold.js\n../../../conf/local.php\n",
        ]);
        self::archive(new Zip(), 'dwtestbeta.zip', [
            'dwtestbeta/plugin.info.txt' => self::info('dwtestbeta', '2026-10-01'),
            'dwtestbeta/style.css' => '/* beta */',
        ]);
        self::archive(new Tar(), 'dwtesttpl.tar', [
            'dwtesttpl/template.info.txt' => self::info('dwtesttpl', '2026-08-01'),
            'dwtesttpl/style.ini' => "[stylesheets]\n",
        ]);
        self::archive(new Zip(), 'dwtestmulti.zip', [
            'one/plugin.info.txt' => self::info('dwtestmultione', '2026-07-01'),
            'two/plugin.info.txt' => self::info('dwtestmultitwo', '2026-07-02'),
        ]);
        self::archive(new Tar(), 'dwtestnoinfo.tgz', [
            'dwtestnoinfo-main/script.js' => '// no info file',
        ]);
        self::archive(new Tar(), 'dwtestphp.tgz', [
            'dwtestphp/plugin.info.txt' => self::info('dwtestphp', '2026-06-01', ['phpmin' => '99.0']),
        ]);
        file_put_contents(self::$archives . '/broken.tgz', 'this is not an archive');
    }
}
