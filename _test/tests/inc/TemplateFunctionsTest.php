<?php

use dokuwiki\test\mock\AuthPlugin;

/**
 * Template and HTML helpers of inc/template.php and inc/html.php not covered elsewhere
 */
class TemplateFunctionsTest extends DokuWikiTest
{
    public function testYouAreHere(): void
    {
        global $conf, $ID, $lang;
        $conf['youarehere'] = 1;
        $ID = 'wiki:syntax';

        $this->assertSame(
            '<span class="bchead">' . $lang['youarehere'] . ' </span>' .
            '<span class="home">' . tpl_pagelink(':' . $conf['start'], null, true) . '</span>' .
            ' » ' . tpl_pagelink('wiki:', null, true) .
            ' » ' . tpl_pagelink('wiki:syntax', null, true),
            tpl_youarehere(null, true)
        );

        ob_start();
        $this->assertTrue(tpl_youarehere(' / '));
        $this->assertStringContainsString(' / ' . tpl_pagelink('wiki:syntax', null, true), (string)ob_get_clean());
    }

    public function testYouAreHereOnStartPages(): void
    {
        global $conf, $ID;
        $conf['youarehere'] = 1;

        $ID = $conf['start'];
        $this->assertStringEndsWith('</span>', (string)tpl_youarehere(null, true));

        // the start page of a namespace is not repeated
        saveWikiText('crumbs:' . $conf['start'], 'text', 'create');
        $ID = 'crumbs:' . $conf['start'];
        $html = (string)tpl_youarehere(null, true);
        $this->assertSame(1, substr_count($html, 'title="crumbs:' . $conf['start'] . '"'));

        $conf['youarehere'] = 0;
        $this->assertFalse(tpl_youarehere(null, true));
    }

    public function testTemplateConfig(): void
    {
        global $conf;
        $conf['tpl'][$conf['template']]['color'] = 'blue';

        // the default template has no conf/default.php
        $this->assertFalse(tpl_loadConfig());
        $this->assertSame('blue', tpl_getConf('color'));
        $this->assertSame('fallback', tpl_getConf('missing', 'fallback'));
    }

    public function testIncludePage(): void
    {
        global $AUTH_ACL, $conf, $ID;
        saveWikiText('incl:sidebar', 'Sidebar **text**', 'create');

        ob_start();
        $html = tpl_include_page('incl:sidebar');
        $this->assertSame($html, ob_get_clean());
        $this->assertStringContainsString('<strong>text</strong>', (string)$html);

        // the nearest page with that name up the namespaces of the current page
        $ID = 'incl:deep:page';
        $this->assertStringContainsString('Sidebar', (string)tpl_include_page('sidebar', false, true));
        $this->assertFalse(tpl_include_page('nosuchpage', false, true));

        $conf['useacl'] = 1;
        $AUTH_ACL = ["*\t@ALL\t0"];
        $this->assertFalse(tpl_include_page('incl:sidebar', false));
    }

    public function testParent(): void
    {
        global $conf;
        saveWikiText('parent:' . $conf['start'], 'text', 'create');

        $this->assertSame('parent:' . $conf['start'], tpl_getparent('parent:child'));
        // the namespace start page has the parent namespace as parent
        $this->assertSame($conf['start'], tpl_getparent('parent:' . $conf['start']));
    }

    public function testUserinfo(): void
    {
        global $lang, $auth, $INFO;
        $auth = new AuthPlugin();
        $INFO = ['userinfo' => ['name' => 'Jane Doe']];

        $this->assertFalse(tpl_userinfo());

        $_SERVER['REMOTE_USER'] = 'jane';
        ob_start();
        try {
            $this->assertTrue(tpl_userinfo());
        } finally {
            unset($_SERVER['REMOTE_USER']);
        }
        $this->assertStringStartsWith($lang['loggedinas'] . ' ', (string)ob_get_clean());
    }

    public function testSizeChange(): void
    {
        $this->assertSame('<span class="sizechange positive">+' . filesize_h(10) . '</span>', html_sizechange(10));
        $this->assertSame('<span class="sizechange negative">-' . filesize_h(10) . '</span>', html_sizechange(-10));
        $this->assertSame('<span class="sizechange">±' . filesize_h(0) . '</span>', html_sizechange(0));
        $this->assertNull(html_sizechange(null)); // @phpstan-ignore argument.type
    }

    public function testFlashObject(): void
    {
        global $lang;
        $html = html_flashobject('/movie.swf', 0, 0, ['quality' => 'high'], ['a' => 'b c'], ['id' => 'f']);

        $this->assertStringContainsString(
            '<object id="f" width="425" height="350" type="application/x-shockwave-flash" data="/movie.swf">',
            $html
        );
        $this->assertStringContainsString('classid="clsid:D27CDB6E-AE6D-11cf-96B8-444553540000"', $html);
        $this->assertStringContainsString('<param name="quality" value="high" />', $html);
        $this->assertStringContainsString('<param name="FlashVars" value="a=b%20c" />', $html);
        $this->assertStringContainsString($lang['noflash'], $html);
        $this->assertStringContainsString(
            "No Flash\n",
            html_flashobject('/m.swf', 10, 20, null, null, null, 'No Flash')
        );
    }

    public function testDebugPageHidesSecrets(): void
    {
        global $conf, $INFO;
        $conf['dwtest_password'] = 'secret-value';
        $INFO = ['userinfo' => ['pass' => 'secret-value']];

        ob_start();
        html_debug();
        $html = (string)ob_get_clean();

        $this->assertStringContainsString('<b>$conf:</b>', $html);
        $this->assertStringContainsString('<b>PHP Version:</b><pre>' . phpversion() . '</pre>', $html);
        $this->assertStringNotContainsString('secret-value', $html);
    }
}
