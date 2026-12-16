<?php

namespace dokuwiki\plugin\extension\test;

use action_plugin_extension;
use admin_plugin_extension;
use dokuwiki\Extension\Event;
use dokuwiki\Input\Input;
use dokuwiki\plugin\extension\Extension;
use dokuwiki\plugin\extension\Gui;
use dokuwiki\plugin\extension\GuiAdmin;
use dokuwiki\plugin\extension\GuiExtension;
use dokuwiki\plugin\extension\Installer;
use dokuwiki\test\mock\MessageCollector;
use PHPUnit\Framework\Attributes\Group;

/**
 * The extension manager's admin page, its actions and the AJAX toggle
 */
#[Group('plugin_extension')]
#[Group('plugins')]
class AdminTest extends ExtensionTestCase
{
    use MessageCollector;

    public function setUp(): void
    {
        parent::setUp();
        global $conf, $ID;
        $ID = 'start';
        // auth_isadmin() caches its result per user name and groups, so use names no other test uses
        $conf['superuser'] = '@dwtestextadmins';
        $conf['useacl'] = 1;
        $this->collectMessages();
    }

    /**
     * @param array<string, mixed> $request
     * @param array<string, mixed> $post
     */
    protected function setInput(array $request, array $post = []): void
    {
        global $INPUT;
        $_POST = $post;
        $_REQUEST = $request + $post;
        $INPUT = new Input();
    }

    protected function adminPage(): string
    {
        $admin = new admin_plugin_extension();
        $admin->handle();
        ob_start();
        $admin->html();
        return (string)ob_get_clean();
    }

    protected function render(string $id): string
    {
        return (new GuiExtension(Extension::createFromId($id)))->render();
    }

    public function testTabs(): void
    {
        $this->setInput(['tab' => 'nonsense']);
        $gui = new Gui();
        $this->assertSame('plugins', $gui->currentTab());

        $this->setInput(['tab' => 'search', 'q' => 'alpha']);
        $this->assertSame('search', $gui->currentTab());
        $this->assertSame(
            wl(
                'start',
                ['do' => 'admin', 'page' => 'extension', 'tab' => 'search', 'q' => 'alpha', 'x' => 1],
                false,
                '&'
            ),
            $gui->tabURL('', ['x' => 1], '&')
        );
    }

    public function testPluginsTab(): void
    {
        (new Installer())->installFromId('dwtestbeta');
        $this->setInput([]);
        $requests = count($this->requests());

        $html = $this->adminPage();

        $this->assertStringStartsWith('<h1>' . $this->lang('menu') . '</h1>', $html);
        $this->assertStringContainsString('<li class="plugins active">', $html);
        $this->assertStringContainsString('data-ext="extension"', $html);
        $this->assertStringContainsString('data-ext="dwtestbeta"', $html);
        $this->assertStringNotContainsString('data-ext="template:dokuwiki"', $html);
        // a single request for all installed plugins
        $this->assertSame(['POST /api.php'], array_slice($this->requests(), $requests));
    }

    public function testTemplatesTab(): void
    {
        $this->setInput(['tab' => 'templates']);

        $html = (new GuiAdmin())->render();

        $this->assertStringContainsString('<li class="templates active">', $html);
        $this->assertStringContainsString('data-ext="template:dokuwiki"', $html);
        $this->assertStringNotContainsString('data-ext="extension"', $html);
    }

    public function testSearchTab(): void
    {
        $this->setInput(['tab' => 'search', 'q' => 'beta']);

        $html = (new GuiAdmin())->render();

        $this->assertStringContainsString('name="q"', $html);
        $this->assertStringContainsString('value="beta"', $html);
        $this->assertStringContainsString('<div id="extension__results"><section class="extension plugin', $html);
        $this->assertStringContainsString('data-ext="dwtestbeta"', $html);
        $this->assertStringNotContainsString('data-ext="dwtestalpha"', $html);
    }

    public function testSearchTabReportsRepositoryErrors(): void
    {
        $this->apiPath = '/badapi.php';
        $this->setInput(['tab' => 'search', 'q' => 'beta']);

        $html = (new GuiAdmin())->render();

        $this->assertStringNotContainsString('extension__results', $html);
        $this->assertSame([$this->lang('repo_badresponse')], $this->messages);
    }

    public function testInstallTab(): void
    {
        $this->setInput(['tab' => 'install']);

        $html = (new GuiAdmin())->render();

        $this->assertStringContainsString('enctype="multipart/form-data"', $html);
        $this->assertStringContainsString('name="installurl"', $html);
        $this->assertStringContainsString('name="installfile"', $html);
        $this->assertStringContainsString('name="overwrite"', $html);
    }

