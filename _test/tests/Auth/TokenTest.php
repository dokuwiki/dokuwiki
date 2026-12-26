<?php

namespace dokuwiki\test\Auth;

use dokuwiki\Auth\Token;

/**
 * Tests for the token data
 */
class TokenTest extends \DokuWikiTest
{
    /**
     * @return array[]
     */
    public function provideInvalidData()
    {
        return [
            'invalid ID' => ['../../conf/local', 'testuser', Token::TYPE_API],
            'empty user' => [str_repeat('a', 32), '', Token::TYPE_API],
            'unknown type' => [str_repeat('a', 32), 'testuser', 'other'],
        ];
    }

    /**
     * @dataProvider provideInvalidData
     */
    public function testInvalidData($id, $user, $type)
    {
        $this->expectException(\Exception::class);
        new Token($id, $user, ['type' => $type], time());
    }

    /**
     * @return array[]
     */
    public function provideExpiry()
    {
        $old = time() - Token::INACTIVE_LIMIT - 1;
        return [
            'expiry passed' => [Token::TYPE_BROWSER, ['sticky' => true, 'expires' => time() - 1], time(), true],
            'sticky' => [Token::TYPE_BROWSER, ['sticky' => true, 'expires' => time() + 3600], $old, false],
            'inactive browser' => [Token::TYPE_BROWSER, [], $old, true],
            'active browser' => [Token::TYPE_BROWSER, [], time(), false],
            'inactive API' => [Token::TYPE_API, [], $old, false],
        ];
    }

    /**
     * @dataProvider provideExpiry
     */
    public function testIsExpired($type, $data, $lastUsed, $expected)
    {
        $token = new Token(str_repeat('a', 32), 'testuser', ['type' => $type] + $data, $lastUsed);
        $this->assertSame($expected, $token->isExpired());
    }
}
