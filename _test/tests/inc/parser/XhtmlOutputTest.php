<?php

/**
 * The XHTML that Doku_Renderer_xhtml renders for wiki syntax, compared as a whole.
 */
class XhtmlOutputTest extends DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        global $ID;
        $ID = 'ns:page';
    }

    private function render(string $text): string
    {
        return (string)p_render('xhtml', p_get_instructions($text), $info);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideSyntax(): array
    {
        return [
            'code' => ["<code>\n  plain\n</code>", '<pre class="code">  plain</pre>' . "\n"],
            'code with surrounding newlines kept once' => ["<code>\n\nx\n\n</code>", '<pre class="code">' . "\nx\n"
                . '</pre>' . "\n"],
            'code with language' => [
                "<code php>\necho 1;\n</code>",
                '<pre class="code php"><span class="kw1">echo</span> <span class="nu0">1</span><span class="sy0">'
                    . ';</span></pre>' . "\n",
            ],
            'file with name' => [
                "<file php my.php>\necho 1;\n</file>",
                '<dl class="file">' . "\n"
                . '<dt><a href="/doku.php?do=export_code&amp;id=ns:page&amp;codeblock=0" title="Download Snippet"'
                . ' class="mediafile mf_php">my.php</a></dt>' . "\n"
                . '<dd><pre class="code file php"><span class="kw1">echo</span> <span class="nu0">1</span>'
                . '<span class="sy0">;</span></pre>' . "\n"
                . '</dd></dl>' . "\n",
            ],
            'code with name but no language' => [
                "<code - my.txt>\ntext\n</code>\n<code>\nsecond\n</code>\n<code - b.txt>\nthird\n</code>",
                '<dl class="code">' . "\n"
                . '<dt><a href="/doku.php?do=export_code&amp;id=ns:page&amp;codeblock=0" title="Download Snippet"'
                . ' class="mediafile mf_txt">my.txt</a></dt>' . "\n"
                . '<dd><pre class="code">text</pre>' . "\n" . '</dd></dl>' . "\n"
                . '<pre class="code">second</pre>' . "\n"
                // the code blocks are counted for the download links
                . '<dl class="code">' . "\n"
                . '<dt><a href="/doku.php?do=export_code&amp;id=ns:page&amp;codeblock=2" title="Download Snippet"'
                . ' class="mediafile mf_txt">b.txt</a></dt>' . "\n"
                . '<dd><pre class="code">third</pre>' . "\n" . '</dd></dl>' . "\n",
            ],
            'preformatted' => ["  indented\n  <lines>", '<pre class="code">indented' . "\n" . '&lt;lines&gt;</pre>'
                . "\n"],
            'quote' => [
                "> quoted\n>> deeper",
                '<blockquote><div class="no">' . "\n" . 'quoted<blockquote><div class="no">' . "\n"
                . 'deeper</div></blockquote>' . "\n" . '</div></blockquote>' . "\n",
            ],
            'horizontal rule' => ['----', '<hr />' . "\n"],
            'smiley' => [
                'hi :-) there',
                "\n<p>\nhi " . '<img src="/lib/images/smileys/smile.svg" class="icon smiley" alt=":-)" />'
                    . " there\n</p>\n",
            ],
            'acronym' => ['use HTML here', "\n<p>\nuse " . '<abbr title="HyperText Markup Language">HTML</abbr>'
                . " here\n</p>\n"],
            'entities' => ['a -> b (c) 640x480', "\n<p>\na → b © 640&times;480\n</p>\n"],
            'typography' => ['"double" it\'s', "\n<p>\n“double” it&#039;s\n</p>\n"],
            'no formatting' => ['<nowiki>**x**</nowiki> %%//y//%%', "\n<p>\n**x** //y//\n</p>\n"],
            'formatting' => [
                "**b** //i// __u__ ''m'' <sub>s</sub> <sup>p</sup> <del>d</del> a\\\\ b",
                "\n<p>\n"
                    . '<strong>b</strong> <em>i</em> <em class="u">u</em> <code>m</code> <sub>s</sub> <sup>p</sup>'
                . ' <del>d</del> a<br/>' . "\nb\n</p>\n",
            ],
            'internal links' => [
                '[[wiki:syntax]] [[wiki:syntax#intro|Title]] [[missing]] [[.:rel]]',
                "\n<p>\n"
                . '<a href="/doku.php?id=wiki:syntax" class="wikilink1" title="wiki:syntax" '
                . 'data-wiki-id="wiki:syntax">syntax</a> '
                . '<a href="/doku.php?id=wiki:syntax#intro" class="wikilink1" title="wiki:syntax" '
                . 'data-wiki-id="wiki:syntax">Title</a> '
                . '<a href="/doku.php?id=ns:missing" class="wikilink2" title="ns:missing" rel="nofollow" '
                . 'data-wiki-id="ns:missing">missing</a> '
                . '<a href="/doku.php?id=ns:rel" class="wikilink2" title="ns:rel" rel="nofollow" '
                . 'data-wiki-id="ns:rel">rel</a>'
                . "\n</p>\n",
            ],
            'external links' => [
                '[[https://example.com|Ex]] https://example.org www.example.net',
                "\n<p>\n"
                . '<a href="https://example.com" class="urlextern" title="https://example.com" rel="ugc nofollow">'
                . 'Ex</a> '
                . '<a href="https://example.org" class="urlextern" title="https://example.org" rel="ugc nofollow">'
                . 'https://example.org</a> '
                . '<a href="http://www.example.net" class="urlextern" title="http://www.example.net" rel="ugc '
                . 'nofollow">www.example.net</a>'
                . "\n</p>\n",
            ],
            'interwiki links' => [
                '[[wp>Foo|Wiki]] [[doku>wiki]]',
                "\n<p>\n"
                . '<a href="https://en.wikipedia.org/wiki/Foo" class="interwiki iw_wp" '
                . 'title="https://en.wikipedia.org/wiki/Foo">Wiki</a> '
                . '<a href="https://www.dokuwiki.org/wiki" class="interwiki iw_doku" '
                . 'title="https://www.dokuwiki.org/wiki">wiki</a>'
                . "\n</p>\n",
            ],
            'windows share' => [
                '[[\\\\server\\share|Share]]',
                "\n<p>\n" . '<a href="file://///server/share" class="windows" title="\\\\server\\share">Share</a>'
                    . "\n</p>\n",
            ],
            'local link' => ['[[#section|Sect]]', "\n<p>\n"
                . '<a href="#section" title="ns:page ↵" class="wikilink1">Sect</a>' . "\n</p>\n"],
            'table' => [
                "^ h1 ^ h2 ^\n| a | b |\n|  c  ||\n| d | :::|\n|  right|left  |",
                '<div class="table sectionedit1"><table class="inline">' . "\n"
                . "\t<thead>\n\t" . '<tr class="row0">' . "\n\t\t"
                . '<th class="col0"> h1 </th><th class="col1"> h2 </th>' . "\n\t</tr>\n\t</thead>\n\t<tbody>\n\t"
                . '<tr class="row1">' . "\n\t\t" . '<td class="col0"> a </td><td class="col1"> b </td>'
                . "\n\t</tr>\n\t"
                . '<tr class="row2">' . "\n\t\t" . '<td class="col0 centeralign" colspan="2">  c  </td>'
                . "\n\t</tr>\n\t"
                . '<tr class="row3">' . "\n\t\t" . '<td class="col0"> d </td>' . "\n\t</tr>\n\t"
                . '<tr class="row4">' . "\n\t\t"
                . '<td class="col0 rightalign">  right</td><td class="col1 leftalign">left  </td>' . "\n\t</tr>\n\t"
                . "</tbody>\n</table></div>\n"
                . '<!-- EDIT{&quot;target&quot;:&quot;table&quot;,'
                . '&quot;name&quot;:&quot;&quot;,&quot;hid&quot;:&quot;table&quot;,'
                . '&quot;secid&quot;:1,&quot;range&quot;:&quot;1-59&quot;} -->',
            ],
            'lists' => [
                "  * one\n    * two\n  - three",
                "<ul>\n" . '<li class="level1 node"><div class="li"> one</div>' . "\n<ul>\n"
                . '<li class="level2"><div class="li"> two</div>' . "\n</li>\n</ul>\n</li>\n</ul>\n"
                . "<ol>\n" . '<li class="level1"><div class="li"> three</div>' . "\n</li>\n</ol>\n",
            ],
            'headers with section edits' => [
                "====== One ======\ntext\n===== Two =====\nmore\n==== Three ====\nend",
                "\n" . '<h1 class="sectionedit1" id="one">One</h1>' . "\n" . '<div class="level1">'
                    . "\n\n<p>\ntext\n</p>\n\n</div>\n"
                . '<!-- EDIT{&quot;target&quot;:&quot;section&quot;,'
                . '&quot;name&quot;:&quot;One&quot;,&quot;hid&quot;:&quot;one&quot;,'
                . '&quot;codeblockOffset&quot;:0,&quot;secid&quot;:1,&quot;range&quot;:&quot;1-23&quot;} -->' . "\n"
                . '<h2 class="sectionedit2" id="two">Two</h2>' . "\n" . '<div class="level2">'
                . "\n\n<p>\nmore\n</p>\n\n</div>\n"
                . '<!-- EDIT{&quot;target&quot;:&quot;section&quot;,'
                . '&quot;name&quot;:&quot;Two&quot;,&quot;hid&quot;:&quot;two&quot;,'
                . '&quot;codeblockOffset&quot;:0,&quot;secid&quot;:2,&quot;range&quot;:&quot;24-44&quot;} -->' . "\n"
                . '<h3 class="sectionedit3" id="three">Three</h3>' . "\n" . '<div class="level3">'
                . "\n\n<p>\nend\n</p>\n\n</div>\n"
                . '<!-- EDIT{&quot;target&quot;:&quot;section&quot;,'
                . '&quot;name&quot;:&quot;Three&quot;,&quot;hid&quot;:&quot;three&quot;,'
                . '&quot;codeblockOffset&quot;:0,&quot;secid&quot;:3,&quot;range&quot;:&quot;45-&quot;} -->',
            ],
            'php and html blocks are escaped by default' => [
                '<php>echo 1;</php> <html><b>x</b></html>',
                "\n<p>\n&lt;php&gt;echo 1;&lt;/php&gt; &lt;html&gt;&lt;b&gt;x&lt;/b&gt;&lt;/html&gt;\n</p>\n",
            ],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('provideSyntax')]
    public function testSyntax(string $text, string $expected): void
    {
        $this->assertSame($expected, $this->render($text));
    }

    public function testFootnotes(): void
    {
        $html = $this->render('a((one)) b((two)) c((one))');
        $this->assertSame(1, preg_match('/id="fnt__(\d+)"/', $html, $match));
        $one = (int)($match[1] ?? 0);
        [$two, $three] = [$one + 1, $one + 2];

        $top = static fn($n) => '<sup><a href="#fn__' . $n . '" id="fnt__' . $n . '" class="fn_top">' . $n
            . ')</a></sup>';
        $bottom = static fn($n) => '<sup><a href="#fnt__' . $n . '" id="fn__' . $n . '" class="fn_bot">' . $n
            . ')</a></sup> ' . "\n";
        $this->assertSame(
            "\n<p>\na" . $top($one) . ' b' . $top($two) . ' c' . $top($three) . "\n</p>\n"
            . '<div class="footnotes">' . "\n"
            // the repeated footnote is listed with the first one
            . '<div class="fn">' . $bottom($one) . ', ' . $bottom($three) . '<div class="content">one</div></div>'
            . "\n"
            . '<div class="fn">' . $bottom($two) . '<div class="content">two</div></div>' . "\n"
            . '</div>' . "\n",
            $html
        );

        // footnote ids stay unique across documents
        $this->assertStringContainsString('id="fnt__' . ($three + 1) . '"', $this->render('x((again))'));
    }
}
