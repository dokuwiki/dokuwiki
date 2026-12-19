<?php

namespace dokuwiki\test\Utf8;

use dokuwiki\Utf8\Clean;
use dokuwiki\Utf8\Conversion;
use dokuwiki\Utf8\PhpString;
use dokuwiki\Utf8\Sort;
use dokuwiki\Utf8\Unicode;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Edge cases of the UTF-8 helpers: byte sequences of every length, invalid input and boundaries.
 */
class UnicodeTest extends \DokuWikiTest
{
    /**
     * @return array<string, array{string, int[]}>
     */
    public static function provideSequences(): array
    {
        return [
            'ascii' => ["A\x7F", [0x41, 0x7F]],
            'two bytes' => ["\xC2\x80\xDF\xBF", [0x80, 0x7FF]],
            'three bytes' => ["\xE0\xA0\x80\xEF\xBF\xBD", [0x800, 0xFFFD]],
            'four bytes' => ["\xF0\x90\x80\x80\xF4\x8F\xBF\xBF", [0x10000, 0x10FFFF]],
        ];
    }

    /**
     * @param int[] $codepoints
     */
    #[DataProvider('provideSequences')]
    public function testRoundTrip(string $utf8, array $codepoints): void
    {
        $this->assertSame($codepoints, Unicode::fromUtf8($utf8, true));
        $this->assertSame($utf8, Unicode::toUtf8($codepoints, true));
        $this->assertTrue(Clean::isUtf8($utf8));
    }

    public function testByteOrderMarkIsDropped(): void
    {
        $this->assertSame([0x41], Unicode::fromUtf8("\xEF\xBB\xBFA"));
        $this->assertSame('A', Unicode::toUtf8([0xFEFF, 0x41]));
    }

    public function testFiveAndSixByteSequencesAreOutOfRange(): void
    {
        // decoded without strict mode, refused with it
        $this->assertSame([0x200000], Unicode::fromUtf8("\xF8\x88\x80\x80\x80"));
        $this->assertSame([0x4000000], Unicode::fromUtf8("\xFC\x84\x80\x80\x80\x80"));
        $this->assertTrue(Clean::isUtf8("\xF8\x88\x80\x80\x80"));
        $this->assertTrue(Clean::isUtf8("\xFC\x84\x80\x80\x80\x80"));

        $this->assertFalse($this->strict(static fn() => Unicode::fromUtf8("\xF8\x88\x80\x80\x80", true)));
    }

    /**
     * @return array<string, array{string}>
     */
    public static function provideInvalid(): array
    {
        return [
            'illegal first byte' => ["\xFE"],
            'stray continuation' => ["\x80"],
            'overlong two bytes' => ["\xC0\xAF"],
            'overlong three bytes' => ["\xE0\x80\xAF"],
            'overlong four bytes' => ["\xF0\x80\x80\xAF"],
            'surrogate' => ["\xED\xA0\x80"],
            'above U+10FFFF' => ["\xF4\x90\x80\x80"],
        ];
    }

    #[DataProvider('provideInvalid')]
    public function testStrictDecodingRefusesInvalidSequences(string $utf8): void
    {
        $this->assertFalse($this->strict(static fn() => Unicode::fromUtf8($utf8, true)));
    }

    public function testLenientDecodingSkipsIllegalBytes(): void
    {
        $this->assertSame([0x41, 0x42], Unicode::fromUtf8("A\xFEB"));
        $this->assertSame([0x41, 0x42], Unicode::fromUtf8("A\x80B"));
    }

    public function testEncodingInvalidCodepoints(): void
    {
        $this->assertSame('', Unicode::toUtf8('not an array')); // @phpstan-ignore argument.type
        $this->assertSame('AB', Unicode::toUtf8([0x41, 0xD800, 0x110000, 0x42]));
        // a refused conversion leaves its output buffer open
        $level = ob_get_level();
        $this->assertFalse($this->strict(static fn() => Unicode::toUtf8([0x41, 0xDFFF], true)));
        $this->assertSame($level + 1, ob_get_level());
        $this->assertSame('A', ob_get_clean());
        $this->assertFalse($this->strict(static fn() => Unicode::toUtf8([0x110000], true)));
        ob_end_clean();
    }

