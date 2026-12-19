<?php

namespace dokuwiki\test\Ui;

use dokuwiki\Ui\Index;

/**
 * The sitemap, dokuwiki\Ui\Index.
 */
class IndexTest extends \DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        global $ID;
        $ID = 'start';
        foreach (['idx:a', 'idx:sub:b', 'idx:c'] as $page) saveWikiText($page, 'text', 'created');
    }

    private function directory(string $id, string $name, string $rel = ''): string
    {
        return '<a href="' . wl('start', 'idx=' . rawurlencode($id)) . '" title="' . $id . '" class="idx_dir"' . $rel
            . '>'
            . '<strong>' . $name . '</strong></a>';
    }

    public function testShowsIntroAndTheTreeOfTheNamespace(): void
    {
        ob_start();
        (new Index('idx'))->show();
        $html = (string)ob_get_clean();

        $this->assertStringStartsWith(p_locale_xhtml('index') . '<div id="index__tree" class="index__tree">' . NL
            . '<ul class="idx">', $html);
        $this->assertStringContainsString(
            '<li class="open"><div class="li">' . $this->directory('idx', 'idx') . '</div>' . NL
            . '<ul class="idx">' . NL
            . '<li class="closed"><div class="li">' . $this->directory('idx:sub', 'sub') . '</div></li>' . NL
            . '<li class="level2" ><div class="li">' . html_wikilink(':idx:a', 'a') . '</div></li>' . NL,
            $html
        );
        $this->assertStringEndsWith('</ul>' . NL . '</div>', $html);
    }

    public function testTheCurrentPageIsMarkedInTheIndexAction(): void
    {
        global $INFO, $ACT;
        $INFO = ['id' => 'idx:a'];
        $ACT = 'index';
        $html = (new Index('idx:sub'))->sitemap();

        $this->assertStringContainsString(
            '<li class="open"><div class="li">' . $this->directory('idx:sub', 'sub') . '</div>' . NL
            . '<ul class="idx">' . NL
            . '<li class="level3" ><div class="li">' . html_wikilink(':idx:sub:b', 'b') . '</div></li>',
            $html
        );
        $this->assertStringContainsString('<li class="level2 bounce"  id="scroll__here"><div class="li">', $html);

        $ACT = 'show';
        $this->assertStringNotContainsString('scroll__here', (new Index('idx:sub'))->sitemap());
    }

    public function testWithoutNamespaceTheNamespaceOfThePageIsOpened(): void
    {
        global $ID;
        $ID = 'idx:sub:b';
        $html = (new Index())->sitemap();
        $this->assertStringContainsString('<li class="level3" ><div class="li">', $html);

        $ID = 'toplevel';
        $html = (new Index())->sitemap();
        $this->assertStringContainsString('<li class="closed"><div class="li">', $html);
        $this->assertStringNotContainsString('<li class="open">', $html);
    }

    public function testNamespaceLinksAreNofollowExceptOnTheStartPage(): void
    {
        global $ID, $conf;
        $index = new Index();
        $dir = ['id' => 'idx:sub', 'type' => 'd', 'level' => 2, 'open' => false];

        $this->assertSame($this->directory('idx:sub', 'sub'), $index->formatListItem($dir));

        $conf['sitemap'] = 1;
        // the attribute follows the class without a space
        $this->assertSame($this->directory('idx:sub', 'sub', 'rel="nofollow"'), $index->formatListItem($dir));

        $conf['sitemap'] = 0;
        $ID = 'other';
        $html = $index->formatListItem($dir);
        $this->assertSame(
            '<a href="' . wl('other', 'idx=idx%3Asub')
                . '" title="idx:sub" class="idx_dir"rel="nofollow"><strong>sub</strong></a>',
            $html
        );
    }

    public function testPageLinksUseHeadingsWhenConfigured(): void
    {
        global $conf;
        $index = new Index();
        $page = ['id' => 'idx:a', 'type' => 'f', 'level' => 2];
        $this->assertSame(html_wikilink(':idx:a', 'a'), $index->formatListItem($page));

        $conf['useheading'] = 'navigation';
        $this->assertSame(html_wikilink(':idx:a'), $index->formatListItem($page));
    }

    public function testListItemTags(): void
    {
        $index = new Index();
        $this->assertSame('<li class="open">', $index->tagListItem(['type' => 'd', 'open' => true, 'level' => 1]));
        $this->assertSame('<li class="closed">', $index->tagListItem(['type' => 'd', 'open' => false, 'level' => 1]));
        $this->assertSame('<li class="level4" >', $index->tagListItem(['type' => 'f', 'id' => 'x', 'level' => 4]));
    }
}
