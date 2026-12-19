<?php

namespace dokuwiki\test\Ui\Media;

use dokuwiki\File\MediaFile;
use dokuwiki\Ui\Media\DisplayRow;
use dokuwiki\Ui\Media\DisplayTile;
use dokuwiki\test\Ui\JpegMetaTrait;

/**
 * The media list rows of the media popup (DisplayRow) and the tiles of the media manager (DisplayTile).
 */
class DisplayRowTest extends \DokuWikiTest
{
    use JpegMetaTrait;

    private const MTIME = 1000000000;

    public function setUp(): void
    {
        parent::setUp();
        foreach (['wiki:dokuwiki-128.png', 'wiki:exif-orient-6.jpg', 'wiki:kind_zu_katze.ogv'] as $id) {
            touch(mediaFN($id), self::MTIME);
        }
        clearstatcache();
    }

    /**
     * Log in jane with the given permission on everything.
     */
    private function permission(int $permission): void
    {
        global $conf, $AUTH_ACL, $USERINFO, $INPUT;
        $conf['useacl'] = 1;
        $AUTH_ACL = ["*\t@ALL\t$permission"];
        $INPUT->server->set('REMOTE_USER', 'jane');
        $USERINFO = ['grps' => ['user']];
    }

    private function render(DisplayTile $display): string
    {
        ob_start();
        $display->show();
        return (string)ob_get_clean();
    }

    /**
     * The view and media manager buttons of a row.
     */
    private function buttons(string $id): string
    {
        global $lang;
        return ' <a href="' . ml($id, '', true) . '" target="_blank"><img src="' . DOKU_BASE
            . 'lib/images/magnifier.png" '
            . 'alt="' . $lang['mediaview'] . '" title="' . $lang['mediaview'] . '" class="btn" /></a>'
            . ' <a href="' . wl('', ['do' => 'media', 'image' => $id, 'ns' => getNS($id)]) . '" target="_blank">'
            . '<img src="' . DOKU_BASE . 'lib/images/mediamanager.png" '
            . 'alt="' . $lang['btn_media'] . '" title="' . $lang['btn_media'] . '" class="btn" /></a>';
    }

    public function testRowOfANonImageWithDeleteButton(): void
    {
        global $lang;
        $this->permission(AUTH_DELETE);
        $id = 'wiki:kind_zu_katze.ogv';
        $html = $this->render(new DisplayRow(new MediaFile($id)));

        $info = dformat(self::MTIME) . ' ' . filesize_h((int)filesize(mediaFN($id)));
        $delete = DOKU_BASE . 'lib/exe/mediamanager.php?delete=' . rawurlencode($id) . '&amp;sectok='
            . getSecurityToken();
        $this->assertSame(
            '<div title="' . $id . '" ><a id="h_:' . $id . '" class="select mediafile mf_ogv">kind_zu_katze.ogv</a> '
            . '<span class="info">(' . $info . ')</span>' . NL
            . $this->buttons($id)
            . ' <a href="' . $delete . '" class="btn_media_delete" title="' . $id . '">'
            . '<img src="' . DOKU_BASE . 'lib/images/trash.png" alt="' . $lang['btn_delete'] . '" '
            . 'title="' . $lang['btn_delete'] . '" class="btn" /></a>'
            . '<div class="example" id="ex_wiki_kind_zu_katze.ogv">' . $lang['mediausage'] . ' <code>{{:' . $id
            . '}}</code></div>'
            . '<div class="clearer"></div>' . NL
            . '</div>' . NL,
            $html
        );
    }

    public function testRowOfAnImageWithoutDeletePermission(): void
    {
        $this->permission(AUTH_UPLOAD);
        $id = 'wiki:dokuwiki-128.png';
        $display = new DisplayRow(new MediaFile($id));
        $display->scrollIntoView();
        $display->relativeDisplay('wiki');
        $html = $this->render($display);

        $info = '128&#215;128 ' . dformat(self::MTIME) . ' ' . filesize_h((int)filesize(mediaFN($id)));
        $this->assertStringStartsWith(
            '<div title="' . $id . '" id="scroll__here"><a id="h_:' . $id . '" class="select mediafile mf_png">'
            . 'dokuwiki-128.png</a> <span class="info">(' . $info . ')</span>' . NL . $this->buttons($id)
            . '<div class="example" id="ex_wiki_dokuwiki-128.png">',
            $html
        );
        // images get a thumbnail, but no meta data paragraph without EXIF/IPTC fields
        $this->assertStringEndsWith(
            '<div class="detail"><div class="thumb"><a id="d_:' . $id . '" class="select">'
            . '<img src="' . ml($id, ['w' => 120, 'h' => 120])
            . '" alt="dokuwiki-128.png" loading="lazy" width="120" height="120" />'
            . '</a></div></div><div class="clearer"></div>' . NL . '</div>' . NL,
            $html
        );
    }

