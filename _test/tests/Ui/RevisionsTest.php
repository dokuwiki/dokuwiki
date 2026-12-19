<?php

namespace dokuwiki\test\Ui;

use dokuwiki\ChangeLog\MediaChangeLog;
use dokuwiki\ChangeLog\PageChangeLog;
use dokuwiki\ChangeLog\RevisionInfo;
use dokuwiki\Ui\MediaRevisions;
use dokuwiki\Ui\PageRevisions;

/**
 * The revision lists of pages (PageRevisions) and media files (MediaRevisions).
 */
class RevisionsTest extends \DokuWikiTest
{
    use PageHistoryTrait;

    private const R0 = 1000000000;
    private const R1 = 1000000100;
    private const R2 = 1000000200;

    public function setUp(): void
    {
        parent::setUp();
        global $conf, $INFO, $REV, $ID;
        $conf['recent'] = 2;
        $ID = 'rv';
        $REV = '';
        $INFO = ['id' => 'rv'];
        $this->writePageHistory('rv', [
            self::R0 => [DOKU_CHANGE_TYPE_CREATE, 'a', 'c'],
            self::R1 => [DOKU_CHANGE_TYPE_MINOR_EDIT, 'ab', 'm'],
            self::R2 => [DOKU_CHANGE_TYPE_EDIT, 'abc', 'e'],
        ]);
    }

    /**
     * @param callable(): void $show
     */
    private function render(callable $show): string
    {
        ob_start();
        $show();
        return (string)ob_get_clean();
    }

    /**
     * The details of a page revision in the list.
     */
    private function pageDetails(int $rev): string
    {
        $data = (new PageChangeLog('rv'))->getRevisionInfo($rev);
        $this->assertIsArray($data);
        $info = new RevisionInfo($data);
        $info->isCurrent($rev === self::R2);
        return implode(' ', [
            $info->showEditDate(true), $info->showIconCompareWithCurrent(), $info->showFileName(),
            $info->showEditSummary(), $info->showEditor(), $info->showSizechange(), $info->showCurrentIndicator(),
        ]);
    }

    /**
     * A pagination button as html_btn() renders it.
     */
    private function button(string $name, int $first, string $accesskey): string
    {
        return html_btn($name, 'rv', $accesskey, ['do' => 'revisions', 'first' => (string)$first]);
    }

    public function testFirstPageOfPageRevisions(): void
    {
        global $lang;
        $html = $this->render(static fn() => (new PageRevisions())->show());

        $this->assertSame(
            p_locale_xhtml('revisions')
            . '<form id="page__revisions" class="changes doku_form" action="' . wl('rv')
            . '" method="post" accept-charset="utf-8">'
            . '<input type="hidden" name="sectok" value="" /><div class="no"><ul >'
            . '<li class=""><div class="li"><input name="rev2[]" type="checkbox" value="' . self::R2 . '" /> '
            . $this->pageDetails(self::R2) . '</div></li>'
            . '<li class="minor"><div class="li"><input name="rev2[]" type="checkbox" value="' . self::R1 . '" /> '
            . $this->pageDetails(self::R1) . '</div></li>'
            . '</ul><button name="do[diff]" value="1" type="submit">' . $lang['diff2'] . '</button></div></form>'
            . '<div class="pagenav"><div class="pagenav-next">' . $this->button('older', 1, 'n') . '</div></div>',
            $html
        );
    }

    public function testLastPageWithMissingAndSelectedRevisions(): void
    {
        global $REV, $conf;
        $conf['recent'] = 1;
        unlink(wikiFN('rv', self::R0));
        $REV = self::R1;

        $html = $this->render(static fn() => (new PageRevisions('rv'))->show(0));
        $this->assertStringContainsString(
            '<ul ><li class="minor"><div class="li"><input name="rev2[]" type="checkbox" value="' . self::R1
                . '" checked="checked" /> ',
            $html
        );
        $this->assertStringEndsWith(
            '<div class="pagenav"><div class="pagenav-prev">' . $this->button('newer', -1, 'p') . '</div>'
            . '<div class="pagenav-next">' . $this->button('older', 1, 'n') . '</div></div>',
            $html
        );

        // a revision without its old file cannot be selected
        $html = $this->render(static fn() => (new PageRevisions('rv'))->show(1));
        $this->assertStringContainsString(
            '<ul ><li class=""><div class="li"><input name="" type="checkbox" value="' . self::R0
                . '" disabled="disabled" /> ',
            $html
        );
        $this->assertStringEndsWith(
            '<div class="pagenav"><div class="pagenav-prev">' . $this->button('newer', 0, 'p') . '</div></div>',
            $html
        );
    }

