<?php

namespace dokuwiki\test\mock;

/**
 * In-memory auth backend that records user modifications
 *
 * Capabilities are passed to the constructor, users are kept in $users
 * (login => [pass, name, mail, grps]) and every create/modify/delete call
 * is appended to $calls.
 */
class AuthRecordingPlugin extends AuthPlugin
{
    /** @var array<string, array{pass: string, name: string, mail: string, grps: string[]}> */
    public array $users = [
        'jane' => ['pass' => 'secret', 'name' => 'Jane Doe', 'mail' => 'jane@example.com', 'grps' => ['user']],
    ];

    /** @var list<array{string, list<mixed>}> */
    public array $calls = [];

    /** @var bool what create/modify/delete return */
    public bool $modResult = true;

    public bool $loggedOff = false;

    /**
     * @param array<string, bool> $cando capabilities to enable or disable
     */
    public function __construct(array $cando = [])
    {
        $this->cando = array_merge($this->cando, $cando);
    }

    public function checkPass($user, $pass)
    {
        return isset($this->users[$user]) && $this->users[$user]['pass'] === $pass;
    }

    /**
     * @return array{name: string, mail: string, grps: string[]}|false
     */
    public function getUserData($user, $requireGroups = true)
    {
        if (!isset($this->users[$user])) return false;
        $data = $this->users[$user];
        unset($data['pass']);
        return $data;
    }

    /**
     * @param string[]|null $grps
     */
    public function createUser($user, $pass, $name, $mail, $grps = null)
    {
        $this->calls[] = ['create', [$user, $pass, $name, $mail]];
        return $this->modResult;
    }

    /**
     * @param array<string, mixed> $changes
     */
    public function modifyUser($user, $changes)
    {
        $this->calls[] = ['modify', [$user, $changes]];
        return $this->modResult;
    }

    /**
     * @param string[] $users
     */
    public function deleteUsers($users)
    {
        $this->calls[] = ['delete', [$users]];
        return $this->modResult ? count($users) : 0;
    }

    public function logOff(): void
    {
        $this->loggedOff = true;
    }
}
