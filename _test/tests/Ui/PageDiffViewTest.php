<?php

namespace dokuwiki\test\Ui;

use dokuwiki\test\mock\MessageCollector;
use dokuwiki\Ui\PageDiff;

/**
 * The HTML that dokuwiki\Ui\PageDiff renders: header, navigation, view selector and diff table.
 */
class PageDiffViewTest extends \DokuWikiTest
{
    use StartsWithTrait;
    use MessageCollector;
    use PageHistoryTrait;

    private const PAGE = 'diffview';
    private const R0 = 1000000000;
    private const R1 = 1000000100;
    private const R2 = 1000000200;
    private const R3 = 1000000300;

    public function setUp(): void
    {
        parent::setUp();
        global $INFO;
        $this->writePageHistory(self::PAGE, [
            self::R0 => [DOKU_CHANGE_TYPE_CREATE, "first line\nsecond line", 'created', 'jane'],
            self::R1 => [DOKU_CHANGE_TYPE_EDIT, "first line\nchanged line", 'edited', 'joe'],
            self::R2 => [DOKU_CHANGE_TYPE_MINOR_EDIT, "first line\nchanged line\nthird line", 'typo', 'jane'],
            self::R3 => [DOKU_CHANGE_TYPE_EDIT, "new first\nchanged line\nthird line", 'current', 'joe'],
        ]);
        $INFO = ['id' => self::PAGE];
    }

    /**
     * Render the diff for the given request parameters.
     *
     * @param array<string, mixed> $params
     */
    private function render(array $params, ?PageDiff $diff = null): string
    {
        global $INPUT;
        foreach (['rev', 'rev2', 'difftype'] as $key) $INPUT->remove($key);
        foreach ($params as $key => $value) $INPUT->set($key, $value);

        $diff ??= new PageDiff(self::PAGE);
        ob_start();
        $diff->show();
        return (string)ob_get_clean();
    }

    /**
     * The link PageDiff::diffViewlink() builds for a pair of revisions.
     */
    private function link(string $class, int $rev1, int $rev2, string $difftype = 'sidebyside'): string
    {
        global $lang;
        $href = wl(
            self::PAGE,
            ['do' => 'diff', 'rev2[0]' => $rev1, 'rev2[1]' => $rev2, 'difftype' => $difftype],
            true,
            '&'
        );
        return '<a class="' . $class . '" href="' . hsc($href) . '" title="' . $lang[$class] . '">'
            . '<span>' . $lang[$class] . '</span></a>';
    }

    /**
     * The title of a revision in the table header.
     */
    private function title(int $rev): string
    {
        return '<bdi><a class="wikilink1" href="/doku.php?id=' . self::PAGE . '&rev=' . $rev . '">'
            . self::PAGE . ' [' . dformat($rev) . ']</a></bdi>';
    }

    /**
     * The label of a revision in the navigation dropdowns.
     */
    private function optionLabel(int $rev, string $user, string $summary): string
    {
        return hsc(dformat($rev) . ' ' . editorinfo($user, true) . ' ' . $summary);
    }

    /**
     * All links of the navigation cells, in order, without the dropdown forms.
     *
     * @return string[][]
     */
    private function navigationLinks(string $html): array
    {
        preg_match_all('/<td colspan="2" class="diffnav">(.*?)<\/td>/s', $html, $cells);
        return array_map(static function ($cell) {
            preg_match_all('/<a class="diff[^"]*".*?<\/a>/s', $cell, $links);
            return $links[0];
        }, $cells[1]);
    }

    public function testSideBySideTableHeader(): void
    {
        global $lang;
        $html = $this->render(['rev2' => [self::R1, self::R2]]);

        $this->assertStringContainsString('<div class="table"><table class="diff diff_sidebyside">', $html);
        $this->assertStringEndsWith('</table></div>', $html);

        $this->assertStringContainsString(
            '<tr><th colspan="2">' . $this->title(self::R1) . ' <span class="sum"> – edited</span>'
            . ' <span class="user"><bdi>joe</bdi></span></th>'
            // the minor edit gets its own class
            . '<th colspan="2" class="minor">' . $this->title(self::R2) . ' <span class="sum"> – typo</span>'
            . ' <span class="user"><bdi>jane</bdi></span></th></tr>',
            $html
        );
        $this->assertStringNotContainsString($lang['yours'], $html);
    }

