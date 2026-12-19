<?php

namespace dokuwiki\test\Ui;

use dokuwiki\ChangeLog\PageChangeLog;
use dokuwiki\ChangeLog\RevisionInfo;
use dokuwiki\Ui\Recent;

/**
 * The recent changes list, dokuwiki\Ui\Recent.
 */
class RecentTest extends \DokuWikiTest
{
    use PageHistoryTrait;

    public function setUp(): void
    {
        parent::setUp();
        global $ID, $conf;
        $ID = 'start';
        $conf['recent'] = 2;

        $this->writePageHistory('rc:one', [1000000000 => [DOKU_CHANGE_TYPE_CREATE, 'one', 'first']]);
        $this->writePageHistory('rc:two', [1000000100 => [DOKU_CHANGE_TYPE_MINOR_EDIT, 'two', 'second']]);
        $this->writePageHistory('three', [1000000200 => [DOKU_CHANGE_TYPE_EDIT, 'three', 'third']]);
        $log = '';
        foreach (['rc:one', 'rc:two', 'three'] as $id) {
            $log .= io_readFile(metaFN($id, '.changes'));
        }
        io_saveFile($conf['changelog'], $log);
        io_saveFile($conf['media_changelog'], '');
    }

    private function render(Recent $recent): string
    {
        ob_start();
        $recent->show();
        return (string)ob_get_clean();
    }

    /**
     * The list item that Recent builds for a page change.
     */
    private function item(string $id, int $date, string $class = ''): string
    {
        $data = (new PageChangeLog($id))->getRevisionInfo($date);
        $this->assertIsArray($data);
        $info = new RevisionInfo($data);
        $info->isCurrent(true);
        return '<li class="' . $class . '"><div class="li">' . implode(' ', [
            $info->showFileIcon(), $info->showEditDate(), $info->showIconCompareWithPrevious(),
                $info->showIconRevisions(),
            $info->showFileName(), $info->showEditSummary(), $info->showEditor(), $info->showSizechange(),
        ]) . '</div></li>';
    }

    public function testFirstPageWithMediaSelector(): void
    {
        global $lang;
        $html = $this->render(new Recent());

        $this->assertStringStartsWith(
            p_locale_xhtml('recent')
            . '<form id="dw__recent" method="GET" action="' . wl('start')
            . '" class="changes doku_form" accept-charset="utf-8">'
            . '<input type="hidden" name="sectok" value="" /><input type="hidden" name="do" value="recent" />'
            . '<input type="hidden" name="id" value="start" /><div class="no"><div class="changeType">'
            . '<label class="quickselect">' . NL . '<span>' . $lang['changes_type'] . '</span>' . NL
            . '<select name="show_changes" class="quickselect"><option value="pages" >' . $lang['pages_changes']
            . '</option>'
            . '<option value="mediafiles" >' . $lang['media_changes'] . '</option>'
            . '<option selected="selected" value="both" >' . $lang['both_changes'] . '</option></select>' . NL
            . '</label><button name="do[recent]" value="1" type="submit">' . $lang['btn_apply'] . '</button></div>',
            $html
        );
        $this->assertStringEndsWith(
            '<ul >'
            . $this->item('three', 1000000200)
            . $this->item('rc:two', 1000000100, 'minor')
            . '</ul></div><div class="pagenav"><div class="pagenav-next">'
            . '<button type="submit" name="first[2]" accesskey="p" title="' . $lang['btn_older']
            . ' [P]" class="button show">'
            . $lang['btn_older'] . '</button></div></div></form>',
            $html
        );
    }

    public function testSecondPageWithoutMediaRevisions(): void
    {
        global $conf, $lang;
        $conf['mediarevisions'] = 0;
        $html = $this->render(new Recent(2, 'pages'));

        $this->assertStringContainsString(
            '<input type="hidden" name="id" value="start" /><div class="no"><ul >',
            $html
        );
        $this->assertStringEndsWith(
            '<ul >' . $this->item('rc:one', 1000000000) . '</ul></div><div class="pagenav"><div class="pagenav-prev">'
            . '<button type="submit" name="first[0]" accesskey="n" title="' . $lang['btn_newer']
            . ' [N]" class="button show">'
            . $lang['btn_newer'] . '</button></div></div></form>',
            $html
        );
    }

    public function testBeyondTheEndStartsOver(): void
    {
        $html = $this->render(new Recent(10));
        $this->assertStringContainsString('<ul >' . $this->item('three', 1000000200), $html);
        $this->assertStringContainsString('name="first[2]"', $html);
        $this->assertStringNotContainsString('pagenav-prev', $html);
    }

    public function testPreviousPageNeverStartsBelowZero(): void
    {
        global $conf;
        $conf['recent'] = 5;
        $html = $this->render(new Recent(1));
        $this->assertStringContainsString(
            '<div class="pagenav"><div class="pagenav-prev"><button type="submit" name="first[0]"',
            $html
        );
        $this->assertStringContainsString('</button></div></div></form>', $html);
        $this->assertStringNotContainsString('pagenav-next', $html);
    }

    public function testInsideANamespace(): void
    {
        global $ID, $lang;
        $ID = 'rc:start';
        $html = $this->render(new Recent());

        $this->assertStringContainsString(
            '<div class="level1"><p>' . sprintf($lang['recent_global'], 'rc', wl('', 'do=recent')) . '</p></div>'
            . '<form id="dw__recent"',
            $html
        );
        $this->assertStringContainsString('rc:two', $html);
        $this->assertStringContainsString('rc:one', $html);
        $this->assertStringNotContainsString('>three<', $html);
    }

    public function testMediaChanges(): void
    {
        global $conf;
        $id = 'rc:pic.png';
        io_makeFileDir(mediaFN($id));
        copy(mediaFN('wiki:dokuwiki-128.png'), mediaFN($id));
        touch(mediaFN($id), 1000000300);
        $line = implode("\t", [1000000300, '127.0.0.1', 'C', $id, 'jane', 'upload', '', 100]) . "\n";
        io_saveFile(mediaMetaFN($id, '.changes'), $line);
        io_saveFile($conf['media_changelog'], $line);
        clearstatcache();

        $this->assertStringContainsString('rc:pic.png', $this->render(new Recent(0, 'mediafiles')));
        $this->assertStringContainsString(
            '<option selected="selected" value="mediafiles" >',
            $this->render(new Recent(0, 'mediafiles'))
        );
        $both = $this->render(new Recent(0, 'both'));
        $this->assertStringContainsString('rc:pic.png', $both);
        $this->assertStringContainsString('>three<', $both);
        $this->assertStringNotContainsString('rc:pic.png', $this->render(new Recent(0, 'pages')));

        // without media revisions only pages are listed
        $conf['mediarevisions'] = 0;
        $this->assertStringNotContainsString('rc:pic.png', $this->render(new Recent(0, 'mediafiles')));
        $this->assertStringNotContainsString('rc:pic.png', $this->render(new Recent(0, 'both')));
    }

    public function testExternallyDeletedPageIsShownAsDeleted(): void
    {
        unlink(wikiFN('three'));
        clearstatcache();
        $html = $this->render(new Recent());

        $this->assertStringContainsString(
            '<a href="/doku.php?id=three" class="wikilink2">three</a>'
            . ' <span class="sum"> – removed - external edit (Unknown date)</span>',
            $html
        );
    }
}
