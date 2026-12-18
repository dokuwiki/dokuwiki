<?php

namespace dokuwiki\test\ChangeLog;

use dokuwiki\ChangeLog\PageChangeLog;

/**
 * Reading the changelog in chunks must give the same results for every chunk size
 *
 * Uses data/pages/mailinglist.txt and data/meta/mailinglist.changes (24 revisions).
 */
class ChunkedChangeLogTest extends \DokuWikiTest
{
    private const PAGE = 'mailinglist';

    private const CHUNK_SIZES = [0, 20, 100, 300, 8192];

    /** @var int[] all revisions, oldest first */
    private array $revs;

    public function setUp(): void
    {
        parent::setUp();
        $lines = file(metaFN(self::PAGE, '.changes'), FILE_IGNORE_NEW_LINES) ?: [];
        $this->revs = array_map(static fn($line) => (int)$line, $lines);
        touch(wikiFN(self::PAGE), $this->revs[count($this->revs) - 1]);
    }

    /**
     * The $max revisions centered on $rev, shifted inwards at both ends, newest first
     *
     * @return int[]
     */
    private function window(int $rev, int $max): array
    {
        $size = intdiv($max, 2) * 2 + 1;
        $pos = (int)array_search($rev, $this->revs, true);
        $start = max(0, min($pos - intdiv($size, 2), count($this->revs) - $size));
        return array_reverse(array_slice($this->revs, $start, $size));
    }

    /**
     * Only the window around the newer revision is checked: the one around the older revision
     * depends on the chunk size (see changelog_getrevisionsaround_test::test_request_first_last)
     */
    public function testWindowAroundNewerRevision(): void
    {
        $picks = [0, 1, 2, 5, 11, 12, 18, 21, 22, 23];
        foreach ([2, 4, 6, 10] as $max) {
            foreach ($picks as $i) {
                foreach ($picks as $j) {
                    // the window of the oldest revision is not extended towards newer ones
                    if ($j < $i || $j < intdiv($max, 2)) continue;
                    $rev1 = $this->revs[$i];
                    $rev2 = $this->revs[$j];
                    foreach (self::CHUNK_SIZES as $chunk) {
                        $this->assertSame(
                            $this->window($rev2, $max),
                            (new PageChangeLog(self::PAGE, $chunk))->getRevisionsAround($rev1, $rev2, $max)[1],
                            "revisions $i and $j, max $max, chunk size $chunk"
                        );
                    }
                }
            }
        }
    }

    public function testRevisionsPages(): void
    {
        $newestFirst = array_reverse($this->revs);
        foreach ([[-1, 5], [0, 5], [3, 4], [10, 30], [22, 5], [30, 5], [0, 0]] as [$first, $num]) {
            // -1 includes the current revision, 0 starts with the one before it
            $expected = array_slice($newestFirst, $first + 1, $num);
            foreach (self::CHUNK_SIZES as $chunk) {
                $this->assertSame(
                    $expected,
                    (new PageChangeLog(self::PAGE, $chunk))->getRevisions($first, $num),
                    "first $first, num $num, chunk size $chunk"
                );
            }
        }
    }

    public function testRelativeRevisions(): void
    {
        $last = count($this->revs) - 1;
        foreach ([0, 1, 7, 12, 22, $last] as $pos) {
            foreach ([-3, -1, 1, 2, 5] as $direction) {
                $expected = $this->revs[$pos + $direction] ?? false;
                foreach (self::CHUNK_SIZES as $chunk) {
                    $this->assertSame(
                        $expected,
                        (new PageChangeLog(self::PAGE, $chunk))->getRelativeRevision($this->revs[$pos], $direction),
                        "revision $pos, direction $direction, chunk size $chunk"
                    );
                }
            }
        }
    }

    public function testRevisionInfo(): void
    {
        foreach ([0, 1, 12, 22, count($this->revs) - 1] as $pos) {
            foreach (self::CHUNK_SIZES as $chunk) {
                $info = (new PageChangeLog(self::PAGE, $chunk))->getRevisionInfo($this->revs[$pos]);
                $this->assertIsArray($info);
                $this->assertSame($this->revs[$pos], $info['date'], "revision $pos, chunk size $chunk");
            }
        }
        $this->assertFalse((new PageChangeLog(self::PAGE, 20))->getRevisionInfo($this->revs[5] + 1));
    }
}
