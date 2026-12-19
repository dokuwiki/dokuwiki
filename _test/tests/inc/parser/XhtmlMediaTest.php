<?php

/**
 * Media and special links of Doku_Renderer_xhtml, returned and written to the document.
 */
class XhtmlMediaTest extends DokuWikiTest
{
    private Doku_Renderer_xhtml $R;

    public function setUp(): void
    {
        parent::setUp();
        global $ID;
        $ID = 'ns:page';
        $this->R = new Doku_Renderer_xhtml();
        $this->R->interwiki = getInterwiki();
    }

    /**
     * @param array<string, string|int> $attrs
     */
    private function img(string $src, string $class, array $attrs): string
    {
        $html = '<img src="' . $src . '" class="' . $class . '" loading="lazy"';
        foreach ($attrs as $key => $value) $html .= ' ' . $key . '="' . $value . '"';
        return $html . ' />';
    }

    /**
     * Call a renderer method once returning the HTML and once writing it to the document.
     *
     * @param mixed[] $args
     * @return string the returned HTML, after checking that the document got the same
     */
    private function both(string $method, array $args): string
    {
        $returned = $this->R->$method(...[...$args, true]);
        $this->R->doc = '';
        $this->R->$method(...$args);
        $this->assertSame($returned, $this->R->doc, 'returned and written HTML differ');
        return $returned;
    }

    public function testInternalImageWithDetailsLink(): void
    {
        $id = 'wiki:dokuwiki-128.png';
        $html = $this->both('internalmedia', [$id, 'T', 'center', 40, 30, 'nocache', 'details']);
        $this->assertSame(
            '<a href="' . ml($id, ['id' => 'ns:page', 'cache' => 'nocache', 'rev' => ''], false)
                . '" class="media" title="' . $id . '">'
            . $this->img(ml($id, ['w' => 40, 'h' => 30, 'cache' => 'nocache']), 'mediacenter', [
                'title' => 'T', 'alt' => 'T', 'width' => 40, 'height' => 30,
            ]) . '</a>',
            $html
        );
    }

    public function testInternalImageDirectLinkWithHash(): void
    {
        $id = 'wiki:dokuwiki-128.png';
        $html = $this->both('internalmedia', [$id . '#frag', null, null, null, null, 'cache', 'direct']);
        $this->assertSame(
            '<a href="' . ml($id, ['id' => 'ns:page', 'cache' => 'cache', 'rev' => ''], true)
                . '#frag" class="media" title="' . $id . '">'
            . $this->img(ml($id, ['cache' => 'cache']), 'media', ['alt' => '']) . '</a>',
            $html
        );
    }

    public function testInternalImageWithoutLink(): void
    {
        $id = 'wiki:dokuwiki-128.png';
        $this->assertSame(
            $this->img(ml($id), 'media', ['title' => 'T', 'alt' => 'T']),
            $this->both('internalmedia', [$id, 'T', null, null, null, null, 'nolink'])
        );
    }

    public function testInternalVideoIsNotLinked(): void
    {
        $html = $this->both('internalmedia', ['wiki:kind_zu_katze.ogv', 'Vid', null, 100, 80, null, null]);
        $this->assertStringStartsWith(
            '<video class="media" title="Vid" width="100" height="80" controls="controls" poster="'
                . ml('wiki:kind_zu_katze.png') . '">',
            $html
        );
        $this->assertStringEndsWith('</video>' . "\n", $html);
    }

    public function testInternalFileLinkWithSizeAndMissingFile(): void
    {
        $this->assertSame(
            '<a href="' . ml('wiki:missing.pdf', ['id' => 'ns:page', 'cache' => null, 'rev' => ''], true) . '"'
            . ' class="media mediafile mf_pdf wikilink2" title="wiki:missing.pdf">missing.pdf</a>',
            $this->both('internalmedia', ['wiki:missing.pdf', null, null, null, null, null, 'linkonly'])
        );

        $id = 'wiki:dokuwiki-128.png';
        $this->assertSame(
            '<a href="' . ml($id, ['id' => 'ns:page', 'cache' => null, 'rev' => ''], true)
                . '" class="media mediafile mf_png"'
            . ' title="' . $id . ' (' . filesize_h((int)filesize(mediaFN($id))) . ')">Only</a>',
            $this->both('internalmedia', [$id, 'Only', null, null, null, null, 'linkonly'])
        );
    }

