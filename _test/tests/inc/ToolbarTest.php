<?php

use dokuwiki\Extension\Event;

/**
 * The editor toolbar definition sent to the JavaScript
 */
class ToolbarTest extends DokuWikiTest
{
    /**
     * @return list<array<string, mixed>>
     */
    private function toolbar(string $varname = 'toolbar'): array
    {
        ob_start();
        toolbar_JSdefines($varname);
        $js = (string)ob_get_clean();

        $this->assertStringStartsWith("var $varname = ", $js);
        $this->assertStringEndsWith(";\n", $js);
        $menu = json_decode(substr($js, strlen("var $varname = "), -2), true, 512, JSON_THROW_ON_ERROR);
        $this->assertIsArray($menu);
        /** @var list<array<string, mixed>> $menu */
        return $menu;
    }

    public function testDefaultButtons(): void
    {
        global $lang;
        $menu = $this->toolbar('myToolbar');

        $this->assertSame(
            ['type' => 'format', 'title' => $lang['qb_bold'], 'icon' => 'bold.png', 'key' => 'b',
                'open' => '**', 'close' => '**', 'block' => false],
            $menu[0]
        );
        $types = array_column($menu, 'type');
        foreach (['format', 'autohead', 'picker', 'linkwiz', 'mediapopup', 'signature'] as $type) {
            $this->assertContains($type, $types);
        }
        $this->assertSame('signature', end($types));
        $titles = array_column($menu, 'title');
        $this->assertContains($lang['qb_link'], $titles);
        $this->assertContains($lang['qb_media'], $titles);
    }

    public function testPluginsCanAddButtons(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('TOOLBAR_DEFINE', 'AFTER', null, static function (Event $event) {
            /** @var list<array<string, mixed>> $menu */
            $menu = &$event->data;
            $menu[] = ['type' => 'format', 'title' => 'Mine', 'open' => '<mine>', 'close' => '</mine>'];
        });

        $menu = $this->toolbar();
        $this->assertSame('Mine', $menu[count($menu) - 1]['title']);
        $this->assertGreaterThan(10, count($menu));
    }

    public function testPluginsCanReplaceTheToolbar(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('TOOLBAR_DEFINE', 'BEFORE', null, static function (Event $event) {
            /** @var list<array<string, string>> $menu */
            $menu = &$event->data;
            $menu[] = ['type' => 'format', 'title' => 'Only'];
            $event->preventDefault();
        });

        $this->assertSame([['type' => 'format', 'title' => 'Only']], $this->toolbar());
    }

    public function testSignatureWithoutPageInfo(): void
    {
        global $conf, $INFO;
        $conf['signature'] = '--- [[@MAIL@|@NAME@]] @USER@';
        $INFO = null;
        $_SERVER['REMOTE_USER'] = 'john';

        try {
            $this->assertSame('"--- [[|]] john"', toolbar_signature());
        } finally {
            unset($_SERVER['REMOTE_USER']);
        }
    }
}
