<?php

namespace dokuwiki\test\Ui;

use dokuwiki\Ui\MediaDiff;

/**
 * The media manager's comparison of two media revisions, dokuwiki\Ui\MediaDiff.
 */
class MediaDiffTest extends \DokuWikiTest
{
    use JpegMetaTrait;

    private const R1 = 1000000000;
    private const R2 = 1000000100;

    /**
     * Write a media file with two revisions from fixture files; the second one is current.
     *
     * @param callable|null $prepare called with the path of each revision file and its index
     */
    private function writeMediaHistory(string $id, string $old, string $new, ?callable $prepare = null): void
    {
        $log = '';
        foreach ([self::R1 => $old, self::R2 => $new] as $date => $fixture) {
            $file = mediaFN($id, $date);
            io_makeFileDir($file);
            copy(mediaFN($fixture), $file);
            if ($prepare) $prepare($file, $date);
            touch($file, $date);
            $log .= implode("\t", [$date, '127.0.0.1', $date === self::R1 ? 'C' : 'E', $id, 'jane', "sum $date", '',
                '']) . "\n";
        }
        io_makeFileDir(mediaFN($id));
        copy(mediaFN($id, self::R2), mediaFN($id));
        touch(mediaFN($id), self::R2);
        io_saveFile(mediaMetaFN($id, '.changes'), $log);
        clearstatcache();
    }

    /**
     * @param array<string, mixed> $params
     */
    private function render(MediaDiff $diff, array $params = []): string
    {
        global $INPUT;
        foreach (['rev', 'rev2', 'difftype'] as $key) $INPUT->remove($key);
        foreach ($params as $key => $value) $INPUT->set($key, $value);
        ob_start();
        $diff->show();
        return (string)ob_get_clean();
    }

    public function testConstructorNeedsAnId(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        // @phpstan-ignore argument.type (null is what the check is for)
        new MediaDiff(null);
    }

    public function testNothingWithoutMediaRevisionsOrPermission(): void
    {
        global $conf, $AUTH_ACL;
        $this->writeMediaHistory('diff:pic.png', 'wiki:dokuwiki-128.png', 'wiki:kind_zu_katze.png');

        $conf['mediarevisions'] = 0;
        $this->assertSame('', $this->render(new MediaDiff('diff:pic.png')));

        $conf['mediarevisions'] = 1;
        $conf['useacl'] = 1;
        $AUTH_ACL = ["*\t@ALL\t0"];
        $html = $this->render(new MediaDiff('diff:pic.png'));
        $this->assertSame('', $html);

        $AUTH_ACL = ["*\t@ALL\t1"];
        $this->assertNotSame('', $this->render(new MediaDiff('diff:pic.png')));
    }

    public function testImagesSideBySide(): void
    {
        $id = 'diff:pic.png';
        $this->writeMediaHistory($id, 'wiki:dokuwiki-128.png', 'wiki:kind_zu_katze.png');
        $html = $this->render(new MediaDiff($id), ['rev2' => [self::R1, self::R2]]);

        $this->assertStringStartsWith(
            '<div class="diffoptions group"><form id="mediamanager__form_diffview" action="'
            . hsc($this->mmUrl([])) . '" method="get" class="diffView doku_form" accept-charset="utf-8">'
            . '<input type="hidden" name="sectok" value="" />'
            . '<input type="hidden" name="mediado" value="diff" />'
            . '<input type="hidden" name="rev2[0]" value="' . self::R1 . '" />'
            . '<input type="hidden" name="rev2[1]" value="' . self::R2 . '" />'
            . '<div class="no"></div></form></div><div id="mediamanager__diff" ><div class="table"><table><tr><th>',
            $html
        );
        $this->assertStringEndsWith('</table></div></div>', $html);
        $this->assertStringContainsString(
            '<tr class="image"><td><div class="image"><a href="' . hsc(ml($id, ['rev' => self::R1], true, '&')) . '"',
            $html
        );
        $this->assertStringContainsString(
            '</td><td><div class="image"><a href="' . hsc(ml($id, ['t' => self::R2], true, '&')) . '"',
            $html
        );
        $this->assertStringContainsString('</td></tr><tr class="actions"><td><ul class="actions">', $html);
        $this->assertStringContainsString(
            '<tr><td><dl class="img_tags"><dt>Date:</dt><dd><strong>' . dformat(self::R1) . '</strong></dd>'
            . '<dt>Filename:</dt><dd><strong>pic.' . self::R1 . '.png</strong></dd>'
            . '<dt>Format:</dt><dd>PNG</dd>',
            $html
        );
        $this->assertStringContainsString(
            '</dl></td><td><dl class="img_tags"><dt>Date:</dt><dd><strong>' . dformat(self::R2) . '</strong></dd>'
            . '<dt>Filename:</dt><dd><strong>pic.png</strong></dd>',
            $html
        );
        $this->assertStringContainsString(' <span class="sum"> – sum ' . self::R1 . '</span>', $html);
        $this->assertStringContainsString(' <span class="sum"> – sum ' . self::R2 . '</span>', $html);
    }

