<?php

namespace dokuwiki\Auth;

use dokuwiki\Extension\AuthPlugin;
use dokuwiki\Utf8\PhpString;

/**
 * Data of one user
 */
class User
{
    /** @var string the login name, cleaned with cleanLogin() */
    protected $login;

    /** @var array the result of AuthPlugin::getUserData() */
    protected $data;

    /**
     * Objects are available from load() only
     *
     * @param string $login the login name, cleaned with cleanLogin()
     * @param array $data the result of AuthPlugin::getUserData()
     */
    protected function __construct(string $login, array $data)
    {
        $this->login = $login;
        $this->data = $data;
    }

    /**
     * Load the data of a user
     *
     * @param string $login the login name
     * @param bool $requireGroups false when the caller does not need the groups, so the backend can skip their lookup
     * @return User|null null for an unknown user or without an auth plugin
     */
    public static function load(string $login, bool $requireGroups = true): ?User
    {
        global $auth;
        if (!$auth instanceof AuthPlugin) return null;

        $login = self::cleanLogin($login);
        $data = UserDataCache::getInstance()->getUserData($login, $requireGroups);
        if ($data === false) return null;
        return new static($login, $data);
    }

    /**
     * Clean a login name with the rules of the auth plugin
     *
     * Lowercases the username for caseinsensitive backends
     *
     * @param string $login the login name
     * @return string the cleaned login name
     */
    public static function cleanLogin(string $login): string
    {
        global $auth;
        if (!$auth instanceof AuthPlugin) return $login;

        $login = $auth->cleanUser($login);
        if (!$auth->isCaseSensitive()) return PhpString::strtolower($login);
        return $login;
    }

    /**
     * Get the login name
     *
     * @return string the login name, cleaned with cleanLogin()
     */
    public function getLogin(): string
    {
        return $this->login;
    }

    /**
     * Get the full name of the user
     *
     * @return string
     */
    public function getFullName(): string
    {
        return (string)($this->data['name'] ?? '');
    }

    /**
     * Get the mail address of the user
     *
     * @return string
     */
    public function getMail(): string
    {
        return (string)($this->data['mail'] ?? '');
    }

    /**
     * Get the groups of the user
     *
     * When the data contains no groups, the method loads the data again with the groups.
     *
     * @return string[]
     */
    public function getGroups(): array
    {
        if (!isset($this->data['grps'])) {
            $data = UserDataCache::getInstance()->getUserData($this->login, true);
            if ($data !== false) $this->data = $data;
        }
        return (array)($this->data['grps'] ?? []);
    }

    /**
     * Get the complete data of the user
     *
     * The array can contain more fields than name, mail and grps, depending on the auth plugin.
     *
     * @return array the result of AuthPlugin::getUserData()
     */
    public function getData(): array
    {
        return $this->data;
    }
}