    public function testRepositoryExtension(): void
    {
        $html = $this->render('dwtestalpha');

        $this->assertStringContainsString(
            '<section class="extension plugin update disabled" data-ext="dwtestalpha">',
            $html
        );
        $this->assertStringContainsString('href="https://example.com/alpha.png"', $html);
        $this->assertStringContainsString('src="https://example.com/alpha_thumb.png"', $html);
        $this->assertSame(3, substr_count($html, 'images/fire.svg'));
        $this->assertStringContainsString('<strong>Alpha Test Plugin</strong> by', $html);
        $this->assertStringContainsString('//www.gravatar.com/avatar/b4c8d0e2f1a3', $html);
        $this->assertStringContainsString('q=authorid%3Ab4c8d0e2f1a3', $html);
        $this->assertStringContainsString('<p>The first test plugin</p>', $html);
        $this->assertStringContainsString('class="interwiki iw_doku homepage"', $html);
        $this->assertStringContainsString('href="https://example.com/alpha/issues"', $html);
        $this->assertStringContainsString('href="https://example.com/donate"', $html);
        $this->assertStringContainsString('>example.com/download/dwtestalpha.tgz</a>', $html);
        $this->assertStringContainsString('>git.example.com/alpha</a>', $html);
        $this->assertStringContainsString('<bdi>Librarian (2025-05-14)</bdi>', $html);
        $this->assertStringContainsString('<dd>Syntax, Action</dd>', $html);
        $this->assertStringContainsString('q=tag%3Aalpha', $html);
        $this->assertStringContainsString('q=ext%3Adwtestbeta', $html);
        $this->assertStringContainsString('name="fn[install][dwtestalpha]"', $html);
        $this->assertStringContainsString('<span class="version">2026-12-01</span>', $html);
    }

    public function testExtensionWithProblems(): void
    {
        $html = $this->render('dwtestinsecure');

        $this->assertSame(2, substr_count($html, 'images/fire.svg'));
        $this->assertStringContainsString(
            '<span class="author">Eve Example, Mallory Example, Trudy Example</span>',
            $html
        );
        $this->assertStringContainsString('<li class="security">', $html);
        $this->assertStringContainsString('XSS in the toolbar', $html);
        $this->assertStringContainsString('q=ext%3Adwtestmissing', $html);
        // no download, no install button
        $this->assertStringNotContainsString('fn[install]', $html);
    }

    public function testUnsafeLinksAreNotShown(): void
    {
        $html = $this->render('dwtestnourl');

        $this->assertStringNotContainsString('javascript:', $html);
        $this->assertStringContainsString('<em class="author">' . $this->lang('unknown_author') . '</em>', $html);
        $this->assertStringNotContainsString('fire.svg', $html);
        $this->assertStringContainsString('images/plugin.png', $html);
    }

    public function testTemplate(): void
    {
        $html = $this->render('template:dwtesttpl');

        $this->assertStringContainsString('images/template.png', $html);
        $this->assertStringNotContainsString('fire.svg', $html);
    }

    public function testInstalledExtension(): void
    {
        (new Installer())->installFromId('dwtestbeta');
        $this->registerPlugins('dwtestbeta');

        $html = $this->render('dwtestbeta');

        $this->assertStringContainsString(
            '<section class="extension plugin installed enabled" data-ext="dwtestbeta">',
            $html
        );
        $this->assertStringContainsString('<div class="version">2026-10-01</div>', $html);
        $this->assertStringContainsString('name="fn[uninstall][dwtestbeta]"', $html);
        $this->assertStringContainsString('name="fn[reinstall][dwtestbeta]"', $html);
        $this->assertStringContainsString('name="fn[disable][dwtestbeta]"', $html);
        $this->assertStringContainsString('<dt>' . rtrim($this->lang('installed'), ':') . '</dt>', $html);
    }

    public function testBundledExtension(): void
    {
        $html = $this->render('extension');

        $this->assertStringContainsString(hsc('<' . $this->lang('status_bundled') . '>'), $html);
        $this->assertStringNotContainsString('<dt>' . rtrim($this->lang('downloadurl'), ':') . '</dt>', $html);
        $this->assertStringNotContainsString('fn[reinstall]', $html);
        $this->assertStringNotContainsString('fire.svg', $html);
    }