    public function testBeyondTheEndStartsOverAndDiffCanBeDisabled(): void
    {
        global $conf, $lang;
        $conf['disableactions'] = 'diff';
        $html = $this->render(static fn() => (new PageRevisions('rv'))->show(5));

        $this->assertStringContainsString('value="' . self::R2 . '" /> ', $html);
        $this->assertStringNotContainsString($lang['diff2'], $html);
        $this->assertStringContainsString('</ul></div></form><div class="pagenav"><div class="pagenav-next">', $html);
        $this->assertStringNotContainsString('pagenav-prev', $html);
    }

    public function testNoRevisionsForAMissingPage(): void
    {
        $html = $this->render(static fn() => (new PageRevisions('missing'))->show());
        $this->assertStringContainsString('<div class="no"><ul ></ul>', $html);
        $this->assertStringEndsWith('<div class="pagenav"></div>', $html);
    }

    /**
     * The parameters of the media revision pagination buttons.
     *
     * @return string[]
     */
    private function pageParams(int $first): array
    {
        $params = media_managerURL(['first' => $first], '&', false, true);
        $this->assertIsArray($params);
        return $params;
    }

    public function testMediaRevisionsNeedAnId(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new MediaRevisions('');
    }

    public function testMediaRevisions(): void
    {
        global $lang, $conf;
        $conf['recent'] = 1;
        $id = 'rv:pic.png';
        $log = '';
        foreach ([self::R0 => 'C', self::R1 => 'e', self::R2 => 'E'] as $date => $type) {
            if ($date !== self::R0) {
                io_makeFileDir(mediaFN($id, $date));
                copy(mediaFN('wiki:dokuwiki-128.png'), mediaFN($id, $date));
            }
            $log .= implode("\t", [$date, '127.0.0.1', $type, $id, 'jane', "sum $date", '', 10]) . "\n";
        }
        io_makeFileDir(mediaFN($id));
        copy(mediaFN('wiki:dokuwiki-128.png'), mediaFN($id));
        touch(mediaFN($id), self::R2);
        io_saveFile(mediaMetaFN($id, '.changes'), $log);
        clearstatcache();

        $details = static function (int $rev): string {
            $data = (new MediaChangeLog('rv:pic.png'))->getRevisionInfo($rev);
            $info = new RevisionInfo(is_array($data) ? $data : null);
            $info->isCurrent($rev === self::R2);
            return implode(' ', [
                $info->showEditDate(), $info->showIconCompareWithCurrent(), $info->showFileName(), '<div>',
                $info->showEditSummary(), $info->showEditor(), $info->showSizechange(), $info->showCurrentIndicator(),
                    '</div>',
            ]);
        };
        $form = '<form id="page__revisions" action="' . hsc($this->mmUrl(['image' => $id]))
            . '" class="changes doku_form" method="post" accept-charset="utf-8">'
            . '<input type="hidden" name="sectok" value="" /><input type="hidden" name="mediado" value="diff" />'
            . '<div class="no"><ul >';

        $html = $this->render(static fn() => (new MediaRevisions($id))->show());
        $this->assertSame(
            $form . '<li class=""><div class="li"><input name="rev2[]" type="checkbox" value="' . self::R2 . '" /> '
            . $details(self::R2) . '</div></li></ul>'
            . '<button name="do[diff]" value="1" type="submit">' . $lang['diff2'] . '</button></div></form>'
            . '<div class="pagenav"><div class="pagenav-next">'
            . html_btn('older', $id, 'n', $this->pageParams(0)) . '</div></div>',
            $html
        );

        $html = $this->render(static fn() => (new MediaRevisions($id))->show(0));
        $this->assertStringContainsString(
            '<li class="minor"><div class="li"><input name="rev2[]" type="checkbox" value="' . self::R1 . '" /> '
                . $details(self::R1),
            $html
        );

        $html = $this->render(static fn() => (new MediaRevisions($id))->show(1));
        $this->assertStringContainsString(
            '<li class=""><div class="li"><input name="" type="checkbox" value="' . self::R0
                . '" disabled="disabled" /> ' . $details(self::R0),
            $html
        );
        $this->assertStringEndsWith(
            '<div class="pagenav"><div class="pagenav-prev">'
            . html_btn('newer', $id, 'p', $this->pageParams(0)) . '</div></div>',
            $html
        );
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
