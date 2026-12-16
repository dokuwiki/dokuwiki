<?php

namespace dokuwiki\plugin\config\test;

use dokuwiki\Extension\PluginController;
use dokuwiki\plugin\config\core\Configuration;
use dokuwiki\plugin\config\core\Setting\Setting;
use dokuwiki\plugin\config\core\Setting\SettingArray;
use dokuwiki\plugin\config\core\Setting\SettingFieldset;
use dokuwiki\plugin\config\core\Setting\SettingHidden;
use dokuwiki\plugin\config\core\Setting\SettingMulticheckbox;
use dokuwiki\plugin\config\core\Setting\SettingOnoff;
use dokuwiki\plugin\config\core\Setting\SettingPassword;
use DokuWikiTest;

/**
 * Runs the configuration manager with an additional plugin dwtestconf that brings its own settings
 *
 * The local config files are restored after each test.
 */
abstract class ConfigTestCase extends DokuWikiTest
{
    protected const PLUGIN = DOKU_PLUGIN . 'dwtestconf/';
    protected const PREFIX = 'plugin____dwtestconf____';

    protected string $localFile;
    protected string $protectedFile;
    private string $localBackup;

    public function setUp(): void
    {
        global $config_cascade, $plugin_controller;

        io_saveFile(self::PLUGIN . 'plugin.info.txt', "base dwtestconf\nname Config Test\n");
        io_saveFile(self::PLUGIN . 'conf/metadata.php', <<<'PHP'
            <?php
            $meta['greeting'] = ['string', '_pattern' => '/^[a-z ]+$/'];
            $meta['count'] = ['numeric', '_min' => 1, '_max' => 10];
            $meta['mode'] = ['multichoice', '_choices' => ['fast', 'safe']];
            $meta['nodefault'] = ['string'];
            $meta['weird'] = ['nosuchclass'];
            $meta['noclass'] = [];
            $meta['internal'] = ['hidden'];
            PHP);
        io_saveFile(self::PLUGIN . 'conf/default.php', <<<'PHP'
            <?php
            $conf['greeting'] = 'hello';
            $conf['count'] = 5;
            $conf['mode'] = 'fast';
            $conf['weird'] = 'x';
            $conf['noclass'] = 'y';
            $conf['internal'] = 'z';
            PHP);
        io_saveFile(self::PLUGIN . 'lang/en/settings.php', <<<'PHP'
            <?php
            $lang['greeting'] = 'How to greet';
            PHP);

        parent::setUp();
        /** @var PluginController $plugin_controller */
        $plugin_controller->enable('dwtestconf');

        $this->localFile = end($config_cascade['main']['local']);
        $this->protectedFile = end($config_cascade['main']['protected']);
        $this->localBackup = (string)file_get_contents($this->localFile);
        file_put_contents(
            $this->localFile,
            "\$conf['dwtest_unknown'] = 'kept';\n\$conf['plugin']['dwtestconf']['nodefault'] = 'local only';\n",
            FILE_APPEND
        );
    }

    public function tearDown(): void
    {
        file_put_contents($this->localFile, $this->localBackup);
        @unlink($this->localFile . '.bak.php');
        @unlink($this->protectedFile);
        io_rmdir(self::PLUGIN, true);
        parent::tearDown();
    }

    /**
     * The values the settings form sends back unchanged
     *
     * @return array<string, mixed>
     */
    protected function formInput(Configuration $configuration): array
    {
        $input = [];
        foreach ($configuration->getSettings() as $key => $setting) {
            if ($setting instanceof SettingFieldset || $setting instanceof SettingHidden) continue;
            if ($setting->isProtected()) continue;
            $value = self::getInaccessibleProperty($setting, 'local')
                ?? self::getInaccessibleProperty($setting, 'default');

            if ($setting instanceof SettingOnoff) {
                if ($value) $input[$key] = '1';
            } elseif ($setting instanceof SettingArray) {
                $items = array_map(static fn($item) => is_scalar($item) ? (string)$item : '', (array)$value);
                $input[$key] = implode(', ', $items);
            } elseif ($setting instanceof SettingMulticheckbox) {
                $input[$key] = ['other' => is_scalar($value) ? (string)$value : ''];
            } elseif ($setting instanceof SettingPassword) {
                $input[$key] = '';
            } elseif (is_scalar($value)) {
                $input[$key] = (string)$value;
            }
        }
        return $input;
    }

    /**
     * A setting as saved in local.php
     *
     * @param string ...$path the keys, e.g. 'plugin', 'testing', 'second'
     */
    protected function saved(string ...$path): mixed
    {
        $conf = [];
        include $this->localFile;
        /** @var array<string, mixed> $conf */
        $value = $conf;
        foreach ($path as $key) {
            if (!is_array($value) || !array_key_exists($key, $value)) return null;
            $value = $value[$key];
        }
        return $value;
    }

    protected function setting(Configuration $configuration, string $key): Setting
    {
        $settings = $configuration->getSettings();
        $this->assertArrayHasKey($key, $settings);
        return $settings[$key];
    }
}
