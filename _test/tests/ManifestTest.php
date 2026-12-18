<?php

namespace dokuwiki\test;

use dokuwiki\Extension\Event;
use dokuwiki\Manifest;
use dokuwiki\StyleUtils;
use DokuWikiTest;

/**
 * The web app manifest of lib/exe/manifest.php
 */
class ManifestTest extends DokuWikiTest
{
    /**
     * @return array<string, mixed>
     */
    private function manifest(): array
    {
        ob_start();
        (new Manifest())->sendManifest();
        $manifest = json_decode((string)ob_get_clean(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertIsArray($manifest);
        return $manifest;
    }

    public function testDefaultsFromConfigAndStyle(): void
    {
        global $conf;
        $conf['title'] = '<b>Tom &amp; Jerry</b>';
        $conf['tagline'] = 'Cats <i>&amp;</i> mice';
        $replacements = (new StyleUtils())->cssStyleini()['replacements'];

        $manifest = $this->manifest();

        $this->assertSame(constant('DOKU_REL'), $manifest['scope']);
        $this->assertSame('Tom & Jerry', $manifest['name']);
        $this->assertSame('Tom & Jerry', $manifest['short_name']);
        $this->assertSame('Cats & mice', $manifest['description']);
        $this->assertSame(constant('DOKU_REL'), $manifest['start_url']);
        $this->assertSame($replacements['__background__'], $manifest['background_color']);
        $this->assertSame(
            $replacements['__theme_color__'] ?? $replacements['__background_alt__'],
            $manifest['theme_color']
        );
    }

    public function testIconsFromMediaFiles(): void
    {
        io_saveFile(mediaFN('wiki:favicon.ico'), 'ico');
        io_saveFile(mediaFN('logo.svg'), '<svg/>');
        io_saveFile(mediaFN('wiki:dokuwiki.svg'), '<svg/>');

        $icons = $this->manifest()['icons'];

        $this->assertSame([
            ['src' => ml(':wiki:favicon.ico', '', true, '', true), 'sizes' => '16x16'],
            // only the first logo found
            ['src' => ml(':logo.svg', '', true, '', true), 'sizes' => '17x17 512x512', 'type' => 'image/svg+xml'],
        ], $icons);

        unlink(mediaFN('wiki:favicon.ico'));
        unlink(mediaFN('logo.svg'));
        unlink(mediaFN('wiki:dokuwiki.svg'));
    }

    public function testConfiguredValuesWin(): void
    {
        global $config_cascade;
        $file = DOKU_TMP_DATA . 'manifest.test.json';
        file_put_contents($file, json_encode([
            'name' => 'Configured',
            'short_name' => 'Conf',
            'description' => 'Configured description',
            'start_url' => '/start',
            'background_color' => '#000',
            'theme_color' => '#111',
            'icons' => [['src' => '/icon.png']],
        ], JSON_THROW_ON_ERROR));
        $config_cascade['manifest']['local'] = [$file];

        $manifest = $this->manifest();
        unlink($file);

        $this->assertSame('Configured', $manifest['name']);
        $this->assertSame('Conf', $manifest['short_name']);
        $this->assertSame('Configured description', $manifest['description']);
        $this->assertSame('/start', $manifest['start_url']);
        $this->assertSame('#000', $manifest['background_color']);
        $this->assertSame('#111', $manifest['theme_color']);
        $this->assertSame([['src' => '/icon.png']], $manifest['icons']);
    }

    public function testPluginsCanChangeTheManifest(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('MANIFEST_SEND', 'BEFORE', null, static function (Event $event) {
            /** @var array<string, mixed> $data */
            $data = &$event->data;
            $data['display'] = 'fullscreen';
        });

        $this->assertSame('fullscreen', $this->manifest()['display']);
    }
}
