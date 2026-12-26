<?php

namespace dokuwiki\Auth;

/**
 * Stores the auth tokens in the user directories
 *
 * Each token has a JSON file in the subdirectory "tokens" of the user directory. The modification time of a token
 * file is the time of the last use.
 */
class TokenStore extends UserStore
{
    /** @var int minimum seconds between two updates of the last use */
    public const TOUCH_INTERVAL = 86400;

    // region token management

    /**
     * Load the token of a JWT
     *
     * The signature must be correct, and the token file must exist. The method updates the last use of a token that
     * has not expired. The caller must check the type and the expiry of the token.
     *
     * @param string $jwt the token as sent by the client
     * @return Token
     * @throws \Exception when the JWT is not valid or has no token file
     */
    public function fromJWT(string $jwt): Token
    {
        $payload = JWT::decode($jwt)['payload'];
        $user = $payload['sub'] ?? '';
        $id = $payload['jti'] ?? self::legacyId($jwt);

        $token = $this->load($user, $id);
        if (!$token instanceof Token) {
            throw new \Exception('JWT not found, maybe it was revoked?');
        }

        if (!$token->isExpired() && $token->getLastUsed() < time() - self::TOUCH_INTERVAL) {
            @touch($this->getTokenFile($user, $id));
        }
        return $token;
    }

    /**
     * Create a new token for a user
     *
     * @param string $user the user name
     * @param string $type one of the Token::TYPE_* constants
     * @param array $data additional fields of the token file, e.g. label, sticky or expires
     * @return Token
     * @throws \Exception when the user or the type is not allowed or the token file cannot be written
     */
    public function create(string $user, string $type, array $data = []): Token
    {
        $data = ['type' => $type, 'created' => time()] + $data;
        $token = new Token(bin2hex(random_bytes(16)), $user, $data, time(), $this);
        $this->writeTokenFile($token);
        return $token;
    }

    /**
     * Load a token from its token file
     *
     * @param string $user the user name
     * @param string $id the token ID
     * @return Token|null null when the token file does not exist or contains no allowed data
     */
    public function load(string $user, string $id): ?Token
    {
        if (!preg_match(Token::ID_PATTERN, $id)) return null;
        $file = $this->getTokenFile($user, $id);
        if (!is_file($file)) return null;

        $data = json_decode((string)file_get_contents($file), true);
        if (!is_array($data)) return null;

        try {
            return new Token($id, $user, $data, (int)filemtime($file), $this);
        } catch (\Exception) {
            return null;
        }
    }

    /**
     * List the tokens of a user, the newest first
     *
     * @param string $user the user name
     * @param bool $includeExpired
     * @return Token[]
     */
    public function listTokens(string $user, bool $includeExpired = false): array
    {
        $tokens = [];
        foreach (glob($this->getUserDir($user) . '/tokens/*.token') ?: [] as $file) {
            $token = $this->load($user, basename($file, '.token'));
            if (!$token instanceof Token) continue;
            if (!$includeExpired && $token->isExpired()) continue;
            $tokens[] = $token;
        }
        usort($tokens, static fn(Token $a, Token $b) => $b->getCreated() <=> $a->getCreated());
        return $tokens;
    }

    /**
     * Revoke a token
     *
     * @param Token $token
     * @return bool false when the token file does not exist or cannot be deleted
     */
    public function delete(Token $token): bool
    {
        return @unlink($this->getTokenFile($token->getUser(), $token->getId()));
    }

    /**
     * Store data of a plugin in a token file
     *
     * The change runs under a lock, so parallel requests do not overwrite the data of other plugins.
     *
     * @param Token $token
     * @param string $plugin the name of the plugin
     * @param mixed $data JSON serializable data, null removes the data
     * @return array the new data of all plugins
     * @throws \Exception when the token file does not exist or cannot be written
     */
    public function savePluginData(Token $token, string $plugin, $data): array
    {
        $file = $this->getTokenFile($token->getUser(), $token->getId());
        io_lock($file);
        try {
            $content = is_file($file) ? json_decode((string)file_get_contents($file), true) : null;
            if (!is_array($content)) {
                throw new \Exception('Token file not found');
            }

            if ($data === null) {
                unset($content['plugins'][$plugin]);
            } else {
                $content['plugins'][$plugin] = $data;
            }

            if (!_io_saveFile($file, json_encode($content, JSON_THROW_ON_ERROR), false)) {
                throw new \Exception('Writing the token file failed');
            }
        } finally {
            io_unlock($file);
        }
        return $content['plugins'] ?? [];
    }

    // endregion
    // region token files

    /**
     * Get the token file of a token
     *
     * @param string $user the user name
     * @param string $id the token ID, must match Token::ID_PATTERN
     * @return string
     */
    protected function getTokenFile(string $user, string $id): string
    {
        return $this->getUserFile($user, "tokens/$id.token");
    }

    /**
     * Write a token file
     *
     * @param Token $token
     * @return void
     * @throws \Exception when the token file cannot be written
     */
    protected function writeTokenFile(Token $token): void
    {
        $file = "tokens/{$token->getId()}.token";
        $this->saveUserFile($token->getUser(), $file, json_encode($token, JSON_THROW_ON_ERROR));
    }

    /**
     * Remove the expired and invalid token files of one user directory
     *
     * The subdirectory "tokens" is removed when no token file is left.
     *
     * @param string $user the user name
     * @return void
     */
    protected function cleanupUserDir(string $user): void
    {
        $dir = $this->getUserFile($user, 'tokens');
        foreach (glob("$dir/*.token") ?: [] as $file) {
            $token = $this->load($user, basename($file, '.token'));
            if (!$token instanceof Token || $token->isExpired()) @unlink($file);
        }

        if (is_dir($dir) && !glob("$dir/*.token")) io_rmdir($dir, true);
    }

    // endregion
    // region legacy tokens

    /**
     * Import the API tokens from the old storage directory and delete the directory
     *
     * The imported tokens get the label "imported". Files without a valid token are deleted without an import.
     *
     * @return bool true when the old directory existed and was deleted
     * @throws \Exception when a token file cannot be written
     */
    public function importLegacyTokens(): bool
    {
        global $conf;

        $dir = $conf['metadir'] . '/jwt';
        if (!is_dir($dir)) return false;

        foreach (glob("$dir/*/*.token") ?: [] as $file) {
            $jwt = (string)file_get_contents($file);
            try {
                $payload = JWT::decode($jwt)['payload'];
            } catch (\Exception) {
                continue;
            }

            $data = [
                'type' => Token::TYPE_API,
                'created' => $payload['iat'],
                'label' => 'imported',
                'ending' => substr($jwt, -Token::ENDING_LENGTH),
            ];
            $this->writeTokenFile(new Token(self::legacyId($jwt), $payload['sub'], $data, time(), $this));
        }
        return io_rmdir($dir, true);
    }

    /**
     * Get the token ID of an API token without a token ID claim
     *
     * @param string $jwt the token as sent by the client
     * @return string
     */
    protected static function legacyId(string $jwt): string
    {
        return substr(hash('sha256', $jwt), 0, 32);
    }

    // endregion
}
