<?php

namespace dokuwiki\test;

use dokuwiki\JWT;
use dokuwiki\Logger;
use PHPUnit\Framework\Attributes\DataProvider;

class JWTTest extends \DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        // the tests store tokens for the same user, start every test without them
        self::setupDataDir();
    }

    public function testCreation()
    {
        // no token file yet
        $file = JWT::getStorageFile('test');
        $this->assertFileDoesNotExist($file);

        // initialize a new token
        $jwt = JWT::fromUser('test');
        $this->assertFileExists($file);
        $this->assertEquals('test', $jwt->getUser());
        $token = $jwt->getToken();
        $issued = $jwt->getIssued();

        // validate the token
        $jwt = JWT::validate($token);
        $this->assertEquals('test', $jwt->getUser());
        $this->assertEquals($issued, $jwt->getIssued());


        // next access should get the same token
        $jwt = JWT::fromUser('test');
        $this->assertEquals($token, $jwt->getToken());
        $this->assertEquals($issued, $jwt->getIssued());

        // saving should create a new token
        sleep(1); // make sure we have a new timestamp
        $jwt->save();
        $this->assertNotEquals($token, $jwt->getToken());
        $this->assertNotEquals($issued, $jwt->getIssued());
    }

    public function testValidationFail()
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Invalid JWT signature');
        JWT::validate('invalid');
    }

    public function testLoadFail()
    {
        $jwt = JWT::fromUser('test');
        $token = $jwt->getToken();
        $file = JWT::getStorageFile('test');
        unlink($file);

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('JWT not found, maybe it expired?');
        JWT::validate($token);
    }

    public function testLoadExpireFail()
    {
        $jwt = JWT::fromUser('test');
        $token = $jwt->getToken();
        sleep(1); // make sure we have a new timestamp
        $jwt->save();

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('JWT invalid, maybe it expired?');
        JWT::validate($token);
    }

    public function testLogin()
    {
        $_SERVER['HTTP_AUTHORIZATION'] =  'Bearer ' . JWT::fromUser('testuser')->getToken();

        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        auth_tokenlogin();
        $this->assertEquals('testuser', $_SERVER['REMOTE_USER']);
        unset($_SERVER['HTTP_AUTHORIZATION']);
    }

    public function testLoginAlternativeHeader()
    {
        // web servers pass dashes in header names as underscores
        $_SERVER['HTTP_X_DOKUWIKI_TOKEN'] = JWT::fromUser('testuser')->getToken();

        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        auth_tokenlogin();
        $this->assertEquals('testuser', $_SERVER['REMOTE_USER']);
        unset($_SERVER['HTTP_X_DOKUWIKI_TOKEN']);
    }

    public function testLoginFailureIsLogged()
    {
        $logger = Logger::getInstance(Logger::LOG_DEBUG);
        $logging = self::getInaccessibleProperty($logger, 'isLogging');
        self::setInaccessibleProperty($logger, 'isLogging', true);
        $this->expectLogMessage('Token login failed: Invalid JWT signature', Logger::LOG_DEBUG);

        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer not-a-token';
        try {
            $this->assertFalse(auth_tokenlogin());
            $this->assertStringContainsString(
                'Token login failed: Invalid JWT signature',
                file_get_contents($logger->getLogfile())
            );
        } finally {
            self::setInaccessibleProperty($logger, 'isLogging', $logging);
            unset($_SERVER['HTTP_AUTHORIZATION']);
        }
    }

    public function testTokenIsSignedWithCookieSalt(): void
    {
        [$header, $payload, $signature] = explode('.', JWT::fromUser('test')->getToken());

        $this->assertSame(
            base64_encode(hash_hmac('sha256', "$header.$payload", auth_cookiesalt(false, true), true)),
            $signature
        );
    }

    public function testTrailingTokenPartIsRejected(): void
    {
        $token = JWT::fromUser('test')->getToken();

        $this->expectException(\Exception::class);
        JWT::validate($token . '.extra');
    }

    public function testTokenWithFutureExpiryIsValid(): void
    {
        $token = $this->storeToken(['iss' => 'dokuwiki', 'sub' => 'test', 'iat' => 1000, 'exp' => time() + 3600]);

        $this->assertSame(1000, JWT::validate($token)->getIssued());
    }

    public function testExpiredTokenIsRejected(): void
    {
        $token = $this->storeToken(['iss' => 'dokuwiki', 'sub' => 'test', 'iat' => 1000, 'exp' => time() - 3600]);

        $this->expectException(\Exception::class);
        JWT::validate($token);
    }

    public function testFromUserLoadsStoredToken(): void
    {
        $token = $this->storeToken(['iss' => 'dokuwiki', 'sub' => 'test', 'iat' => 1000]);

        $jwt = JWT::fromUser('test');
        $this->assertSame(1000, $jwt->getIssued());
        $this->assertSame($token, $jwt->getToken());
    }

    /**
     * Sign a token with the given payload and store it as the user's token
     *
     * @param array{iss: string, sub: string, iat: int, exp?: int} $payload
     */
    private function storeToken(array $payload): string
    {
        $header = base64_encode(json_encode(['alg' => 'HS256', 'typ' => 'JWT'], JSON_THROW_ON_ERROR));
        $payload = base64_encode(json_encode($payload, JSON_THROW_ON_ERROR));
        $signature = base64_encode(hash_hmac('sha256', "$header.$payload", auth_cookiesalt(false, true), true));
        $token = "$header.$payload.$signature";
        io_saveFile(JWT::getStorageFile('test'), $token);
        return $token;
    }

    /**
     * Sign the given header and payload JSON, without storing the token
     */
    private function sign(string $header, string $payload): string
    {
        $header = base64_encode($header);
        $payload = base64_encode($payload);
        $signature = base64_encode(hash_hmac('sha256', "$header.$payload", auth_cookiesalt(false, true), true));
        return "$header.$payload.$signature";
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function provideInvalidTokens(): array
    {
        $header = '{"alg":"HS256","typ":"JWT"}';
        $payload = '{"iss":"dokuwiki","sub":"test","iat":1000}';
        return [
            'empty header' => ['[]', $payload, 'Invalid JWT'],
            'empty payload' => [$header, '[]', 'Invalid JWT'],
            'other algorithm' => ['{"alg":"none","typ":"JWT"}', $payload, 'Unsupported JWT algorithm'],
            'other type' => ['{"alg":"HS256","typ":"JWS"}', $payload, 'Unsupported JWT type'],
            'other issuer' => [$header, '{"iss":"other","sub":"test","iat":1000}', 'Unsupported JWT issuer'],
        ];
    }

    #[DataProvider('provideInvalidTokens')]
    public function testInvalidTokensAreRejected(string $header, string $payload, string $message): void
    {
        $this->expectException(\Exception::class);
        $this->expectExceptionMessage($message);
        JWT::validate($this->sign($header, $payload));
    }

    public function testBrokenJsonIsRejected(): void
    {
        try {
            JWT::validate($this->sign('{', '{"iss":"dokuwiki"}'));
            $this->fail('the token was accepted');
        } catch (\Exception $e) {
            $this->assertSame('Invalid JWT', $e->getMessage());
            $this->assertInstanceOf(\JsonException::class, $e->getPrevious());
        }
    }

    public function testFromUserReplacesAnInvalidToken(): void
    {
        $file = JWT::getStorageFile('test');
        io_saveFile($file, $this->sign('{"alg":"HS256","typ":"JWT"}', '{"iss":"other","sub":"test","iat":1000}'));

        $jwt = JWT::fromUser('test');

        $this->assertGreaterThan(1000, $jwt->getIssued());
        $this->assertSame($jwt->getToken(), io_readFile($file));
        $this->assertSame('test', JWT::validate($jwt->getToken())->getUser());
    }
}
