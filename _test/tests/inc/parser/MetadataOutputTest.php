<?php

/**
 * The metadata (abstract, table of contents, relations) that Doku_Renderer_metadata collects,
 * and the summary of Doku_Renderer_xhtmlsummary.
 */
class MetadataOutputTest extends DokuWikiTest
{
    private const PAGE = "====== Title ======\nIntro **bold** HTML :-) a -> b 640x480 \"q\"\n\n"
        . "  * one\n    * two\n  - three\n\n> quoted\n\n----\n\n"
        . "<code>\ncode here\n</code>\n<file>\nfile here\n</file>\n"
        . "  pre text\n\n"
        . "[[https://example.com|Ex]] [[https://example.org]] <mail@example.com> [[wp>Foo#x]] [[wiki:syntax?a=b#x|Sy]] "
        . "[[\\\\srv\\share]] {{wiki:dokuwiki-128.png|Pic}} {{https://example.com/a.png}}\n\n"
        . "===== Second =====\n=== Deep ===\n==== Third ====";

    /**
     * Save a page and return its rendered metadata.
     *
     * @return array{description: array<string, mixed>, relation: array<string, mixed>, internal: mixed, title?: string}
     */
    private function metadata(string $id, string $text): array
    {
        global $ID;
        $ID = $id;
        saveWikiText($id, $text, 'created');
        $meta = p_get_metadata($id, '', METADATA_RENDER_UNLIMITED);
        $this->assertIsArray($meta);
        /** @var array{description: array<string, mixed>, relation: array<string, mixed>, internal: mixed,
            title?: string} $meta */
        return $meta;
    }

    public function testAbstractAndTableOfContents(): void
    {
        $meta = $this->metadata('meta:page', self::PAGE);

        $this->assertSame(
            "Title\n\nIntro bold HTML :-) a -> b 640×480 “q”\n\n"
            . "\t*  one\n\t\t*  two\n\n\n\t*  three\n\n\t\"quoted\"\n\n----------\n\n\ncode here\n\n\n\nfile here\n\n"
            . "pre text\nEx <https://example.org> <mail@example.com> Foo Sy <\\\\srv\\share> [Pic] "
            . "\n\nSecond\n\nDeep\n\nThird",
            $meta['description']['abstract']
        );
        $this->assertSame([
            ['hid' => 'title', 'title' => 'Title', 'type' => 'ul', 'level' => 1],
            ['hid' => 'second', 'title' => 'Second', 'type' => 'ul', 'level' => 2],
            ['hid' => 'third', 'title' => 'Third', 'type' => 'ul', 'level' => 3],
        ], $meta['description']['tableofcontents']);
        $this->assertSame('Title', $meta['title'] ?? null);
        $this->assertSame(['wiki:syntax' => true], $meta['relation']['references']);
        $this->assertSame(['wiki:dokuwiki-128.png' => true], $meta['relation']['media']);
        $this->assertSame('wiki:dokuwiki-128.png', $meta['relation']['firstimage']);
        $this->assertSame(['cache' => true, 'toc' => true], $meta['internal']);
    }

    public function testTableOfContentsLevels(): void
    {
        global $conf;
        $conf['toptoclevel'] = 2;
        $conf['maxtoclevel'] = 3;
        $meta = $this->metadata('meta:toc', "====== One ======\n===== Two =====\n==== Three ====\n=== Four ===");

        $this->assertSame([
            ['hid' => 'two', 'title' => 'Two', 'type' => 'ul', 'level' => 1],
            ['hid' => 'three', 'title' => 'Three', 'type' => 'ul', 'level' => 2],
        ], $meta['description']['tableofcontents']);
    }

    public function testLinksWithImages(): void
    {
        $meta = $this->metadata(
            'meta:links',
            '[[wiki:syntax|{{wiki:dokuwiki-128.png}}]] [[https://example.com|{{https://example.com/b.png}}]] '
            . '[[#local|{{wiki:kind_zu_katze.png}}]] [[wp>Foo|{{wiki:test.svg}}]]'
        );

        // a local link adds nothing to the abstract
        $this->assertSame('syntax <https://example.com>  Foo', $meta['description']['abstract']);
        $this->assertSame(
            ['wiki:dokuwiki-128.png' => true, 'wiki:kind_zu_katze.png' => true, 'wiki:test.svg' => true],
            $meta['relation']['media']
        );
        $this->assertSame('wiki:dokuwiki-128.png', $meta['relation']['firstimage']);
    }

    public function testFirstImage(): void
    {
        $meta = $this->metadata(
            'meta:img',
            '{{wiki:kind_zu_katze.ogv}} {{https://example.com/a.png#x}} {{wiki:kind_zu_katze.png}}'
        );
        $this->assertSame('https://example.com/a.png', $meta['relation']['firstimage']);

        $meta = $this->metadata('meta:img', '{{.:pic.webp}}');
        $this->assertSame('meta:pic.webp', $meta['relation']['firstimage']);
    }

    public function testLinkTitlesUseHeadings(): void
    {
        global $conf;
        $conf['useheading'] = 'content';
        saveWikiText('meta:target', '====== Target Heading ======', 'created');
        p_get_metadata('meta:target', 'title', METADATA_RENDER_UNLIMITED);
        $meta = $this->metadata('meta:titles', '[[meta:target]] [[meta:target| ]] [[meta:other]]');

        $this->assertSame('Target Heading Target Heading other', $meta['description']['abstract']);
    }

    public function testNamespaceSeparatorInSimpleTitles(): void
    {
        global $conf;
        $conf['useslash'] = 1;
        $meta = $this->metadata('meta:slash', '[[wiki/syntax]] [[a:b]]');
        $this->assertSame('syntax b', $meta['description']['abstract']);
    }

    public function testLongAbstractsAreCut(): void
    {
        $meta = $this->metadata('meta:long', str_repeat('word ', 200));
        $this->assertSame(
            \dokuwiki\Utf8\PhpString::substr(trim(str_repeat('word ', 200)), 0, Doku_Renderer_metadata::ABSTRACT_MAX)
                . '…',
            $meta['description']['abstract']
        );
    }

    public function testSummaryEndsWithTheFirstSection(): void
    {
        $info = [];
        $html = p_render(
            'xhtmlsummary',
            p_get_instructions("====== Title ======\nfirst\n\n===== Two =====\nsecond"),
            $info
        );

        $this->assertSame("\n<div>\n\n<h1>Title</h1>\n\n<p>\nfirst\n</p>\n\n</div>\n", $html);
        $this->assertSame('Title', $info['sum_pagetitle']);
    }

    public function testSummaryEndsAfterTwoParagraphs(): void
    {
        $info = [];
        $html = p_render('xhtmlsummary', p_get_instructions("one\n\ntwo\n\nthree"), $info);
        $this->assertSame("\n<div>\n\n<p>\none\n</p>\n\n<p>\ntwo\n</p>\n\n</div>\n", $html);
        $this->assertArrayNotHasKey('sum_pagetitle', $info);
    }

    public function testSummaryOfASingleParagraphIsEmpty(): void
    {
        $info = [];
        // nothing ends the capture, so nothing is kept
        $this->assertSame("\n</div>\n", p_render('xhtmlsummary', p_get_instructions('only one'), $info));
    }
}