    /**
     * Run a strict conversion and return its result, ignoring the warning it triggers.
     */
    private function strict(callable $conversion): mixed
    {
        $warnings = [];
        set_error_handler(static function ($errno, $errstr) use (&$warnings) {
            $warnings[] = $errstr;
            return true;
        }, E_USER_WARNING);
        try {
            $result = $conversion();
        } finally {
            restore_error_handler();
        }
        $this->assertCount(1, $warnings);
        return $result;
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function provideIsUtf8(): array
    {
        return [
            'ascii' => ['abc', true],
            'truncated two bytes' => ["\xC2", false],
            'truncated three bytes' => ["\xE2\x82", false],
            'truncated four bytes' => ["\xF0\x90\x80", false],
            'truncated five bytes' => ["\xF8\x88\x80\x80", false],
            'truncated six bytes' => ["\xFC\x84\x80\x80\x80", false],
            'bad continuation' => ["\xE2\x28\xA1", false],
            'illegal first byte' => ["\xFE\x80", false],
        ];
    }

    #[DataProvider('provideIsUtf8')]
    public function testIsUtf8(string $string, bool $expected): void
    {
        $this->assertSame($expected, Clean::isUtf8($string));
    }

    public function testStripKeepsOnlySevenBitBytes(): void
    {
        $this->assertSame("a\x7Fb", Clean::strip("a\x7F\x80ü€b"));
    }

    public function testReplaceBadBytesKeepsAllValidSequenceTypes(): void
    {
        $valid = "\x01\xC2\x80\xE0\xA0\x80\xE1\x80\x80\xED\x9F\xBF\xF0\x90\x80\x80\xF1\x80\x80\x80\xF4\x8F\xBF\xBF";
        $this->assertSame($valid . '?', Clean::replaceBadBytes($valid . "\xFF", '?'));
    }

    public function testCorrectIdx(): void
    {
        $str = "a€b"; // € takes bytes 1 to 3
        $this->assertSame(0, Clean::correctIdx($str, -1));
        $this->assertSame(0, Clean::correctIdx($str, 0, true));
        $this->assertSame(5, Clean::correctIdx($str, 5));
        $this->assertSame(5, Clean::correctIdx($str, 9, true));
        $this->assertSame(1, Clean::correctIdx($str, 2));
        $this->assertSame(1, Clean::correctIdx($str, 3));
        $this->assertSame(4, Clean::correctIdx($str, 2, true));
        $this->assertSame(4, Clean::correctIdx($str, 4, true));
        $this->assertSame(4, Clean::correctIdx("a€", 2, true));
    }

    public function testHtmlConversion(): void
    {
        $this->assertSame('a&#252;&#x20ac;', Conversion::toHtml('aü€'));
        $this->assertSame('&#97;&#252;&#x100;', Conversion::toHtml('aüĀ', true));
        $this->assertSame('aü€€€<', Conversion::fromHtml('a&#xfc;&#x20AC;&#X20ac;&#8364;&lt;', true));
        $this->assertSame('a&lt;', Conversion::fromHtml('a&lt;'));
        $this->assertSame('üé', Conversion::fromLatin1("\xFC\xE9"));
    }

    public function testSubstrWithNegativeLengths(): void
    {
        $this->assertSame('bc', PhpString::substr('abcd', 1, -1));
        $this->assertSame('', PhpString::substr('abcd', 3, -2));
        $this->assertSame('a', PhpString::substr('abcd', -9, 1));
        $long = str_repeat('ü', 70000);
        $this->assertSame(PhpString::strlen($long) - 65536, PhpString::strlen(PhpString::substr($long, 0, -65536)));
        $this->assertSame('ü', PhpString::substr($long, 0, -69999));
    }

    public function testUcfirst(): void
    {
        $this->assertSame('', PhpString::ucfirst(''));
        $this->assertSame('Ü', PhpString::ucfirst('ü'));
        $this->assertSame("Ün\nx", PhpString::ucfirst("ün\nx"));
    }

    public function testSortFunctionsReportSuccess(): void
    {
        $list = ['b', 'a10', 'a9'];
        $this->assertTrue(Sort::sort($list));
        $this->assertSame(['a9', 'a10', 'b'], $list);

        $keys = ['b' => 1, 'a10' => 2, 'a9' => 3];
        $this->assertTrue(Sort::ksort($keys));
        $this->assertSame(['a9', 'a10', 'b'], array_keys($keys));

        $values = ['x' => 'b', 'y' => 'a10', 'z' => 'a9'];
        $this->assertTrue(Sort::asort($values));
        $this->assertSame(['z', 'y', 'x'], array_keys($values));

        $files = ['x' => 'b.txt', 'y' => 'a10.txt', 'z' => 'a9.txt'];
        $this->assertTrue(Sort::asortFN($files));
        $this->assertSame(['z', 'y', 'x'], array_keys($files));
    }
}
