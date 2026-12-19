<?php

namespace dokuwiki\test\Ui;

use dokuwiki\Ui\Admin;

/**
 * The admin page, dokuwiki\Ui\Admin.
 */
class AdminTest extends \DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        global $ID, $conf, $USERINFO;
        $ID = 'start';
        $conf['superuser'] = '@admin';
        $conf['manager'] = '@manager';
        $_SERVER['REMOTE_USER'] = 'jane';
        $USERINFO = ['grps' => ['admin']];
    }

    public function tearDown(): void
    {
        unset($_SERVER['REMOTE_USER']);
        parent::tearDown();
    }

    private function render(Admin $admin): string
    {
        ob_start();
        $admin->show();
        return (string)ob_get_clean();
    }

    /**
     * The menu entry of a bundled admin plugin.
     */
    private function item(string $plugin): string
    {
        global $conf;
        $obj = $this->plugin($plugin);
        return '<li><div class="li"><a href="' . wl('start', 'do=admin&amp;page=' . $plugin) . '">'
            . '<span class="icon">' . inlineSVG($obj->getMenuIcon()) . '</span>'
            . '<span class="prompt">' . $obj->getMenuText($conf['lang']) . '</span></a></div></li>';
    }

    private function plugin(string $name): \dokuwiki\Extension\AdminPlugin
    {
        $plugin = plugin_load('admin', $name);
        $this->assertInstanceOf(\dokuwiki\Extension\AdminPlugin::class, $plugin);
        return $plugin;
    }

    public function testSuperuserSeesAdminAndManagerTasks(): void
    {
        global $conf;
        $html = $this->render(new Admin());

        $admin = array_intersect(
            ['acl', 'config', 'extension', 'logviewer', 'styling', 'usermanager'],
            plugin_list('admin')
        );
        $this->assertGreaterThan(1, count($admin));
        usort($admin, fn($a, $b) => strcmp(
            $this->plugin($a)->getMenuText($conf['lang']),
            $this->plugin($b)->getMenuText($conf['lang'])
        ));
        $this->assertStringStartsWith(
            '<div class="ui-admin">' . p_locale_xhtml('admin')
            . '<ul class="admin_tasks">' . implode('', array_map($this->item(...), $admin)) . '</ul>'
            . '<ul class="admin_tasks">' . $this->item('popularity') . $this->item('revert') . '</ul>',
            $html
        );
        $this->assertStringNotContainsString('admin_plugins', $html);
    }

    public function testManagerSeesOnlyManagerTasks(): void
    {
        global $USERINFO;
        $USERINFO = ['grps' => ['manager']];
        $html = $this->render(new Admin());

        $this->assertStringContainsString(
            p_locale_xhtml('admin') . '<ul class="admin_tasks">' . $this->item('popularity') . $this->item('revert')
                . '</ul>'
            . '<div id="admin__version">',
            $html
        );
    }

    public function testSecurityCheckForRelativeSavedir(): void
    {
        global $conf, $USERINFO;
        $USERINFO = ['grps' => ['user']];
        $conf['savedir'] = './data';
        $html = $this->render(new Admin());

        $this->assertStringContainsString(
            p_locale_xhtml('admin') . '<div id="security__check" data-src="' . (string)constant('DOKU_URL')
            . './data/dont-panic-if-you-see-this-in-your-logs-it-means-your-directory-permissions-are-correct.png">'
            . '</div>'
            . '<div id="admin__version">',
            $html
        );
    }

    public function testVersion(): void
    {
        global $conf;
        $conf['template'] = 'my<tpl>';
        $html = $this->render(new Admin());

        $runtime = getRuntimeVersions();
        $runtime['php'] .= ' ' . $runtime['sapi'];
        unset($runtime['sapi']);
        $this->assertStringEndsWith(
            '<div id="admin__version">' . getVersion() . '<br>my&lt;tpl&gt; ' . hsc($conf['syntax']) . '<br>'
            . implode('<br>', array_map(hsc(...), array_values($runtime))) . '</div></div>',
            $html
        );
    }

    public function testOtherPluginsAreListedAfterTheVersion(): void
    {
        $admin = new class extends Admin {
            /** @return array<string, array<int|string, array<string, mixed>>> */
            protected function getPluginList()
            {
                return ['admin' => [], 'manager' => [], 'other' => [
                    [
                        'plugin' => 'mine',
                        'prompt' => 'My Plugin',
                        'icon' => DOKU_INC . 'lib/plugins/acl/admin.svg',
                        'sort' => 1,
                    ],
                    ['plugin' => 'hidden', 'prompt' => '', 'icon' => '', 'sort' => 1],
                ]];
            }
        };
        $html = $this->render($admin);

        $this->assertStringEndsWith(
            '</div>' . p_locale_xhtml('adminplugins') . '<ul class="admin_plugins">'
            . '<li><div class="li"><a href="' . wl('start', 'do=admin&amp;page=mine') . '">'
            . '<span class="icon">' . inlineSVG(DOKU_INC . 'lib/plugins/acl/admin.svg') . '</span>'
            . '<span class="prompt">My Plugin</span></a></div></li></ul></div>',
            $html
        );
    }

    public function testMenuSortsByPromptThenBySortValue(): void
    {
        $admin = new Admin();
        $sort = fn(array $a, array $b) => $this->callInaccessibleMethod($admin, 'menuSort', [$a, $b]);

        $this->assertLessThan(0, $sort(['prompt' => 'Apple', 'sort' => 9], ['prompt' => 'Banana', 'sort' => 1]));
        $this->assertGreaterThan(0, $sort(['prompt' => 'Banana', 'sort' => 1], ['prompt' => 'Apple', 'sort' => 9]));
        $this->assertSame(-1, $sort(['prompt' => 'Same', 'sort' => 1], ['prompt' => 'Same', 'sort' => 2]));
        $this->assertSame(1, $sort(['prompt' => 'Same', 'sort' => 3], ['prompt' => 'Same', 'sort' => 2]));
        $this->assertSame(0, $sort(['prompt' => 'Same', 'sort' => 2], ['prompt' => 'Same', 'sort' => 2]));
    }
}
