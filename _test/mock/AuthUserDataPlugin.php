<?php

namespace dokuwiki\test\mock;

/**
 * Auth plugin with users in memory that counts the calls of getUserData()
 */
class AuthUserDataPlugin extends AuthPlugin
{
    /** @var array the user data by user name */
    public $users = [];

    /** @var int the number of calls of getUserData() */
    public $calls = 0;

    /** @var bool the result of useSessionCache() */
    public $useCache = true;

    /** @var bool the result of isCaseSensitive() */
    public $caseSensitive = true;

    /** @var bool true to leave out the groups when getUserData() does not require them */
    public $skipGroups = true;

    /** @var string the result of getPluginName() */
    public $pluginName = 'userdata';

    /**
     * Enable the user modifications
     */
    public function __construct()
    {
        $this->cando['addUser'] = true;
        $this->cando['delUser'] = true;
        $this->cando['modLogin'] = true;
        $this->cando['modName'] = true;
    }

    /** @inheritdoc */
    public function getUserData($user, $requireGroups = true)
    {
        $this->calls++;
        if (!$this->caseSensitive) $user = strtolower($user);
        if (!isset($this->users[$user])) return false;

        $data = $this->users[$user];
        if (!$requireGroups && $this->skipGroups) unset($data['grps']);
        return $data;
    }

    /** @inheritdoc */
    public function createUser($user, $pass, $name, $mail, $grps = null)
    {
        $this->users[$user] = ['name' => $name, 'mail' => $mail, 'grps' => (array)$grps];
        return true;
    }

    /** @inheritdoc */
    public function modifyUser($user, $changes)
    {
        if (!$this->caseSensitive) $user = strtolower($user);
        if (!isset($this->users[$user])) return false;

        $data = $this->users[$user];
        if (isset($changes['name'])) $data['name'] = $changes['name'];
        unset($this->users[$user]);
        $this->users[$changes['user'] ?? $user] = $data;
        return true;
    }

    /** @inheritdoc */
    public function deleteUsers($users)
    {
        $count = 0;
        foreach ($users as $user) {
            if (!isset($this->users[$user])) continue;
            unset($this->users[$user]);
            $count++;
        }
        return $count;
    }

    /** @inheritdoc */
    public function useSessionCache($user)
    {
        return $this->useCache;
    }

    /** @inheritdoc */
    public function isCaseSensitive()
    {
        return $this->caseSensitive;
    }

    /** @inheritdoc */
    public function getPluginName()
    {
        return $this->pluginName;
    }

    /** @inheritdoc */
    public function cleanUser($user)
    {
        return trim($user);
    }
}
