<?php

namespace dokuwiki\test\ChangeLog;

use dokuwiki\ChangeLog\RevisionInfo;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;

/**
 * HTML snippets of a revision shown in recent changes, revision lists and diffs
 */
class RevisionInfoTest extends \DokuWikiTest
{
    private const BLANK = '<img src="/lib/images/blank.gif" width="15" height="11" alt="" />';
    private const DIFF_ICON = '<img src="/lib/images/diff.png" width="15" height="11"' .
        ' title="Show differences to current revisions"' .
        ' alt="Show differences to current revisions" />';

    private int $rev;

    public function setUp(): void
    {
        parent::setUp();
        global $conf;
        $conf['useheading'] = 0;
        saveWikiText('revinfo:page', 'first', 'create');
        $this->rev = (int)filemtime(wikiFN('revinfo:page'));
    }

    /**
     * @param array<string, mixed> $info
     */
    private function page(array $info = []): RevisionInfo
    {
        return new RevisionInfo($info + [
            'mode' => RevisionInfo::MODE_PAGE,
            'id' => 'revinfo:page',
            'date' => $this->rev,
            'type' => DOKU_CHANGE_TYPE_EDIT,
        ]);
    }

    public function testEmptyInfo(): void
    {
        $info = new RevisionInfo(['date' => 1]);

        $this->assertSame(RevisionInfo::MODE_PAGE, $info->val('mode'));
        $this->assertFalse($info->val('date'));
        $this->assertSame('&mdash;', $info->showRevisionTitle());
    }

    public function testValuesCanBeAddedButNotChanged(): void
    {
        $info = $this->page();
        $info->append(['id' => 'other', 'sizechange' => 5]);

        $this->assertSame('revinfo:page', $info->val('id'));
        $this->assertSame(5, $info->val('sizechange'));
        $this->assertNull($info->val('unknown'));
        $this->assertFalse($info->isCurrent());
        $this->assertTrue($this->page()->isCurrent(true));
    }

    public function testFileIcon(): void
    {
        $this->assertSame(
            '<img class="icon" src="/lib/images/fileicons/file.png" alt="revinfo:page" />',
            $this->page()->showFileIcon()
        );
        $media = new RevisionInfo(['mode' => RevisionInfo::MODE_MEDIA, 'id' => 'wiki:dokuwiki-128.png']);
        $this->assertSame(media_printicon('wiki:dokuwiki-128.png'), $media->showFileIcon());
    }

    public function testEditDate(): void
    {
        $date = dformat($this->rev);
        $this->assertSame('<span class="date">' . $date . '</span>', $this->page()->showEditDate());
        $this->assertSame('<span class="date">' . $date . '</span>', $this->page()->showEditDate(true));

        $unknown = $this->page(['timestamp' => false]);
        $this->assertSame('<span class="date">' . $date . '</span>', $unknown->showEditDate());
        $this->assertSame(
            '<span class="date">' . preg_replace('/[0-9a-zA-Z]/', '_', $date) . '</span>',
            $unknown->showEditDate(true)
        );
    }

    public function testEditSummary(): void
    {
        $this->assertSame(
            '<span class="sum"> – a &lt;b&gt;</span>',
            $this->page(['sum' => 'a <b>'])->showEditSummary()
        );
    }

    public function testEditor(): void
    {
        $this->assertSame(
            '<span class="user"><bdo dir="ltr">10.0.0.1</bdo></span>',
            $this->page(['ip' => '10.0.0.1'])->showEditor()
        );
        $this->assertSame(
            '<span class="user"><bdi>' . editorinfo('jane') . '</bdi></span>',
            $this->page(['ip' => '10.0.0.1', 'user' => 'jane'])->showEditor()
        );
    }

    public function testFileNameOfPage(): void
    {
        $this->assertSame(
            '<a href="/doku.php?id=revinfo:page&rev=' . $this->rev . '" class="wikilink1">revinfo:page</a>',
            $this->page()->showFileName()
        );
        $this->assertSame(
            '<a href="/doku.php?id=revinfo:page" class="wikilink1">revinfo:page</a>',
            $this->page(['current' => true])->showFileName()
        );
        $this->assertSame(
            '<a href="/doku.php?id=revinfo:page" class="wikilink2">revinfo:page</a>',
            $this->page(['current' => true, 'type' => DOKU_CHANGE_TYPE_DELETE])->showFileName()
        );
        // a revision missing in the attic is not linked, a missing current page is
        $this->assertSame('revinfo:page', $this->page(['date' => 1000])->showFileName());
        $this->assertSame(
            '<a href="/doku.php?id=revinfo:missing" class="wikilink2">revinfo:missing</a>',
            $this->page(['id' => 'revinfo:missing', 'current' => true])->showFileName()
        );
    }

    // a page without a heading passes null to hsc()
    #[IgnoreDeprecations('^htmlspecialchars\\(\\): Passing null to parameter #1')]
    public function testFileNameUsesHeading(): void
    {
        global $conf;
        $conf['useheading'] = 1;
        saveWikiText('revinfo:titled', "====== The <Title> ======\n", 'create');
        p_get_metadata('revinfo:titled', '', METADATA_RENDER_UNLIMITED);
        $info = $this->page(['id' => 'revinfo:titled', 'current' => true]);

        $this->assertSame(
            '<a href="/doku.php?id=revinfo:titled" class="wikilink1">The &lt;Title&gt;</a>',
            $info->showFileName()
        );
        $this->assertSame('revinfo:page', $this->page(['date' => 1000])->showFileName());
    }

