<?php

namespace dokuwiki\Auth;

use dokuwiki\Cache\CacheUserData;
use dokuwiki\Extension\AuthPlugin;

/**
 * Cache for the results of AuthPlugin::getUserData() of the auth plugin in the global $auth
 *
 * The first level keeps the results in memory until the end of the request. The second level keeps them across
 * requests in one file per user in the cache directory.
 *
 * @internal Use User::load() to get the data of a user.
 */
class UserDataCache
{
    /** @var UserDataCache|null the instance for the current request */
    protected static $instance;

    /** @var AuthPlugin|null the auth plugin that gave the results in the first level */
    protected $auth;

    /** @var array the first level, the cache entries by login name */
    protected $memory = [];

    /**
     * Objects are available from getInstance() only
     */
    protected function __construct()
    {
    }

    /**
     * Get the instance for the current request
     *
     * @return UserDataCache
     */
    public static function getInstance(): UserDataCache
    {
        if (!self::$instance instanceof UserDataCache) {
            self::$instance = new static();
        }
        return self::$instance;
    }

    /**
     * Get the data of a user, from the cache or from the auth plugin
     *
     * @param string $login the login name, cleaned with User::cleanLogin()
     * @param bool $requireGroups true when the result must contain the groups of the user
     * @return array|false the user data, false for an unknown user or without an auth plugin
     */
    public function getUserData(string $login, bool $requireGroups = true)
    {
        $auth = $this->getAuth();
        if (!$auth instanceof AuthPlugin) return false;

        $entry = $this->memory[$login] ?? null;
        if ($this->isUsable($entry, $requireGroups)) return $entry['data'];

        $cache = new CacheUserData($auth, $login);
        if ($cache->useCache()) {
            $entry = $cache->retrieveCache();
            if ($this->isUsable($entry, $requireGroups)) {
                $this->memory[$login] = $entry;
                return $entry['data'];
            }
        }

        $data = $auth->getUserData($login, $requireGroups);
        $data = is_array($data) ? $data : false;
        // some backends, such as authplain, add the password hash, which must not get into files
        if ($data) unset($data['pass']);

        $entry = [
            'data' => $data,
            'hasGroups' => $requireGroups || isset($data['grps']),
        ];
        $this->memory[$login] = $entry;
        $cache->storeCache($entry);

        return $entry['data'];
    }

    /**
     * Remove the cache entries of a user from both levels
     *
     * @param string $user the user name
     * @return void
     */
    public function remove(string $user): void
    {
        $auth = $this->getAuth();
        if (!$auth instanceof AuthPlugin) return;

        $login = User::cleanLogin($user);
        unset($this->memory[$login]);
        (new CacheUserData($auth, $login))->removeCache();
    }

    /**
     * Get the current auth plugin, and empty the first level when the plugin changed
     *
     * @return AuthPlugin|null the auth plugin in the global $auth
     */
    protected function getAuth(): ?AuthPlugin
    {
        global $auth;

        $current = $auth instanceof AuthPlugin ? $auth : null;
        if ($current !== $this->auth) {
            $this->auth = $current;
            $this->memory = [];
        }
        return $current;
    }

    /**
     * Check if a cache entry can give the result of a request
     *
     * @param array|null $entry the cache entry, null for a missing entry
     * @param bool $requireGroups true when the result must contain the groups of the user
     * @return bool true when the entry can give the result
     */
    protected function isUsable(?array $entry, bool $requireGroups): bool
    {
        if ($entry === null) return false;
        return !$requireGroups || $entry['hasGroups'];
    }
}