    public function testImageMetaDataInTheDetails(): void
    {
        $id = 'wiki:meta.jpg';
        copy(mediaFN('wiki:exif-orient-6.jpg'), mediaFN($id));
        $this->writeJpegMeta(mediaFN($id), [
            'Iptc.Headline' => 'A <title>',
            'Iptc.Caption' => str_repeat('d', 260),
            'Iptc.Keywords' => 'cats, dogs',
        ]);

        $html = $this->render(new DisplayRow(new MediaFile($id)));
        $this->assertStringContainsString(
            '</a></div><p><strong>A &lt;title&gt;</strong><br />' . str_repeat('d', 250) . '...<br />'
            . '<em>cats, dogs</em></p></div>',
            $html
        );
    }

    public function testImageDescriptionWithoutTitle(): void
    {
        $id = 'wiki:caption.jpg';
        copy(mediaFN('wiki:exif-orient-6.jpg'), mediaFN($id));
        $this->writeJpegMeta(mediaFN($id), ['Iptc.Caption' => 'only a caption']);

        $html = $this->render(new DisplayRow(new MediaFile($id)));
        $this->assertStringContainsString('</a></div><p>only a caption<br /></p></div>', $html);
    }

    /**
     * @param array<string, string> $params
     */
    private function mmUrl(array $params): string
    {
        $url = media_managerURL($params);
        $this->assertIsString($url);
        return $url;
    }

    public function testTile(): void
    {
        $id = 'wiki:dokuwiki-128.png';
        $display = new DisplayTile(new MediaFile($id));
        $html = $this->render($display);

        $url = $this->mmUrl(['image' => $id, 'ns' => 'wiki', 'tab_details' => 'view']);
        $this->assertSame(
            '<dl title="dokuwiki-128.png"><dt><a id="l_:' . $id . '" class="image thumb" href="' . $url . '">'
            . '<img src="' . ml($id, ['w' => 90, 'h' => 90])
            . '" alt="dokuwiki-128.png" loading="lazy" width="90" height="90" />'
            . '</a></dt>'
            . '<dd class="name"><a href="' . $url . '" id="h_:' . $id . '">dokuwiki-128.png</a></dd>'
            . '<dd class="size">128&#215;128</dd>'
            . '<dd class="date">' . dformat(self::MTIME) . '</dd>'
            . '<dd class="filesize">' . filesize_h((int)filesize(mediaFN($id))) . '</dd></dl>',
            $html
        );
    }

    public function testTileOfANonImageScrolledIntoView(): void
    {
        $id = 'wiki:kind_zu_katze.ogv';
        $display = new DisplayTile(new MediaFile($id));
        $display->scrollIntoView();
        $html = $this->render($display);

        // the attribute follows the title without a space
        $this->assertStringStartsWith('<dl title="kind_zu_katze.ogv"id="scroll__here"><dt>', $html);
        $this->assertStringContainsString(
            '<img src="' . DOKU_BASE
                . 'lib/images/fileicons/svg/ogv.svg" alt="kind_zu_katze.ogv" loading="lazy" width="90" height="90" />',
            $html
        );
        $this->assertStringContainsString('<dd class="size">&#160;</dd>', $html);
    }

    public function testIconFallbackAndRelativeDisplay(): void
    {
        $display = new DisplayTile(new MediaFile('other:file.unknownext'));
        $this->assertSame(DOKU_BASE . 'lib/images/fileicons/svg/file.svg', $display->getIconUrl());

        io_makeFileDir(mediaFN('ns:sub:file.png'));
        copy(mediaFN('wiki:dokuwiki-128.png'), mediaFN('ns:sub:file.png'));
        $display = new DisplayTile(new MediaFile('ns:sub:file.png'));
        $display->relativeDisplay('ns');
        $this->assertStringContainsString('id="h_:ns:sub:file.png">sub:file.png</a>', $this->render($display));
        $display->relativeDisplay('other');
        $this->assertStringContainsString('id="h_:ns:sub:file.png">ns:sub:file.png</a>', $this->render($display));
        $display->relativeDisplay(null);
        $this->assertStringContainsString('id="h_:ns:sub:file.png">file.png</a>', $this->render($display));
    }
}