    public function testActions(): void
    {
        $this->setInput([], ['fn' => ['install' => ['dwtestbeta' => 'Install']]]);
        $this->adminPage();
        $this->assertSame([sprintf($this->lang('msg_install_success'), 'dwtestbeta')], $this->messages);
        $this->assertDirectoryExists(DOKU_PLUGIN . 'dwtestbeta');
        $this->registerPlugins('dwtestbeta');

        $this->messages = [];
        $this->setInput([], ['fn' => ['disable' => ['dwtestbeta' => 'Disable']]]);
        $this->adminPage();
        $this->assertFalse(Extension::createFromId('dwtestbeta')->isEnabled());

        $this->setInput([], ['fn' => ['enable' => ['dwtestbeta' => 'Enable']]]);
        $this->adminPage();
        $this->assertTrue(Extension::createFromId('dwtestbeta')->isEnabled());

        $this->setInput([], ['fn' => ['update' => ['dwtestbeta' => 'Update']], 'overwrite' => '1']);
        $this->adminPage();
        $this->assertSame([sprintf($this->lang('msg_update_success'), 'dwtestbeta')], $this->messages);

        $this->messages = [];
        $this->setInput([], ['installurl' => $this->downloadUrl('dwtestbeta.zip')]);
        $this->adminPage();
        $this->assertSame([sprintf($this->lang('msg_nooverwrite'), 'dwtestbeta')], $this->messages);

        $this->messages = [];
        $this->setInput([], ['fn' => ['uninstall' => ['dwtestbeta' => 'Uninstall']]]);
        $this->adminPage();
        $this->assertSame([sprintf($this->lang('msg_delete_success'), 'dwtestbeta')], $this->messages);
        $this->assertDirectoryDoesNotExist(DOKU_PLUGIN . 'dwtestbeta');
    }

    public function testActionErrors(): void
    {
        $this->setInput([], ['fn' => ['uninstall' => ['dwtestbeta' => 'Uninstall']]]);
        $this->adminPage();
        $this->assertSame([hsc(sprintf($this->lang('error_notinstalled'), 'dwtestbeta'))], $this->messages);

        $this->messages = [];
        $_FILES['installfile'] = ['name' => 'x.zip', 'tmp_name' => '', 'error' => UPLOAD_ERR_PARTIAL];
        $this->setInput([], []);
        $this->adminPage();
        $this->assertSame([sprintf($this->lang('msg_upload_failed'), UPLOAD_ERR_PARTIAL)], $this->messages);
    }

    public function testActionsNeedSecurityToken(): void
    {
        $_SERVER['REMOTE_USER'] = 'admin';
        $this->setInput([], ['fn' => ['install' => ['dwtestbeta' => 'Install']], 'sectok' => 'wrong']);

        $this->adminPage();

        $this->assertDirectoryDoesNotExist(DOKU_PLUGIN . 'dwtestbeta');
    }

    public function testUnreachableRepositoryIsReported(): void
    {
        $this->apiPath = '/missing';
        $this->setInput([]);

        (new admin_plugin_extension())->handle();

        $this->assertSame([$this->lang('repo_error')], $this->messages);
    }

    protected function loginAdmin(): void
    {
        global $USERINFO;
        $_SERVER['REMOTE_USER'] = 'dwtestextadmin';
        $USERINFO = ['name' => 'Admin', 'mail' => 'admin@example.com', 'grps' => ['dwtestextadmins']];
    }

    /**
     * Call the AJAX toggle
     *
     * @param array<string, string> $params
     * @return array{string, int} output and HTTP status
     */
    protected function ajax(array $params): array
    {
        $this->setInput($params);
        http_response_code(200);

        $data = 'plugin_extension';
        $event = new Event('AJAX_CALL_UNKNOWN', $data);
        ob_start();
        (new action_plugin_extension())->handleAjaxToggle($event, null);
        $output = (string)ob_get_clean();
        $this->assertFalse($event->mayRunDefault());

        return [$output, (int)http_response_code()];
    }

    public function testAjaxToggle(): void
    {
        (new Installer())->installFromId('dwtestbeta');
        $this->registerPlugins('dwtestbeta');
        $this->loginAdmin();

        [$html, $status] = $this->ajax(['ext' => 'dwtestbeta', 'sectok' => getSecurityToken()]);

        $this->assertSame(200, $status);
        $this->assertStringStartsWith(
            '<section class="extension plugin installed disabled" data-ext="dwtestbeta">',
            $html
        );
        $this->assertFalse(Extension::createFromId('dwtestbeta')->isEnabled());
    }

    public function testAjaxErrors(): void
    {
        $this->loginAdmin();
        $this->assertSame(['no extension given', 400], $this->ajax([]));
        $this->assertSame(
            ['Security Token did not match. Possible CSRF attack.', 403],
            $this->ajax(['ext' => 'dwtestbeta', 'sectok' => 'wrong'])
        );
        $this->assertSame(
            [sprintf($this->lang('error_notinstalled'), 'dwtestbeta'), 500],
            $this->ajax(['ext' => 'dwtestbeta', 'sectok' => getSecurityToken()])
        );
    }

    public function testAjaxIgnoresOtherCalls(): void
    {
        $data = 'something_else';
        $event = new Event('AJAX_CALL_UNKNOWN', $data);

        (new action_plugin_extension())->handleAjaxToggle($event, null);

        $this->assertTrue($event->mayRunDefault());
    }
}