    public function testSideBySideNavigationInTheMiddleOfTheHistory(): void
    {
        $html = $this->render(['rev2' => [self::R1, self::R2]]);

        [$left, $right] = $this->navigationLinks($html);
        $this->assertSame([
            $this->link('diffbothprevrev', self::R0, self::R1),
            $this->link('diffprevrev', self::R0, self::R2),
        ], $left);
        $this->assertSame([
            $this->link('difflastrev', self::R1, self::R3),
            $this->link('diffbothnextrev', self::R2, self::R3),
        ], $right);
    }

    public function testSideBySideNavigationWithGapBetweenTheSides(): void
    {
        $html = $this->render(['rev2' => [self::R0, self::R3]]);

        [$left, $right] = $this->navigationLinks($html);
        $this->assertSame([$this->link('diffnextrev', self::R1, self::R3)], $left);
        $this->assertSame([$this->link('diffprevrev', self::R0, self::R2)], $right);
    }

    public function testNavigationNextRevisionThatIsNotTheCurrentOne(): void
    {
        $html = $this->render(['rev2' => [self::R0, self::R1]]);

        [$left, $right] = $this->navigationLinks($html);
        $this->assertSame([], $left);
        $this->assertSame([
            $this->link('diffnextrev', self::R0, self::R2),
            $this->link('diffbothnextrev', self::R1, self::R2),
        ], $right);
    }

    public function testRevisionDropdowns(): void
    {
        $html = $this->render(['rev2' => [self::R1, self::R2]]);

        // left side: the newer revision is kept in a hidden field, revisions from the newer one on are disabled
        $this->assertStringContainsString(
            '<input type="hidden" name="difftype" value="sidebyside" />'
            . '<input type="hidden" name="rev2[1]" value="' . self::R2 . '" />',
            $html
        );
        $this->assertStringContainsString(
            '<option value="' . self::R2 . '" title="' . self::R2 . '" disabled="disabled">'
            . $this->optionLabel(self::R2, 'jane', 'typo') . '</option>'
            . '<option selected="selected" value="' . self::R1 . '" title="' . self::R1 . '">'
            . $this->optionLabel(self::R1, 'joe', 'edited') . '</option>'
            . '<option value="' . self::R0 . '" title="' . self::R0 . '">'
            . $this->optionLabel(self::R0, 'jane', 'created') . '</option>',
            $html
        );
        // right side: the older revision is kept, revisions up to the older one are disabled
        $this->assertStringContainsString(
            '<input type="hidden" name="difftype" value="sidebyside" />'
            . '<input type="hidden" name="rev2[0]" value="' . self::R1 . '" />',
            $html
        );
        $this->assertStringContainsString(
            '<option value="' . self::R3 . '" title="' . self::R3 . '">'
            . $this->optionLabel(self::R3, 'joe', 'current') . '</option>'
            . '<option selected="selected" value="' . self::R2 . '" title="' . self::R2 . '">'
            . $this->optionLabel(self::R2, 'jane', 'typo') . '</option>'
            . '<option value="' . self::R1 . '" title="' . self::R1 . '" disabled="disabled">',
            $html
        );
        $this->assertSame(3, substr_count($html, 'name="rev2[0]"'));
        $this->assertSame(3, substr_count($html, 'name="rev2[1]"'));
        $this->assertSame(3, substr_count($html, '<button name="do[diff]" value="1" type="submit">Go</button>'));
    }

