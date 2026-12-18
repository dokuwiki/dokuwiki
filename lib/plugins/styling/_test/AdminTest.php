<?php

namespace dokuwiki\plugin\styling\test;

use dokuwiki\Extension\Event;
use dokuwiki\Input\Input;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\Group;

/**
 * Editing, previewing and saving the template style replacements
 */
#[Group('plugin_styling')]
#[Group('plugins')]
class AdminTest extends DokuWikiTest
{
    /** @var string[] */
    protected $pluginsEnabled = ['styling'];

    private string $localIni;

    private string $previewIni;

    public function setUp(): void
    {
        parent::setUp();
        global $conf;
        $this->localIni = DOKU_CONF . 'tpl/' . $conf['template'] . '/style.ini';
        $this->previewIni = $conf['cachedir'] . '/preview.ini';
    }

    public function tearDown(): void
    {
        foreach ([$this->localIni, $this->previewIni] as $file) {
            if (file_exists($file)) unlink($file);
        }
        parent::tearDown();
    }

    /**
     * @param array<string, mixed> $request
     */
    private function handle(array $request): \admin_plugin_styling
    {
        global $INPUT;
        $_REQUEST = $request + ['sectok' => getSecurityToken()];
        $_POST = $_REQUEST;
        $INPUT = new Input();

        $plugin = new \admin_plugin_styling();
        $plugin->handle();
        return $plugin;
    }

    private function html(\admin_plugin_styling $plugin): string
    {
        ob_start();
        $plugin->html();
        return (string)ob_get_clean();
    }

    public function testMenu(): void
    {
        $plugin = new \admin_plugin_styling();

        $this->assertSame(1000, $plugin->getMenuSort());
        $this->assertTrue($plugin->forAdminOnly());
    }

    public function testForm(): void
    {
        global $ID;
        $ID = 'wiki:syntax';
        $html = $this->html($this->handle([]));

        $this->assertStringContainsString('<div id="plugin__styling" class="nopopup">', $html);
        $this->assertStringContainsString(
            '<form class="styling" method="post" action="' . wl($ID, ['do' => 'admin', 'page' => 'styling']) . '">',
            $html
        );
        $this->assertStringContainsString(
            '<input type="color" name="tpl[__text__]" id="tpl____text__" value="#333333" dir="ltr"' .
            ' required="required"/>',
            $html
        );
        $this->assertStringContainsString('name="sectok"', $html);
        $this->assertStringContainsString('name="run[save]"', $html);
    }

    public function testPopupForm(): void
    {
        $plugin = $this->handle([]);
        $plugin->ispopup = true;
        $html = $this->html($plugin);

        $this->assertStringContainsString('<div id="plugin__styling" class="ispopup page">', $html);
        $this->assertStringContainsString('action="' . DOKU_BASE . 'lib/plugins/styling/popup.php"', $html);
    }

    public function testPreviewAndReset(): void
    {
        $this->handle(['run' => ['preview' => ''], 'tpl' => ['__text__' => '#000', '__quote__' => 'say "hi"']]);

        $preview = (string)file_get_contents($this->previewIni);
        $this->assertStringStartsWith("[replacements]\n", $preview);
        $this->assertStringContainsString("__text__ = \"#000\"\n", $preview);
        $this->assertStringContainsString("__quote__ = \"say \\\"hi\\\"\"\n", $preview);

        $this->handle(['run' => ['reset' => '']]);
        $this->assertSame('', file_get_contents($this->previewIni));
    }

    public function testSaveKeepsOtherSectionsAndRevert(): void
    {
        io_saveFile($this->localIni, "[replacements]\n__text__ = \"#111\"\n\n[stylesheets]\nmy.css = screen\n");
        io_saveFile($this->previewIni, 'preview');

        $this->handle(['run' => ['save' => ''], 'tpl' => ['__text__' => '#222']]);

        $local = (string)file_get_contents($this->localIni);
        $this->assertStringContainsString("[stylesheets]\nmy.css = screen", $local);
        $this->assertStringContainsString('__text__ = "#222"', $local);
        $this->assertStringNotContainsString('#111', $local);
        $this->assertSame('', file_get_contents($this->previewIni));

        $this->handle(['run' => ['revert' => '']]);
        $local = (string)file_get_contents($this->localIni);
        $this->assertStringNotContainsString('[replacements]', $local);
        $this->assertStringContainsString("[stylesheets]\nmy.css = screen", $local);
    }

    public function testActionsNeedSecurityToken(): void
    {
        // the token is only checked for logged in users
        $_SERVER['REMOTE_USER'] = 'admin';
        $this->handle(['run' => ['preview' => ''], 'tpl' => ['__text__' => '#000'], 'sectok' => 'wrong']);

        unset($_SERVER['REMOTE_USER']);
        $this->assertFileDoesNotExist($this->previewIni);
    }

    /**
     * The stylesheet links after the header event
     *
     * @return string[]
     */
    private function headers(string $act, string $page, ?string $user): array
    {
        global $ACT, $INPUT, $USERINFO, $conf;
        $conf['superuser'] = 'admin';
        $ACT = $act;
        $_REQUEST = ['page' => $page];
        $INPUT = new Input();
        if ($user === null) {
            unset($_SERVER['REMOTE_USER']);
        } else {
            $_SERVER['REMOTE_USER'] = $user;
        }
        $USERINFO = ['grps' => []];

        $data = ['link' => [
            ['rel' => 'stylesheet', 'href' => '/lib/exe/css.php?t=dokuwiki'],
            ['rel' => 'stylesheet', 'href' => '/other.css'],
            ['rel' => 'icon', 'href' => '/lib/exe/css.php?icon'],
        ]];
        $event = new Event('TPL_METAHEADER_OUTPUT', $data);
        (new \action_plugin_styling())->handleHeader($event, null);
        unset($_SERVER['REMOTE_USER']);
        /** @var array{link: list<array{rel: string, href: string}>} $result */
        $result = $event->data;
        return array_column($result['link'], 'href');
    }

    public function testPreviewStylesheetForAdmin(): void
    {
        global $EVENT_HANDLER;
        $plugin = new \action_plugin_styling();
        $plugin->register($EVENT_HANDLER);
        $this->assertTrue($this->isRegistered($plugin, 'TPL_METAHEADER_OUTPUT_BEFORE', 'handleHeader'));

        $links = $this->headers('admin', 'styling', 'admin');

        $this->assertMatchesRegularExpression('/^\/lib\/exe\/css\.php\?t=dokuwiki&preview=1&tseed=\d+$/', $links[0]);
        $this->assertSame('/other.css', $links[1]);
        $this->assertSame('/lib/exe/css.php?icon', $links[2]);
    }

    public function testNoPreviewElsewhere(): void
    {
        $original = '/lib/exe/css.php?t=dokuwiki';

        $this->assertSame($original, $this->headers('show', 'styling', 'admin')[0]);
        $this->assertSame($original, $this->headers('admin', 'acl', 'admin')[0]);
        $this->assertSame($original, $this->headers('admin', 'styling', 'jane')[0]);
    }

    /**
     * Whether the given object handles the event
     */
    private function isRegistered(object $plugin, string $hook, string $method): bool
    {
        global $EVENT_HANDLER;
        /** @var array<string, array<int, list<array{mixed, mixed, mixed}>>> $hooks */
        $hooks = $EVENT_HANDLER->getEventHandlers();
        foreach ($hooks[$hook] ?? [] as $handlers) {
            foreach ($handlers as [$object, $name]) {
                if ($object === $plugin && $name === $method) return true;
            }
        }
        return false;
    }
}
