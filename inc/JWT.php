<?php

namespace dokuwiki;

use dokuwiki\Auth\Token;
use dokuwiki\Auth\TokenStore;
use dokuwiki\Debug\DebugHelper;

/**
 * @deprecated 2026-12-25 use \dokuwiki\Auth\TokenStore::fromJWT() and check the type and the expiry of the token
 */
class JWT
{
    /**
     * @deprecated 2026-12-25
     */
    public static function validate($token)
    {
        DebugHelper::dbgDeprecatedFunction(TokenStore::class . '::fromJWT()');

        $token = (new TokenStore())->fromJWT((string)$token);
        if ($token->getType() !== Token::TYPE_API) throw new \Exception('Unsupported JWT type');
        if ($token->isExpired()) throw new \Exception('JWT expired');
        return $token;
    }
}
