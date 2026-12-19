<?php

namespace dokuwiki\plugin\config\test;

use admin_plugin_config;
use dokuwiki\Input\Input;
use dokuwiki\plugin\config\core\Configuration;
use dokuwiki\test\mock\MessageCollector;
use PHPUnit\Framework\Attributes\Group;

/**
 * The configuration manager's admin page
 */
#[Group('plugin_config')]
#[Group('plugins')]
class AdminTest extends ConfigTestCase
{
    use MessageCollector;

    public function setUp(): void
    {
        parent::setUp();
        global $ID;
        $ID = 'start';
        $this->collectMessages();
    }

    /**
     * @param array<string, mixed> $request
     */
    protected function admin(array $request = []): admin_plugin_config
    {
        global $INPUT;
        $_REQUEST = $request;
        $INPUT = new Input();

        $admin = new admin_plugin_config();
        $admin->handle();
        return $admin;
    }

    protected function html(admin_plugin_config $admin): string
    {
        ob_start();
        $admin->html();
        return (string)ob_get_clean();
    }

    /**
     * Submit the settings form with the given changes
     *
     * @param array<string, mixed> $changes
     */
    protected function save(array $changes, string $sectok = ''): admin_plugin_config
    {
        $config = array_merge($this->formInput(new Configuration()), $changes);
        return $this->admin(['save' => '1', 'sectok' => $sectok, 'config' => $config]);
    }

    public function testForm(): void
    {
        $admin = $this->admin();
        $html = $this->html($admin);

        $this->assertStringContainsString('<form id="dw__configform"', $html);
        $this->assertStringContainsString('<h1 id="dokuwiki_settings">', $html);
        $this->assertStringContainsString('<h1 id="plugin_settings">', $html);
        $this->assertStringContainsString('<fieldset id="' . self::PREFIX . 'plugin_settings_name">', $html);
        // changed, default and dangerous settings
        $label = '<td class="label"><span class="outkey"><a href="https://www.dokuwiki.org/config:';
        $this->assertStringContainsString('<tr>' . $label . 'title">title</a></span>', $html);
        $this->assertMatchesRegularExpression(
            '#<tr class="default">' . preg_quote($label) . 'startpage">start</a></span><img src="[^"]+/warning.png"#',
            $html
        );
        $this->assertStringContainsString(
            '<label for="config___' . self::PREFIX . 'greeting">How to greet</label>',
            $html
        );
        $this->assertStringNotContainsString(self::PREFIX . 'internal', $html);
        $this->assertStringContainsString('<input type="hidden" name="save"   value="1" />', $html);
        $this->assertStringNotContainsString('<h1 id="undefined_settings">', $html);
        $this->assertStringNotContainsString($admin->getLang('locked'), $html);
    }

    public function testUndefinedSettingsAreListedForDebugging(): void
    {
        global $conf;
        $conf['allowdebug'] = 1;

        $admin = $this->admin();
        $html = $this->html($admin);

        // html() declares a named function for this list, so a second call in the same process is fatal
        $this->assertStringContainsString(
            '</table></div></fieldset><h1 id="undefined_settings">' . $admin->getLang('_header_undefined') . '</h1>'
            . '<fieldset><div class="table"><table class="inline"><tr><td class="label">',
            $html
        );
        $this->assertStringContainsString(
            '</table></div></fieldset><p><input type="hidden" name="do"     value="admin" />',
            $html
        );
        $this->assertStringContainsString('$conf[\'dwtest_unknown\']', $html);
        $this->assertStringContainsString('$conf[\'plugin\'][\'dwtestconf\'][\'nodefault\']', $html);
    }

    public function testProtectedSettingIsMarked(): void
    {
        file_put_contents($this->protectedFile, "<?php\n\$conf['title'] = 'Protected Wiki';\n");

        $html = $this->html($this->admin());

        $this->assertStringContainsString(
            '<tr class="protected"><td class="label"><span class="outkey">' .
            '<a href="https://www.dokuwiki.org/config:title">',
            $html
        );
        $this->assertStringContainsString('value="Protected Wiki" disabled="disabled"', $html);
    }

    public function testLockedConfigurationCannotBeSaved(): void
    {
        global $config_cascade;
        // the last local file is the one written
        $config_cascade['main']['local'] = [$this->localFile, TMP_DIR . '/no/such/dir/local.php'];

        $admin = $this->save(['title' => 'Changed']);
        $html = $this->html($admin);

        $this->assertSame([], $this->messages);
        $this->assertStringContainsString('<div class="info">' . $admin->getLang('locked') . '</div>', $html);
        $this->assertStringNotContainsString('name="save"', $html);
    }

    public function testSave(): void
    {
        $admin = $this->save(['title' => 'Changed Wiki', self::PREFIX . 'count' => '7']);

        $this->assertSame([$admin->getLang('updated')], $this->messages);
        $this->assertSame('Changed Wiki', $this->saved('title'));
        $this->assertSame(7, $this->saved('plugin', 'dwtestconf', 'count'));
    }