    public function testExternalImage(): void
    {
        $src = 'https://example.com/a.png';
        $this->assertSame(
            '<a href="' . ml($src, ['cache' => 'recache']) . '#x" class="media" title="' . $src . '">'
            . $this->img(ml($src, ['w' => 20, 'h' => 10, 'cache' => 'recache']), 'medialeft', [
                'title' => 'Ext', 'alt' => 'Ext', 'width' => 20, 'height' => 10,
            ]) . '</a>',
            $this->both('externalmedia', [$src . '#x', 'Ext', 'left', 20, 10, 'recache', null])
        );
        $this->assertSame(
            $this->img(ml($src, ['cache' => null]), 'media', ['title' => 'NL', 'alt' => 'NL']),
            $this->both('externalmedia', [$src, 'NL', null, null, null, null, 'nolink'])
        );
    }

    public function testExternalVideoAndFile(): void
    {
        $video = $this->both('externalmedia', ['https://example.com/a.mp4', 'Vid', null, null, null, null, null]);
        $this->assertStringStartsWith(
            '<video class="media" title="Vid" width="320" height="240" controls="controls">' . "\n"
            . '<source src="https://example.com/a.mp4" type="video/mp4" />',
            $video
        );

        $src = 'https://example.com/a.pdf';
        $this->assertSame(
            '<a href="' . ml($src, ['cache' => null]) . '" class="media mediafile mf_pdf" title="' . $src . '">Doc</a>',
            $this->both('externalmedia', [$src, 'Doc', null, null, null, null, null])
        );
    }

    public function testExternalInterwikiMedia(): void
    {
        $src = 'https://en.wikipedia.org/wiki/Foo.png';
        $this->assertSame(
            '<a href="' . ml($src, ['cache' => null]) . '" class="media" title="' . $src . '">'
            . $this->img(ml($src, ['cache' => null]), 'media', ['alt' => '']) . '</a>',
            $this->both('externalmedia', ['wp>Foo.png', null, null, null, null, null, null])
        );

        // an unknown shortcut without default leaves only the reference as text
        unset($this->R->interwiki['default']);
        $this->assertSame('Foo.png', $this->both('externalmedia', ['nope>Foo.png', null, null, null, null, null,
            null]));
    }

    public function testSpecialLinks(): void
    {
        $this->assertSame(
            '<a href="#some_head" title="ns:page ↵" class="wikilink1">Name</a>',
            $this->both('locallink', ['Some Head', 'Name'])
        );
        $this->assertSame(
            '<a href="/doku.php?id=ns:camelcase" class="wikilink2" title="ns:camelcase" rel="nofollow" '
                . 'data-wiki-id="ns:camelcase">CamelCase</a>',
            $this->both('camelcaselink', ['CamelCase'])
        );
        $this->assertSame(
            '<a href="file://///srv/a b" class="windows" title="\\\\srv\\a b">\\\\srv\\a b</a>',
            $this->both('windowssharelink', ['\\\\srv\\a b', null])
        );
    }

    public function testEmailLinkWithImage(): void
    {
        $image = [
            'type' => 'internalmedia', 'src' => 'wiki:dokuwiki-128.png', 'title' => 'img', 'align' => null,
            'width' => 20, 'height' => null, 'cache' => null, 'linking' => null,
        ];
        $this->assertSame(
            '<a href="mailto:&#97;&#64;&#98;&#46;&#99;" class="media" title="&#97;&#64;&#98;&#46;&#99;">'
            . $this->img(ml('wiki:dokuwiki-128.png', ['w' => 20]), 'media', ['title' => 'img', 'alt' => 'img',
            'width' => 20])
            . '</a>',
            $this->both('emaillink', ['a@b.c', $image])
        );
    }
}
