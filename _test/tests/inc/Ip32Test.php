<?php

use dokuwiki\Ip32;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RequiresPhpExtension;

/**
 * The bcmath shims for 32-bit PHP must give the same results as native 64-bit integers
 */
#[RequiresPhpExtension('bcmath')]
class Ip32Test extends DokuWikiTest
{
    /**
     * @return array<string, array{string}>
     */
    public static function provideIpv6(): array
    {
        return [
            'loopback' => ['::1'],
            'documentation' => ['2001:db8::8a2e:370:7334'],
            'all bits set' => ['ffff:ffff:ffff:ffff:ffff:ffff:ffff:ffff'],
            'high bits' => ['8000::8000:0:0:1'],
            'zero' => ['::'],
        ];
    }

    #[DataProvider('provideIpv6')]
    public function testUpperAndLowerHalf(string $ip): void
    {
        $binary = (string)inet_pton($ip);
        /** @var array{upper: int, lower: int} $native */
        $native = unpack('Jupper/Jlower', $binary);

        $this->assertSame(
            ['upper' => sprintf('%u', $native['upper']), 'lower' => sprintf('%u', $native['lower'])],
            Ip32::ipv6UpperLowerOn32($binary)
        );
    }

    /**
     * @return array<string, array{int, int}>
     */
    public static function provideMasks(): array
    {
        $values = [
            'small' => 0x1234,
            'all bits' => -1,
            'highest bit only' => PHP_INT_MIN,
            'mixed' => 0x7f00ff00ff00ff01,
        ];
        $cases = [];
        foreach ($values as $name => $value) {
            foreach ([0, 1, 31, 32, 33, 63, 64] as $pow) {
                $cases["$name, $pow bits"] = [$value, $pow];
            }
        }
        return $cases;
    }

    #[DataProvider('provideMasks')]
    public function testBitmaskKeepsTheUpperBits(int $value, int $pow): void
    {
        $mask = $pow === 0 ? 0 : -1 << (64 - $pow);

        $this->assertSame(sprintf('%u', $value & $mask), Ip32::bitmask64On32(sprintf('%u', $value), $pow));
    }
}