    public function testViewSelectorAndLinkToThisView(): void
    {
        global $lang;
        $html = $this->render(['rev2' => [self::R1, self::R2], 'difftype' => 'inline']);

        $this->assertStringContainsString('<div class="diffoptions group"><form action="' . wl() . '"', $html);
        $this->assertStringContainsString(
            '<input type="hidden" name="id" value="' . self::PAGE . '" />'
            . '<input type="hidden" name="rev2[0]" value="' . self::R1 . '" />'
            . '<input type="hidden" name="rev2[1]" value="' . self::R2 . '" />'
            . '<input type="hidden" name="do" value="diff" />',
            $html
        );
        $this->assertStringContainsString(
            '<option value="sidebyside" >' . $lang['diff_side'] . '</option>'
            . '<option selected="selected" value="inline" >' . $lang['diff_inline'] . '</option>',
            $html
        );
        $this->assertStringContainsString('<select name="difftype" class="quickselect"', $html);
        $this->assertStringContainsString(
            '<p>' . $this->link('difflink', self::R1, self::R2, 'inline') . '</p></div>',
            $html
        );
    }

    public function testInlineTable(): void
    {
        $html = $this->render(['rev2' => [self::R1, self::R2], 'difftype' => 'inline']);

        $this->assertStringContainsString('<table class="diff diff_inline">', $html);
        $this->assertStringContainsString(
            '<tr><td class="diff-lineheader">-</td><td class="diffnav">'
            . $this->link('diffbothprevrev', self::R0, self::R1, 'inline'),
            $html
        );
        $this->assertStringContainsString(
            '<tr><th class="diff-lineheader">-</th><th>' . $this->title(self::R1)
            . '<br /><span class="sum"> – edited</span> <span class="user"><bdi>joe</bdi></span></th></tr>',
            $html
        );
        $this->assertStringContainsString('<tr><td class="diff-lineheader">+</td><td class="diffnav">', $html);
        $this->assertStringContainsString(
            '<tr><th class="diff-lineheader">+</th><th class="minor">' . $this->title(self::R2)
            . '<br /><span class="sum"> – typo</span>',
            $html
        );
        // InlineDiffFormatter marks the added line
        $this->assertStringContainsString('third line', $html);
        $this->assertStringContainsString('class="diff-addedline"', $html);
    }

    public function testDifftypeFromCookieAndInvalidValues(): void
    {
        $_COOKIE['DOKU_PREFS'] = 'difftype#inline';
        $this->assertStringContainsString('diff_inline', $this->render(['rev2' => [self::R1, self::R2]]));

        // an unknown difftype keeps the default
        $html = $this->render(['rev2' => [self::R1, self::R2], 'difftype' => 'bogus']);
        $this->assertStringContainsString('<table class="diff diff_sidebyside">', $html);
        unset($_COOKIE['DOKU_PREFS']);
    }

    public function testDefaultDiffStoresOlderRevisionInRev(): void
    {
        global $REV;
        $REV = '';
        $this->render([]);
        $this->assertSame(self::R2, $REV);

        // with explicit revisions $REV stays untouched
        $REV = '';
        $this->render(['rev2' => [self::R0, self::R1]]);
        $this->assertSame('', $REV);
    }

    public function testIntroIsShownUnlessDisabled(): void
    {
        $this->assertStartsWith(p_locale_xhtml('diff'), $this->render(['rev2' => [self::R1, self::R2]]));

        $diff = new PageDiff(self::PAGE);
        $diff->preference('showIntro', false);
        $this->assertStringStartsWith('<div class="diffoptions group">', $this->render(['rev2' => [self::R1,
            self::R2]], $diff));
    }

