<?php

namespace dokuwiki\plugin\config\test;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\DataProvider;
use dokuwiki\HTTP\DokuHTTPClient;
use dokuwiki\plugin\config\core\Configuration;
use dokuwiki\plugin\config\core\Setting\SettingFieldset;
use dokuwiki\plugin\config\core\Setting\SettingHidden;

/**
 * Ensure config options have documentation at dokuwiki.org
 */
#[Group('plugin_config')]
#[Group('admin_plugins')]
#[Group('plugins')]
#[Group('bundled_plugins')]
#[Group('internet')]
class DocumentationTest extends \DokuWikiTest
{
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
        $http = new DokuHTTPClient();
        $check = $http->get($url);
        $fail = (bool)strpos($check, 'topic does not exist');
        $msg = "Setting '$key' should have documentation at $url.";
        $this->assertFalse($fail, $msg . ' ' . $http->status . ' ' . $http->error);
    }
}
