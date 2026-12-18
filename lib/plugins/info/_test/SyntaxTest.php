<?php

namespace dokuwiki\plugin\info\test;

use dokuwiki\Extension\PluginController;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\Group;

/**
 * The ~~INFO:...~~ syntax, with a temporary helper plugin dwtestinfo that documents its methods
 */
#[Group('plugin_info')]
#[Group('plugins')]
class SyntaxTest extends DokuWikiTest
{
    private const PLUGIN = DOKU_PLUGIN . 'dwtestinfo/';

    public function setUp(): void
    {
        global $plugin_controller;
        io_saveFile(
            self::PLUGIN . 'plugin.info.txt',
            "base dwtestinfo\nname Info Test\nauthor Tester\nemail tester@example.com\n" .
            "date 2026-01-02\ndesc First line\nurl https://example.com/dwtestinfo\n"
        );
        io_saveFile(self::PLUGIN . 'helper.php', <<<'PHP'
            <?php
            class helper_plugin_dwtestinfo extends \dokuwiki\Extension\Plugin
            {
                public function getMethods()
                {
                    return [
                        [
                            'name' => 'greet',
                            'desc' => 'Says hello',
                            'params' => ['name' => 'string', 'loud' => 'bool'],
                            'return' => ['greeting' => 'string'],
                        ],
                        ['name' => 'quiet', 'desc' => 'Does nothing', 'params' => [], 'return' => []],
                    ];
                }
            }
            PHP);
        io_saveFile(self::PLUGIN . 'syntax.php', <<<'PHP'
            <?php
            class syntax_plugin_dwtestinfo extends \dokuwiki\Extension\SyntaxPlugin
            {
                public function getType()
                {
                    return 'substition';
                }

                public function getSort()
                {
                    return 155;
                }

                public function connectTo($mode)
                {
                }

                public function handle($match, $state, $pos, \Doku_Handler $handler)
                {
                    return [];
                }

                public function render($format, \Doku_Renderer $renderer, $data)
                {
                    return false;
                }
            }
            PHP);
        parent::setUp();
        /** @var PluginController $plugin_controller */
        $plugin_controller->enable('dwtestinfo');
    }

    public function tearDown(): void
    {
        io_rmdir(self::PLUGIN, true);
        parent::tearDown();
    }

    private function render(string $what, ?string $text = null): string
    {
        $info = [];
        return (string)p_render('xhtml', p_get_instructions($text ?? "~~INFO:$what~~"), $info);
    }

    public function testPluginList(): void
    {
        $html = $this->render('helperplugins');

        $this->assertStringContainsString('href="https://example.com/dwtestinfo"', $html);
        $this->assertStringContainsString('>Info Test</a> <em>2026-01-02</em> by ', $html);
        $this->assertStringContainsString('class="mail"', $html);
        $this->assertStringContainsString('>Tester</a>', $html);
        $this->assertStringContainsString('<br/>' . "\n" . 'First line', $html);
    }

    public function testPluginTypes(): void
    {
        $this->assertStringContainsString('>Info Plugin</a>', $this->render('syntaxplugins'));
        $this->assertStringContainsString('>ACL Manager</a>', $this->render('adminplugins'));
        $this->assertStringContainsString('>Plain Auth Plugin</a>', $this->render('authplugins'));
        $this->assertStringContainsString('<ul>', $this->render('actionplugins'));
        $this->assertStringContainsString('<ul>', $this->render('rendererplugins'));
        $this->assertStringContainsString('<ul>', $this->render('remoteplugins'));
    }

    public function testHelperMethods(): void
    {
        $html = $this->render('helpermethods');

        $this->assertStringContainsString('<h2><a name="info_test" id="info_test">Info Test</a></h2>', $html);
        $this->assertStringContainsString('<p>First line</p>', $html);
        $this->assertStringContainsString(
            '<pre class="code">$dwtestinfo = plugin_load(\'helper\', \'dwtestinfo\');</pre>',
            $html
        );
        $this->assertStringContainsString(
            '<tr><th>Description</th><td colspan="2">Says hello</td></tr>' .
            '<tr><th rowspan="2">Parameters</th><td>name</td><td>string</td></tr>' .
            '<tr><td>loud</td><td>bool</td></tr>' .
            '<tr><th>Return value</th><td>greeting</td><td>string</td></tr>',
            $html
        );
        $this->assertStringContainsString(
            '<tr><th>Description</th><td colspan="2">Does nothing</td></tr></tbody>',
            $html
        );
    }

    public function testSyntaxModes(): void
    {
        $html = $this->render('syntaxmodes');

        // modes with the same sort value share the sort cell
        $this->assertMatchesRegularExpression(
            '/<tr><td class="leftalign">plugin_\w+<\/td><td class="rightalign"  rowspan="2">155<\/td><\/tr>' .
            '<tr><td class="leftalign">plugin_\w+<\/td><\/tr>/',
            $html
        );
        $this->assertStringContainsString('<td class="rightalign" >10</td>', $html);
    }

    public function testSyntaxTypes(): void
    {
        $this->assertMatchesRegularExpression(
            '/<td class="leftalign">substition<\/td><td class="leftalign">[^<]*plugin_info/',
            $this->render('syntaxtypes')
        );
    }

    public function testHooks(): void
    {
        $html = $this->render('hooks');

        $this->assertStringContainsString('INDEXER_TASKS_RUN', $html);
        $this->assertMatchesRegularExpression('/<li class="level2"><div class="li">[a-z_]+::\w+\(\)<\/div>/', $html);
    }

    public function testOther(): void
    {
        $this->assertMatchesRegularExpression('/\d{2}:\d{2}:\d{2}/', $this->render('datetime'));
        $this->assertStringContainsString('no info about nonsense', $this->render('NONSENSE'));
    }

    public function testOnlyXhtml(): void
    {
        $plugin = new \syntax_plugin_info();
        $this->assertFalse($plugin->render('metadata', new \Doku_Renderer_metadata(), ['hooks']));
    }

    public function testOutputIsAppended(): void
    {
        foreach (['syntaxmodes', 'datetime', 'nonsense', 'syntaxtypes'] as $what) {
            $html = $this->render('', "before\n\n~~INFO:$what~~");
            $this->assertStringContainsString('before', $html, $what);
        }
    }

    public function testListStructure(): void
    {
        $this->assertMatchesRegularExpression(
            '/<li class="level1"><div class="li"><a href="https:\/\/example.com\/dwtestinfo"[^\n]*\n' .
            'First line<\/div>\n<\/li>\n/',
            $this->render('helperplugins')
        );
        $this->assertStringEndsWith("</ul>\n", $this->render('helperplugins'));

        $hooks = $this->render('hooks');
        $this->assertMatchesRegularExpression(
            '/<li class="level1"><div class="li">INDEXER_TASKS_RUN_\w+<\/div>\n<ol>\n<li class="level2">/',
            $hooks
        );
        $this->assertMatchesRegularExpression('/<\/div>\n<\/li>\n<\/ol>\n<\/li>\n/', $hooks);
    }

    public function testHelperMethodsAreAddedToToc(): void
    {
        $renderer = new \Doku_Renderer_xhtml();
        (new \syntax_plugin_info())->render('xhtml', $renderer, ['helpermethods']);

        $toc = array_column($renderer->toc, 'level', 'title');
        $this->assertSame(2, $toc['Info Test']);
        $this->assertSame(3, $toc['$dwtestinfo->greet()']);
    }
}
