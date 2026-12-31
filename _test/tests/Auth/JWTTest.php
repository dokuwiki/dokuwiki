<?php

namespace dokuwiki\test\Auth;

use dokuwiki\Auth\JWT;

/**
 * Tests for the JWT signature
 */
class JWTTest extends \DokuWikiTest
{
    public function testDecodeWrongSignature()
    {
        $this->expectExceptionMessage('Invalid JWT signature');
        JWT::decode(JWT::encode(['sub' => 'testuser']) . 'x');
    }
}
