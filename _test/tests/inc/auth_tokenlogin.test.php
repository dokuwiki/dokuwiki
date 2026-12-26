<?php

use dokuwiki\Auth\Token;
use dokuwiki\Auth\TokenStore;

/**
 * Tests for the login with API tokens
 */
class auth_tokenlogin_test extends DokuWikiTest
{
    /** @inheritdoc */
    public function tearDown(): void
    {
        unset($_SERVER['HTTP_AUTHORIZATION'], $_SERVER['REMOTE_USER']);
        parent::tearDown();
    }

    /**
     * @return array[]
     */
    public function provideLogin()
    {
        return [
            'API token' => [Token::TYPE_API, [], true],
            'expired API token' => [Token::TYPE_API, ['expires' => time() - 1], false],
            'browser token' => [Token::TYPE_BROWSER, [], false],
        ];
    }

    /**
     * @dataProvider provideLogin
     */
    public function testLogin($type, $data, $expected)
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . (new TokenStore())->create('testuser', $type, $data)->toJWT();

        $this->assertSame($expected, auth_tokenlogin());
        $this->assertSame($expected ? 'testuser' : null, $_SERVER['REMOTE_USER'] ?? null);
    }
}
