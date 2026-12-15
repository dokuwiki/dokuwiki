<?php

namespace dokuwiki\Cache;

use dokuwiki\Extension\AuthPlugin;

/**
 * Cache for the data of one user from an auth plugin
 *
 * An entry is an array with the keys data and hasGroups. The key data holds the result of AuthPlugin::getUserData(),
 * or false for an unknown user. The key hasGroups is true when the data contains the groups of the user.
 */
class CacheUserData extends Cache
{
    /** @var int maximum age in seconds of the entry of an unknown user */
    protected const UNKNOWN_TIMEOUT = 60;

    /** @var array|null the entry that the cache decision read from the file */
    protected $entry;

    /**
     * The cache is off when auth_security_timeout is 0 or the auth plugin allows no cache for the user
     *
     * @param AuthPlugin $auth the auth plugin that gives the user data
     * @param string $login the cleaned login name
     */
    public function __construct(AuthPlugin $auth, string $login)
    {
        global $conf;

        parent::__construct($auth->getPluginName() . ':' . $login, '.userdata');
        $this->_nocache = $conf['auth_security_timeout'] <= 0 || !$auth->useSessionCache($login);
    }

    /**
     * Check the age, the dependencies and the content of the cache file
     *
     * The entry of an unknown user expires after UNKNOWN_TIMEOUT seconds.
     *
     * @return bool true when the entry in the cache file is valid
     */
    public function makeDefaultCacheDecision()
    {
        $this->entry = null;
        if (!parent::makeDefaultCacheDecision()) return false;

        $entry = json_decode(io_readFile($this->cache, false), true);
        if (!is_array($entry)) return false;
        if ($entry['data'] === false && time() - $this->_time > self::UNKNOWN_TIMEOUT) return false;

        $this->entry = $entry;
        return true;
    }

    /**
     * Let the cache expire after auth_security_timeout seconds and after a change of the main configuration files
     *
     * @return void
     */
    protected function addDependencies()
    {
        global $conf;

        parent::addDependencies();
        $this->depends['age'] = $conf['auth_security_timeout'];
        $this->depends['files'] = getConfigFiles('main');
    }

    /**
     * Get the entry from the cache file
     *
     * @param bool $clean not used
     * @return array|null the entry, null when the file is missing or corrupt
     */
    public function retrieveCache($clean = true)
    {
        if ($this->entry !== null) return $this->entry;

        $entry = json_decode(io_readFile($this->cache, false), true);
        return is_array($entry) ? $entry : null;
    }

    /**
     * Write an entry to the cache file
     *
     * @param array $entry the entry
     * @return bool true on success
     */
    public function storeCache($entry)
    {
        if ($this->_nocache) return false;

        // user data with invalid UTF-8 cannot be encoded
        $json = json_encode($entry);
        if ($json === false) return false;
        return io_saveFile($this->cache, $json);
    }
}