    public function testSaveWithoutChangesTouchesTheFile(): void
    {
        $before = (string)file_get_contents($this->localFile);
        touch($this->localFile, time() - 100);
        clearstatcache();
        $mtime = filemtime($this->localFile);

        $admin = $this->save([]);

        clearstatcache();
        $this->assertSame([$admin->getLang('updated')], $this->messages);
        $this->assertSame($before, file_get_contents($this->localFile));
        $this->assertGreaterThan($mtime, filemtime($this->localFile));
    }

    public function testInvalidValueIsShownAgain(): void
    {
        $admin = $this->save(['title' => 'Changed Wiki', self::PREFIX . 'greeting' => 'Hi!']);
        $html = $this->html($admin);

        $this->assertSame([$admin->getLang('error')], $this->messages);
        $this->assertSame(['nodefault' => 'local only'], $this->saved('plugin', 'dwtestconf'));
        $this->assertSame('My Test Wiki', $this->saved('title'));
        $this->assertMatchesRegularExpression(
            '#<td class="value error"><input id="config___' . self::PREFIX . 'greeting"[^>]+value="Hi!"#',
            $html
        );
    }

    public function testSaveNeedsSecurityToken(): void
    {
        $_SERVER['REMOTE_USER'] = 'testuser';

        $this->save(['title' => 'Changed Wiki'], 'wrong');

        $this->assertSame('My Test Wiki', $this->saved('title'));
    }

    public function testTableOfContents(): void
    {
        global $conf;
        $conf['allowdebug'] = 1;
        $admin = $this->admin();

        $toc = array_map(static fn($item) => [$item['link'], $item['level']], $admin->getTOC());

        $this->assertSame(['#configuration_manager', 1], $toc[0]);
        $this->assertSame(['#dokuwiki_settings', 1], $toc[1]);
        $this->assertSame(['#_basic', 2], $toc[2]);
        $this->assertContains(['#plugin_settings', 1], $toc);
        $this->assertContains(['#' . self::PREFIX . 'plugin_settings_name', 2], $toc);
        $this->assertSame(['#undefined_settings', 1], end($toc));
    }

    public function testFormHtml(): void
    {
        global $lang;
        $admin = $this->admin();
        $html = $this->html($admin);
        $outkey = static fn($key) => '<span class="outkey"><a href="https://www.dokuwiki.org/config:' . $key . '">';

        $this->assertStringContainsString(
            '<div id="config__manager"><form id="dw__configform" action="' . script()
                . '" method="post" autocomplete="off">'
            . '<div class="no"><input type="hidden" name="id" value="start" /></div>'
            . '<div class="no"><input type="hidden" name="sectok" value="' . getSecurityToken() . '" /></div>' . "\n"
            . '<h1 id="dokuwiki_settings">' . $admin->getLang('_header_dokuwiki') . '</h1>'
            . '<fieldset id="_basic"><legend>' . $admin->getLang('_basic')
            . '</legend><div class="table"><table class="inline">'
            . '<tr><td class="label">' . $outkey('title') . 'title</a></span>'
            . '<label for="config___title">' . $admin->getLang('title') . '</label></td>'
            . '<td class="value"><input id="config___title" name="config[title]" type="text" class="edit" value="My '
            . 'Test Wiki" /></td></tr>'
            . '<tr class="default"><td class="label">' . $outkey('startpage') . 'start</a></span>'
            . '<img src="' . DOKU_BASE . 'lib/plugins/config/images/warning.png" alt="warning" title="'
            . $admin->getLang('warning') . '" />'
            . '<label for="config___start">' . $admin->getLang('start') . '</label></td>',
            $html
        );
        $this->assertStringContainsString(
            '</table></div></fieldset><h1 id="plugin_settings">' . $admin->getLang('_header_plugin') . '</h1>'
            . '<fieldset id="' . self::PREFIX
            . 'plugin_settings_name"><legend>Dwtestconf</legend><div class="table"><table class="inline">'
            . '<tr class="default"><td class="label"><span class="outkey">plugin»dwtestconf»greeting</span>'
            . '<label for="config___' . self::PREFIX . 'greeting">How to greet</label></td>'
            . '<td class="value"><input id="config___' . self::PREFIX . 'greeting" name="config[' . self::PREFIX
            . 'greeting]"'
            . ' type="text" class="edit" value="hello" /></td></tr>',
            $html
        );
        $this->assertStringEndsWith(
            '</table></div></fieldset><p><input type="hidden" name="do"     value="admin" />'
            . '<input type="hidden" name="page"   value="config" /><input type="hidden" name="save"   value="1" />'
            . '<button type="submit" name="submit" accesskey="s">' . $lang['btn_save'] . '</button>'
            . '<button type="reset">' . $lang['btn_reset'] . '</button></p></form></div>',
            $html
        );
    }

    public function testInvalidValueIsMarkedAsError(): void
    {
        $html = $this->html($this->save([self::PREFIX . 'greeting' => 'NOT VALID'], getSecurityToken()));

        $this->assertStringContainsString(
            '<label for="config___' . self::PREFIX . 'greeting">How to greet</label></td>'
            . '<td class="value error"><input id="config___' . self::PREFIX . 'greeting"',
            $html
        );
    }
}
