<?php

namespace dokuwiki;

use dokuwiki\Auth\Token;
use dokuwiki\Auth\TokenStore;
use dokuwiki\Debug\DebugHelper;

/**
 * @deprecated 2026-12-25 use \dokuwiki\Auth\TokenStore::fromJWT() instead
 */
class JWT
{
    /**
     * @deprecated 2026-12-25
     */
    public static function validate($token)
    {
        DebugHelper::dbgDeprecatedFunction(TokenStore::class . '::fromJWT()');

        return (new TokenStore())->fromJWT((string)$token, Token::TYPE_API)
            ?? throw new \Exception('JWT expired or revoked');
    }
}
