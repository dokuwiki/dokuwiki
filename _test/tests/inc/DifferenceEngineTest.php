<?php

/**
 * The diff engine and the unified diff formatter in inc/DifferenceEngine.php.
 */
class DifferenceEngineTest extends DokuWikiTest
{
    /**
     * Length of the longest common subsequence, computed the slow way.
     *
     * @param string[] $a
     * @param string[] $b
     */
    private function lcsLength(array $a, array $b): int
    {
        $row = array_fill(0, count($b) + 1, 0);
        foreach ($a as $x) {
            $prev = 0;
            foreach ($b as $j => $y) {
                $tmp = $row[$j + 1];
                $row[$j + 1] = ($x === $y) ? $prev + 1 : max($row[$j + 1], $row[$j]);
                $prev = $tmp;
            }
        }
        return $row[count($b)];
    }

    /**
     * @return array<string, array{string[], string[]}>
     */
    public static function provideLines(): array
    {
        mt_srand(42);
        $cases = [
            'equal' => [['a', 'b'], ['a', 'b']],
            'empty to text' => [[], ['a', 'b']],
            'text to empty' => [['a', 'b'], []],
            'prefix and suffix' => [['x', 'a', 'b', 'y'], ['x', 'c', 'y']],
            'moved block' => [['a', 'b', 'c', 'd', 'e'], ['d', 'e', 'a', 'b', 'c']],
            'repeated lines' => [['a', 'a', 'b', 'a', 'a'], ['a', 'b', 'a', 'b', 'a']],
        ];
        for ($n = 0; $n < 25; $n++) {
            $a = [];
            $b = [];
            for ($i = mt_rand(0, 40); $i > 0; $i--) $a[] = chr(mt_rand(97, 102));
            for ($i = mt_rand(0, 40); $i > 0; $i--) $b[] = chr(mt_rand(97, 102));
            $cases["random $n"] = [$a, $b];
        }
        return $cases;
    }

    /**
     * @param string[] $from
     * @param string[] $to
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('provideLines')]
    public function testDiffIsMinimalAndReproducesBothSides(array $from, array $to): void
    {
        $diff = new Diff($from, $to);

        $this->assertSame($from, $diff->orig());
        $this->assertSame($to, $diff->closing());
        $this->assertSame($this->lcsLength($from, $to), $diff->lcs());
        $this->assertSame($from === $to, $diff->isEmpty());
    }

    public function testReverseEmptiesTheDiff(): void
    {
        // reverse() works on $this instead of a copy and clears its edits before reading them
        $diff = new Diff(['a'], ['b']);
        $reverse = $diff->reverse();
        $this->assertSame($diff, $reverse);
        $this->assertSame([], $reverse->edits);
    }

    public function testEditsGroupChanges(): void
    {
        $diff = new Diff(['x', 'a', 'b', 'y', 'z'], ['x', 'c', 'y', 'z', 'n']);
        $this->assertSame(
            [['copy', ['x'], ['x']], ['change', ['a', 'b'], ['c']], ['copy', ['y', 'z'], ['y', 'z']], ['add', false,
                ['n']]],
            array_map(static fn($edit) => [$edit->type, $edit->orig, $edit->closing], $diff->edits)
        );
        $this->assertSame(2, $diff->edits[1]->norig());
        $this->assertSame(1, $diff->edits[1]->nclosing());
        $this->assertSame(0, $diff->edits[3]->norig());

        $reverse = $diff->edits[3]->reverse();
        $this->assertSame(['delete', ['n'], false], [$reverse->type, $reverse->orig, $reverse->closing]);
    }

    public function testDeletionsAreShiftedToTheStartOfARun(): void
    {
        $diff = new Diff(['a', 'b', 'a', 'c'], ['a', 'c']);
        $this->assertSame(
            [['delete', ['a', 'b'], false], ['copy', ['a', 'c'], ['a', 'c']]],
            array_map(static fn($edit) => [$edit->type, $edit->orig, $edit->closing], $diff->edits)
        );
    }

    public function testUnifiedFormat(): void
    {
        $from = ['1', '2', '3', '4', '5', '6', '7', '8', '9', '10', '11', '12'];
        $to = ['1', '2', 'three', '4', '5', '6', '7', '8', '9', '10', '12', '13'];
        $formatter = new UnifiedDiffFormatter(2);

        $this->assertSame(
            "@@ -1,5 +1,5 @@\n  1\n  2\n- 3\n+ three\n  4\n  5\n"
            . "@@ -9,4 +9,4 @@\n  9\n  10\n- 11\n  12\n+ 13\n",
            $formatter->format(new Diff($from, $to))
        );
        $this->assertSame("@@ -1 +1 @@\n- a\n+ b\n", (new UnifiedDiffFormatter(0))->format(new Diff(['a'], ['b'])));
        $this->assertSame('', $formatter->format(new Diff(['a'], ['a'])));
    }

    public function testUnifiedFormatJoinsCloseChanges(): void
    {
        $from = ['1', '2', '3', '4', '5'];
        $to = ['one', '2', '3', '4', 'five'];
        $this->assertSame(
            "@@ -1,5 +1,5 @@\n- 1\n+ one\n  2\n  3\n  4\n- 5\n+ five\n",
            (new UnifiedDiffFormatter(2))->format(new Diff($from, $to))
        );
    }
}
