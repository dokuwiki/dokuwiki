<?php

namespace dokuwiki\plugin\config\test;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\DataProvider;
use dokuwiki\HTTP\DokuHTTPClient;
use dokuwiki\test\mock\LocalHttpServer;
use dokuwiki\plugin\config\core\Configuration;
use dokuwiki\plugin\config\core\Setting\SettingFieldset;
use dokuwiki\plugin\config\core\Setting\SettingHidden;

/**
 * Ensure config options have documentation
 *
 * The links point to dokuwiki.org, but the pages are fetched from a local stand-in (docserver/) that knows
 * the documented pages: a new option needs its page added to docserver/pages.txt.
 */
#[Group('plugin_config')]
#[Group('admin_plugins')]
#[Group('plugins')]
#[Group('bundled_plugins')]
class DocumentationTest extends \DokuWikiTest
{
    private const DOCS = 'https://www.dokuwiki.org/';

    private static LocalHttpServer $server;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        self::$server = new LocalHttpServer(__DIR__ . '/docserver/router.php');
    }

    public static function tearDownAfterClass(): void
    {
        self::$server->stop();
        parent::tearDownAfterClass();
    }

    /**
     * @return \Generator|array[]
     */
    public static function provideSettings()
    {
        $configuration = new Configuration();

        foreach ($configuration->getSettings() as $setting) {
            if (is_a($setting, SettingHidden::class)) continue;
            if (is_a($setting, SettingFieldset::class)) continue;

            $key = $setting->getKey();
            $pretty = $setting->getPrettyKey();
            if (!preg_match('/ href="(.*?)"/', $pretty, $m)) continue;
            $url = $m[1];

            yield [$key, $url];
        }
    }

    /**
     * @param string $key Settingskey
     * @param string $url Documentation URL
     */
    #[DataProvider('provideSettings')]
    public function testDocs($key, $url)
    {
        $this->assertStringStartsWith(self::DOCS, $url);
        $http = new DokuHTTPClient();
        $check = $http->get(self::$server->url . '/' . substr($url, strlen(self::DOCS)));
        $msg = "Setting '$key' should have documentation at $url.";
        // a missing DokuWiki page answers 404, and then get() returns false
        $this->assertSame(200, (int)$http->status, trim("$msg {$http->error}"));
        $this->assertStringNotContainsString('topic does not exist', (string)$check, $msg);
    }
}