    public function testFileNameOfMedia(): void
    {
        $media = new RevisionInfo([
            'mode' => RevisionInfo::MODE_MEDIA,
            'id' => 'wiki:dokuwiki-128.png',
            'date' => 1000,
            'current' => true,
        ]);

        $this->assertSame(
            '<a href="/doku.php?tab_details=view&ns=wiki&image=wiki%3Adokuwiki-128.png&do=media"' .
            ' class="wikilink1">wiki:dokuwiki-128.png</a>',
            $media->showFileName()
        );
        $old = new RevisionInfo(['mode' => RevisionInfo::MODE_MEDIA, 'id' => 'wiki:dokuwiki-128.png', 'date' => 1000]);
        $this->assertSame('wiki:dokuwiki-128.png', $old->showFileName());
    }

    public function testRevisionTitle(): void
    {
        $date = dformat($this->rev);
        $this->assertSame(
            '<bdi><a class="wikilink1" href="/doku.php?id=revinfo:page&rev=' . $this->rev . '">revinfo:page [' .
            $date . ']</a></bdi>',
            $this->page()->showRevisionTitle()
        );
        $this->assertSame(
            '<bdi><a class="wikilink2" href="/doku.php?id=revinfo:page">revinfo:page [Unknown date]</a></bdi>',
            $this->page(['current' => true, 'timestamp' => false, 'type' => DOKU_CHANGE_TYPE_DELETE])
                ->showRevisionTitle()
        );
        $this->assertSame(
            '<bdi><a class="wikilink2" href="/doku.php?id=revinfo:missing">revinfo:missing [' . $date . ']</a></bdi>',
            $this->page(['id' => 'revinfo:missing', 'current' => true])->showRevisionTitle()
        );
        $this->assertSame(
            'revinfo:page [' . dformat(1000) . ']',
            $this->page(['date' => 1000])->showRevisionTitle()
        );

        $media = new RevisionInfo([
            'mode' => RevisionInfo::MODE_MEDIA,
            'id' => 'wiki:dokuwiki-128.png',
            'date' => 1000,
            'current' => true,
        ]);
        $this->assertSame(
            '<bdi><a class="wikilink1" href="/lib/exe/detail.php?media=wiki:dokuwiki-128.png">wiki:dokuwiki-128.png [' .
            dformat(1000) . ']</a></bdi>',
            $media->showRevisionTitle()
        );
    }

    public function testIconCompareWithPrevious(): void
    {
        $this->assertSame(
            '<a href="/doku.php?id=revinfo:page&do=diff" class="diff_link">' . self::DIFF_ICON . '</a>',
            $this->page()->showIconCompareWithPrevious()
        );
        $this->assertSame(self::BLANK, $this->page(['type' => DOKU_CHANGE_TYPE_CREATE])->showIconCompareWithPrevious());
        // media without an older revision in the attic
        $media = new RevisionInfo(['mode' => RevisionInfo::MODE_MEDIA, 'id' => 'wiki:dokuwiki-128.png', 'date' => 1]);
        $this->assertSame(self::BLANK, $media->showIconCompareWithPrevious());
    }

    public function testIconCompareWithCurrent(): void
    {
        $this->assertSame(
            '<a href="/doku.php?id=revinfo:page&rev=' . $this->rev . '&do=diff" class="diff_link">' .
            self::DIFF_ICON . '</a>',
            $this->page()->showIconCompareWithCurrent()
        );
        $this->assertSame(self::BLANK, $this->page(['current' => true])->showIconCompareWithCurrent());
        $media = new RevisionInfo(['mode' => RevisionInfo::MODE_MEDIA, 'id' => 'wiki:dokuwiki-128.png', 'date' => 1]);
        $this->assertSame(self::BLANK, $media->showIconCompareWithCurrent());
    }

    public function testDiffIconsNeedDiffAction(): void
    {
        global $conf;
        $conf['disableactions'] = 'diff';

        $this->assertSame(self::BLANK, $this->page()->showIconCompareWithPrevious());
        $this->assertSame(self::BLANK, $this->page()->showIconCompareWithCurrent());
    }

    public function testIconRevisions(): void
    {
        global $conf;
        $icon = '<img src="/lib/images/history.png" width="12" height="14"' .
            ' title="Old revisions" alt="Old revisions" />';

        $this->assertSame(
            '<a href="/doku.php?id=revinfo:page&do=revisions" class="revisions_link">' . $icon . '</a>',
            $this->page()->showIconRevisions()
        );
        $media = new RevisionInfo(['mode' => RevisionInfo::MODE_MEDIA, 'id' => 'wiki:dokuwiki-128.png', 'date' => 1]);
        $this->assertSame(
            '<a href="/doku.php?tab_details=history&ns=wiki&image=wiki%3Adokuwiki-128.png&do=media"' .
            ' class="revisions_link">' . $icon . '</a>',
            $media->showIconRevisions()
        );

        $conf['disableactions'] = 'revisions';
        $this->assertSame('', $this->page()->showIconRevisions());
    }

    public function testSizeChange(): void
    {
        $this->assertSame(
            '<span class="sizechange positive">+' . filesize_h(2048) . '</span>',
            $this->page(['sizechange' => 2048])->showSizeChange()
        );
        $this->assertSame(
            '<span class="sizechange negative">-' . filesize_h(5) . '</span>',
            $this->page(['sizechange' => -5])->showSizeChange()
        );
        $this->assertSame(
            '<span class="sizechange">±' . filesize_h(0) . '</span>',
            $this->page(['sizechange' => 0])->showSizeChange()
        );
    }

    public function testCurrentIndicator(): void
    {
        $this->assertSame('(current)', $this->page(['current' => true])->showCurrentIndicator());
        $this->assertSame('', $this->page()->showCurrentIndicator());
    }
}