    public function testCompareWithText(): void
    {
        global $lang;
        $diff = (new PageDiff(self::PAGE))->compareWith("new first\nmy own line");
        $diff->preference('showIntro', false);
        $html = $this->render([], $diff);

        // no view selector and no navigation
        $this->assertStringStartsWith(
            '<div class="table"><table class="diff diff_sidebyside"><tr><th colspan="2">',
            $html
        );
        $this->assertStringNotContainsString('diffnav', $html);
        $this->assertStringContainsString(
            '</bdi> (' . $lang['current'] . ') <span class="sum"> – current</span>',
            $html
        );
        $this->assertStringContainsString('<th colspan="2">' . $lang['yours'] . '</th></tr>', $html);
        $this->assertStringContainsString('<strong class="diff-mark">my own&#160;</strong>line', $html);
    }

    public function testCompareWithInlineHasNoOlderNavigation(): void
    {
        global $lang;
        $diff = (new PageDiff(self::PAGE))->compareWith('changed');
        $diff->preference(['showIntro' => false, 'difftype' => 'inline']);
        $html = $this->render([], $diff);

        $this->assertStringNotContainsString('<td class="diff-lineheader">-</td>', $html);
        $this->assertStringContainsString(
            '<tr><td class="diff-lineheader">+</td><td class="diffnav"></td></tr>'
            . '<tr><th class="diff-lineheader">+</th><th>' . $lang['yours'] . '</th></tr>',
            $html
        );
    }

    public function testRequestedRevisionAgainstCurrent(): void
    {
        $html = $this->render(['rev' => self::R1]);

        [$left, $right] = $this->navigationLinks($html);
        $this->assertSame([
            $this->link('diffbothprevrev', self::R0, self::R2),
            $this->link('diffprevrev', self::R0, self::R3),
            $this->link('diffnextrev', self::R2, self::R3),
        ], $left);
        $this->assertSame([$this->link('diffprevrev', self::R1, self::R2)], $right);
    }

    public function testDeletedRevisionHasNoText(): void
    {
        $this->writePageHistory(self::PAGE, [
            self::R0 => [DOKU_CHANGE_TYPE_CREATE, 'gone soon'],
            self::R1 => [DOKU_CHANGE_TYPE_DELETE, ''],
        ]);
        $html = $this->render(['rev2' => [self::R0, self::R1]]);

        $this->assertStringContainsString('gone soon', $html);
        $this->assertStringContainsString('class="diff-deletedline"', $html);
    }

    public function testMessagesForImpossibleComparisons(): void
    {
        global $lang;
        $this->collectMessages();
        $this->render(['rev2' => [self::R2, self::R2]]);
        $this->assertSame(['no way to compare when less than two revisions'], $this->messages);

        $this->resetMessages();
        $this->render([], new PageDiff('nonexisting:page'));
        $this->assertSame(
            [sprintf(
                $lang['page_nonexist_rev'],
                'nonexisting:page',
                wl('nonexisting:page', ['do' => 'edit']),
                'nonexisting:page'
            )],
            $this->messages
        );
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideSoftbreaks(): array
    {
        return [
            'short words stay' => ['a short text', 'a short text'],
            'tags are kept' => ['<span class="averyveryverylongclass">x</span>',
                '<span class="averyveryverylongclass">x</span>'],
            'breaks after special characters' => ['http://example.com/path', 'http://<wbr>example.com/<wbr>path'],
            'entities are not split' => ['aaaaaaaaaa&amp;bbbbbbbbbb', 'aaaaaaaaaa&amp;<wbr>bbbbbbbbbb'],
            'numeric entities' => ['aaaaaaaaaa&#123;bbbbbbbbbb', 'aaaaaaaaaa&#123;<wbr>bbbbbbbbbb'],
            'eleven characters' => ['aaaaa/bbbbb', 'aaaaa/bbbbb'],
            'twelve characters' => ['aaaaa/bbbbbb', 'aaaaa/<wbr>bbbbbb'],
            'all special characters' => ['abcdefghijkl?/,#;:x', 'abcdefghijkl?/,#;:<wbr>x'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('provideSoftbreaks')]
    public function testInsertSoftbreaks(string $html, string $expected): void
    {
        $this->assertSame($expected, (new PageDiff(self::PAGE))->insertSoftbreaks($html));
    }
}
