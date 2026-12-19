<?php

namespace dokuwiki\test;

use dokuwiki\StyleUtils;
use dokuwiki\test\mock\MessageCollector;
use DokuWikiTest;

/**
 * Loading of the style.ini files beyond the merge in styleutils_cssstyleini_test
 */
class StyleUtilsTest extends DokuWikiTest
{
    use MessageCollector;

    private string $dir;

    public function setUp(): void
    {
        parent::setUp();
        global $config_cascade;
        $this->dir = TMP_DIR . '/styleutils/';
        io_mkdir_p($this->dir);
        $config_cascade['styleini'] = ['local' => [$this->dir . 'style.ini']];
        $this->collectMessages();
    }

    public function tearDown(): void
    {
        io_rmdir($this->dir, true);
        parent::tearDown();
    }

    /**
     * @return array{stylesheets: array<string, array<string, string>>, replacements: array<string, string>}
     */
    private function load(string $ini, bool $preview = false): array
    {
        io_saveFile($this->dir . 'style.ini', $ini);
        /** @var array{stylesheets: array<string, array<string, string>>, replacements: array<string, string>} $styles */
        $styles = (new StyleUtils('dokuwiki', $preview, true))->cssStyleini();
        return $styles;
    }

    public function testMissingStylesheetsFallBackToTheOtherExtension(): void
    {
        global $conf;
        $conf['allowdebug'] = 1;
        io_saveFile($this->dir . 'found.less', '');
        io_saveFile($this->dir . 'other.css', '');

        $styles = $this->load("[stylesheets]\nfound.css = screen\nother.less = print\nmissing.css = all\n");

        $this->assertSame(DOKU_BASE, $styles['stylesheets']['screen'][$this->dir . 'found.less']);
        $this->assertSame(DOKU_BASE, $styles['stylesheets']['print'][$this->dir . 'other.css']);
        $this->assertSame(
            [
                'Stylesheet found.css not found, using found.less instead. ' .
                'Please contact developer of "dokuwiki" template.',
                'Stylesheet other.less not found, using other.css instead. ' .
                'Please contact developer of "dokuwiki" template.',
                'Stylesheet missing.css not found, please contact the developer of "dokuwiki" template.',
            ],
            $this->messages
        );
    }

    public function testMissingStylesheetsAreOnlyReportedForDebugging(): void
    {
        global $conf;
        $conf['allowdebug'] = 0;
        io_saveFile($this->dir . 'found.less', '');

        $this->load("[stylesheets]\nfound.css = screen\nmissing.css = all\n");

        $this->assertSame([], $this->messages);
    }

    public function testStylesheetsOfAllModesAreCombined(): void
    {
        io_saveFile($this->dir . 'a.css', '');
        io_saveFile($this->dir . 'b.css', '');

        $styles = $this->load("[stylesheets]\na.css = screen\nb.css = screen\n");

        $screen = $styles['stylesheets']['screen'];
        $this->assertSame([$this->dir . 'a.css', $this->dir . 'b.css'], array_keys($screen));
        foreach ($screen as $base) {
            $this->assertSame(DOKU_BASE, $base);
        }
    }

    public function testRelativeUrlsInReplacementsGetTheBase(): void
    {
        $styles = $this->load(
            "[replacements]\n" .
            "__plain__ = \"url(img/a.png)\"\n" .
            "__quoted__ = \"url('img/a.png')\"\n" .
            "__absolute__ = \"url(/img/a.png)\"\n" .
            "__external__ = \"url(https://example.com/a.png)\"\n" .
            "__data__ = \"url(data:image/png;base64,AAAA)\"\n"
        );

        $replacements = $styles['replacements'];
        $this->assertSame('url(' . DOKU_BASE . 'img/a.png)', $replacements['__plain__']);
        $this->assertSame("url('" . DOKU_BASE . "img/a.png')", $replacements['__quoted__']);
        $this->assertSame('url(/img/a.png)', $replacements['__absolute__']);
        $this->assertSame('url(https://example.com/a.png)', $replacements['__external__']);
        $this->assertSame('url(data:image/png;base64,AAAA)', $replacements['__data__']);
        // the defaults are kept
        $this->assertSame('#fff', $replacements['__background__']);
    }

    public function testThePreviewOverridesTheReplacements(): void
    {
        global $conf;
        io_saveFile($conf['cachedir'] . '/preview.ini', "[replacements]\n__text__ = \"#123\"\n");

        $ini = "[replacements]\n__text__ = \"#456\"\n";
        $this->assertSame('#456', $this->load($ini)['replacements']['__text__']);
        // the preview stays in the config cascade afterwards, so it has to come last
        $this->assertSame('#123', $this->load($ini, true)['replacements']['__text__']);
    }

    public function testTheStylesAreCachedUnlessReinitialized(): void
    {
        $this->load("[replacements]\n__text__ = \"#456\"\n");
        io_saveFile($this->dir . 'style.ini', "[replacements]\n__text__ = \"#789\"\n");

        $this->assertSame('#456', (new StyleUtils('dokuwiki'))->cssStyleini()['replacements']['__text__']);
        $this->assertSame('#789', (new StyleUtils('dokuwiki', false, true))->cssStyleini()['replacements']['__text__']);
    }

    public function testTheTemplateDefaultsToTheConfiguredOne(): void
    {
        global $conf, $config_cascade;
        $conf['template'] = 'mytpl';
        io_saveFile($this->dir . 'mytpl/style.ini', "[replacements]\n__text__ = \"#abc\"\n");
        $config_cascade['styleini'] = ['default' => [$this->dir . '%TEMPLATE%/style.ini']];

        $styles = (new StyleUtils('', false, true))->cssStyleini();

        $this->assertSame('#abc', $styles['replacements']['__text__']);
    }

    public function testTheDefaultGroupIsRelativeToTheTemplate(): void
    {
        global $config_cascade;
        io_saveFile($this->dir . 'a.css', '');
        io_saveFile($this->dir . 'style.ini', "[stylesheets]\na.css = screen\n");
        $config_cascade['styleini'] = ['default' => [$this->dir . 'style.ini']];

        $styles = (new StyleUtils('dokuwiki', false, true))->cssStyleini();

        $this->assertSame(tpl_basedir('dokuwiki'), $styles['stylesheets']['screen'][$this->dir . 'a.css']);
    }
}
