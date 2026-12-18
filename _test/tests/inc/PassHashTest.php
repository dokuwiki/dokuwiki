<?php

use dokuwiki\PassHash;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Edge cases of the password hashing methods not covered by auth_password_test
 */
class PassHashTest extends DokuWikiTest
{
    /** 34 characters: longer than one MD5 block and of even length */
    private const LONG_PASSWORD = '012345678901234567890123456789abcd';

    public function testApr1WithLongPassword(): void
    {
        // reference value from `openssl passwd -apr1 -salt abcdefgh`
        $this->assertSame(
            '$apr1$abcdefgh$HohJKJAx7NSCUOw8flf0W1',
            (new PassHash())->hash_apr1(self::LONG_PASSWORD, 'abcdefgh')
        );
    }

    public function testApr1FallbackMatchesCryptMd5(): void
    {
        // the PHP implementation is used for smd5 when crypt() has no MD5 support
        $this->assertSame(
            crypt(self::LONG_PASSWORD, '$1$abcdefgh$'),
            (new PassHash())->hash_apr1(self::LONG_PASSWORD, 'abcdefgh', '1')
        );
    }

    public function testMysqlKeepsLowestBit(): void
    {
        $this->assertSame('60671c896665c3fa', (new PassHash())->hash_mysql('a'));
    }

    public function testInitSaltDefaults(): void
    {
        $ph = new PassHash();

        $salt = null;
        $ph->init_salt($salt);
        $this->assertMatchesRegularExpression('/^[a-zA-Z0-9]{32}$/', (string)$salt);

        $salt = str_repeat('x', 40);
        $ph->init_salt($salt);
        $this->assertSame(str_repeat('x', 32), $salt);

        $salt = str_repeat('x', 40);
        $ph->init_salt($salt, 32, false);
        $this->assertSame(str_repeat('x', 40), $salt);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideGeneratedHashes(): array
    {
        return [
            // the iteration count is encoded in the character after the magic
            'pmd5' => ['pmd5', '/^\$P\$6[a-zA-Z0-9]{8}[.\/a-zA-Z0-9]{22}$/'],
            'drupal_sha512' => ['drupal_sha512', '/^\$S\$D[a-zA-Z0-9]{8}[.\/a-zA-Z0-9]{43}$/'],
            'smd5' => ['smd5', '/^\$1\$[a-zA-Z0-9]{8}\$[.\/a-zA-Z0-9]{22}$/'],
            'bcrypt' => ['bcrypt', '/^\$2y\$' . PASSWORD_BCRYPT_DEFAULT_COST . '\$[.\/a-zA-Z0-9]{53}$/'],
            'sha2' => ['sha2', '/^\$6\$[a-zA-Z0-9]{8}\$[.\/a-zA-Z0-9]{86}$/'],
            'mediawiki' => ['mediawiki', '/^:B:[a-zA-Z0-9]{8}:[0-9a-f]{32}$/'],
            'djangopbkdf2' => ['djangopbkdf2', '/^pbkdf2_sha256\$24000\$[a-zA-Z0-9]{12}\$[+\/a-zA-Z0-9]{43}=$/'],
            'woltlab' => ['woltlab', '/^Bcrypt:\$2y\$/'],
        ];
    }

    #[DataProvider('provideGeneratedHashes')]
    public function testGeneratedHash(string $method, string $pattern): void
    {
        $hash = auth_cryptPassword('secret', $method);

        $this->assertMatchesRegularExpression($pattern, $hash);
        $this->assertTrue(auth_verifyPassword('secret', $hash));
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function provideSaltedHashes(): array
    {
        return [
            'pmd5' => ['pmd5', '9abcdefgh', '$P$9abcdefghD4evnduX3hOBpNbBMbsrr/'],
            'drupal_sha512' => [
                'drupal_sha512',
                'Dabcdefgh',
                '$S$Dabcdefgh5ZmuNVIMTxZZ157T6b0T.Q9NCm1SrmQu9El4H4xSUoj',
            ],
            'woltlab' => [
                'woltlab',
                '$2y$05$abcdefghijklmnopqrstuu',
                'Bcrypt:$2y$05$abcdefghijklmnopqrstuuz29TNT43FrbrkSgusq0SUVtGQkhH2mm',
            ],
            'mediawiki keeps a long salt' => [
                'mediawiki',
                'abcdefghijk',
                ':B:abcdefghijk:8435709c827fb2bb3679516cf2f6ffa6',
            ],
        ];
    }

    #[DataProvider('provideSaltedHashes')]
    public function testSaltedHash(string $method, string $salt, string $hash): void
    {
        $this->assertSame($hash, auth_cryptPassword('foo', $method, $salt));
    }

    public function testOptionsArePassedThrough(): void
    {
        $ph = new PassHash();

        $this->assertSame(
            'pbkdf2_sha1$1000$abcdefgh1234$uRt08/xMJmNHUCBX6+Teu8xo8ww=',
            $ph->hash_djangopbkdf2('foo', 'abcdefgh1234', ['algo' => 'sha1', 'iter' => 1000])
        );
        $this->assertSame(
            'PBKDF2SHA256$1000$' . str_repeat('ab', 32) .
            '$7bd05134cd38fbce618438d64289be398b85b3b2929d27fe5674d1c7b9bb78b9',
            $ph->hash_seafilepbkdf2('foo', str_repeat('ab', 32), ['algo' => 'SHA256', 'iter' => 1000])
        );
        $this->assertSame(
            '$5$rounds=1000$abcdefgh$EyE4Lj8YcHoXq4zqTpoI6WIv8h2vF5jq9wrigvsadL9',
            $ph->hash_sha2('foo', 'abcdefgh', ['prefix' => '5', 'rounds' => 'rounds=1000'])
        );
    }

    public function testBcryptCost(): void
    {
        $ph = new PassHash();

        $this->assertStringStartsWith('$2y$05$', $ph->hash_bcrypt('foo', null, 5));
        $this->assertStringStartsWith('$2y$' . PASSWORD_BCRYPT_DEFAULT_COST . '$', $ph->hash_bcrypt('foo', null, 3));
        $this->assertStringStartsWith('$2y$' . PASSWORD_BCRYPT_DEFAULT_COST . '$', $ph->hash_bcrypt('foo', null, 32));
    }

    public function testSeafilePbkdf2UsesAlgorithmFromHash(): void
    {
        $this->assertTrue((new PassHash())->verify_hash(
            'foo',
            'PBKDF2SHA1$1000$' . str_repeat('ab', 32) . '$dbf2df0f84476a98147196b75db1c5a06504827b'
        ));
    }
}