    public function testOpacityViewUsesTheLargerSizeForBothImages(): void
    {
        $id = 'diff:pic.png';
        $this->writeMediaHistory($id, 'wiki:kind_zu_katze.png', 'wiki:dokuwiki-128.png');
        $html = $this->render(new MediaDiff($id), ['rev2' => [self::R1, self::R2], 'difftype' => 'opacity']);

        $this->assertStringContainsString(
            '<div id="mediamanager__diff" ><div class="slider" style="max-width: 108px;" ></div>'
            . '<div class="imageDiff opacity">'
            . '<div class="image1" style="max-width: 128px;"><img src="'
            . ml($id, ['rev' => self::R1, 'h' => 128, 'w' => 128, 'fit' => 1]) . '" alt="" /></div>'
            . '<div class="image2" style="max-width: 128px;"><img src="'
            . ml($id, ['rev' => '', 'h' => 128, 'w' => 128, 'fit' => 1]) . '" alt="" /></div>'
            . '</div></div>',
            $html
        );
    }

    public function testPortionsViewKeepsTheOlderSizeWhenItIsLarger(): void
    {
        $id = 'diff:pic.png';
        $this->writeMediaHistory($id, 'wiki:dokuwiki-128.png', 'wiki:kind_zu_katze.png');
        $html = $this->render(new MediaDiff($id), ['rev2' => [self::R1, self::R2], 'difftype' => 'portions']);

        $this->assertStringContainsString(
            '<div class="slider" style="max-width: 108px;" ></div><div class="imageDiff portions">'
            . '<div class="image1" style="max-width: 128px;">',
            $html
        );
    }

    public function testAjaxViewHasNoSelector(): void
    {
        $id = 'diff:pic.png';
        $this->writeMediaHistory($id, 'wiki:dokuwiki-128.png', 'wiki:kind_zu_katze.png');
        $diff = new MediaDiff($id);
        $diff->preference('fromAjax', true);
        $html = $this->render($diff, ['rev2' => [self::R1, self::R2], 'difftype' => 'opacity']);

        $this->assertStringStartsWith('<div class="slider"', $html);
        $this->assertStringEndsWith('</div></div>', $html);
        $this->assertStringNotContainsString('mediamanager__diff', $html);
    }

    public function testIntro(): void
    {
        $id = 'diff:pic.png';
        $this->writeMediaHistory($id, 'wiki:dokuwiki-128.png', 'wiki:kind_zu_katze.png');
        $diff = new MediaDiff($id);
        $diff->preference('showIntro', true);
        $this->assertStringStartsWith(p_locale_xhtml('diff') . '<div class="diffoptions group">', $this->render($diff));
    }

    public function testNonImagesAlwaysUseTheTable(): void
    {
        $id = 'diff:video.ogv';
        $this->writeMediaHistory($id, 'wiki:kind_zu_katze.ogv', 'wiki:kind_zu_katze.ogv');
        $html = $this->render(new MediaDiff($id), ['rev2' => [self::R1, self::R2], 'difftype' => 'opacity']);

        $this->assertStringStartsWith('<div class="table"><table><tr><th>', $html);
        $this->assertStringContainsString('<tr class="image"><td></td><td></td></tr>', $html);
        $this->assertStringEndsWith('</table></div>', $html);
    }

    public function testChangedMetaDataIsHighlighted(): void
    {
        global $lang;
        $id = 'diff:photo.jpg';
        $writeMeta = function (string $file, int $date): void {
            $this->writeJpegMeta($file, [
                'Iptc.Headline' => $date === self::R1 ? 'Old title' : 'New <title>',
                'Iptc.Caption' => 'Same caption',
            ]);
        };
        $this->writeMediaHistory($id, 'wiki:exif-orient-6.jpg', 'wiki:exif-orient-6.jpg', $writeMeta);
        $html = $this->render(new MediaDiff($id), ['rev2' => [self::R1, self::R2]]);

        $this->assertStringContainsString(
            '<dt>' . $lang['img_title'] . '</dt><dd><strong>Old title</strong></dd>',
            $html
        );
        $this->assertStringContainsString(
            '<dt>' . $lang['img_title'] . '</dt><dd><strong>New &lt;title&gt;</strong></dd>',
            $html
        );
        $this->assertSame(2, substr_count($html, '<dt>' . $lang['img_caption'] . '</dt><dd>Same caption</dd>'));
        // empty fields on both sides are left out, so each side has title, caption and dates
        $this->assertSame(2, substr_count($html, '<dl class="img_tags">'));
        $this->assertStringNotContainsString('<dd>-</dd>', $html);
    }

    /**
     * @param array<string, string> $params
     */
    private function mmUrl(array $params): string
    {
        $url = media_managerURL($params, '&');
        $this->assertIsString($url);
        return $url;
    }
}
