<?php

namespace dokuwiki\Auth;

/**
 * Minimal JWT implementation for DokuWiki
 *
 * The class signs the tokens with HMAC-SHA256 and the cookie salt.
 */
class JWT
{
    /**
     * Create a signed token
     *
     * The method sets the issuer claim to dokuwiki.
     *
     * @param array $payload the claims of the token
     * @param string $type the type header
     * @return string
     */
    public static function encode(array $payload, string $type = 'JWT'): string
    {
        $header = self::base64UrlEncode(json_encode(['alg' => 'HS256', 'typ' => $type], JSON_THROW_ON_ERROR));
        $payload = self::base64UrlEncode(json_encode(['iss' => 'dokuwiki'] + $payload, JSON_THROW_ON_ERROR));
        $signature = self::base64UrlEncode(self::sign("$header.$payload"));
        return "$header.$payload.$signature";
    }

    /**
     * Decode a token and check its signature, algorithm and issuer
     *
     * Accepts base64url and standard base64 encoding, with and without padding.
     *
     * @param string $token
     * @return array the decoded header and payload as the keys 'header' and 'payload'
     * @throws \Exception when the token is malformed, the signature is wrong or the algorithm or issuer is unsupported
     */
    public static function decode(string $token): array
    {
        [$header, $payload, $signature] = sexplode('.', $token, 3, '');

        if (!hash_equals(self::sign("$header.$payload"), self::base64UrlDecode($signature))) {
            throw new \Exception('Invalid JWT signature');
        }

        try {
            $header = json_decode(self::base64UrlDecode($header), true, 512, JSON_THROW_ON_ERROR);
            $payload = json_decode(self::base64UrlDecode($payload), true, 512, JSON_THROW_ON_ERROR);
        } catch (\JsonException $e) {
            throw new \Exception('Invalid JWT', $e->getCode(), $e);
        }

        if (!is_array($header) || !is_array($payload)) {
            throw new \Exception('Invalid JWT');
        }
        if (($header['alg'] ?? '') !== 'HS256') {
            throw new \Exception('Unsupported JWT algorithm');
        }
        if (($payload['iss'] ?? '') !== 'dokuwiki') {
            throw new \Exception('Unsupported JWT issuer');
        }

        return ['header' => $header, 'payload' => $payload];
    }

    /**
     * Calculate the raw signature for the given data
     *
     * @param string $data
     * @return string
     */
    protected static function sign(string $data): string
    {
        return hash_hmac('sha256', $data, auth_cookiesalt(false, true), true);
    }

    /**
     * Encode data with base64url without padding
     *
     * @param string $data
     * @return string
     */
    protected static function base64UrlEncode(string $data): string
    {
        return rtrim(strtr(base64_encode($data), '+/', '-_'), '=');
    }

    /**
     * Decode base64url or standard base64 data, with or without padding
     *
     * @param string $data
     * @return string
     */
    protected static function base64UrlDecode(string $data): string
    {
        return (string)base64_decode(strtr($data, '-_', '+/'));
    }
}
