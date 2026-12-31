<?php

namespace dokuwiki\test\Auth;

use dokuwiki\Auth\UserDataCache;
use dokuwiki\test\mock\AuthUserDataPlugin;

/**
 * Tests for the cache of the user data
 */
class UserDataCacheTest extends \DokuWikiTest
{
    /** @var AuthUserDataPlugin the auth plugin for the tests */
    protected $auth;

    /** @var mixed the auth plugin before the test */
    protected $oldAuth;

    /** @inheritdoc */
    public function setUp(): void
    {
        global $auth;
        global $conf;
        parent::setUp();

        $this->oldAuth = $auth;
        $this->auth = new AuthUserDataPlugin();
        $this->auth->users['andi'] = ['name' => 'Andi', 'mail' => 'andi@example.com', 'grps' => ['user']];
        $auth = $this->auth;
        $conf['auth_security_timeout'] = 900;

        $this->newRequest();
        foreach (glob($conf['cachedir'] . '/*/*.userdata') as $file) {
            unlink($file);
        }

        // cache files must be newer than the config files
        foreach (getConfigFiles('main') as $file) {
            if (file_exists($file)) touch($file, time() - 86400);
        }
    }

    /** @inheritdoc */
    public function tearDown(): void
    {
        global $auth;
        $auth = $this->oldAuth;
        $this->newRequest();
        parent::tearDown();
    }

    /**
     * Empty the first level, as at the start of a new request
     *
     * @return void
     */
    protected function newRequest(): void
    {
        (new \ReflectionProperty(UserDataCache::class, 'instance'))->setValue(null, null);
    }

    /**
     * Get the cache file of a user for the auth plugin of the tests
     *
     * @param string $name the cleaned login name
     * @return string the path of the file
     */
    protected function getFile(string $name): string
    {
        return getCacheName('userdata:' . $name, '.userdata');
    }

    public function testPasswordHashIsNotKept()
    {
        $data = $this->auth->users['andi'];
        $this->auth->users['andi'] = ['pass' => 'secrethash'] + $data;

        $this->assertSame($data, UserDataCache::getInstance()->getUserData('andi'));
        $this->assertFileExists($this->getFile('andi'));
        $this->assertStringNotContainsString('secrethash', (string)file_get_contents($this->getFile('andi')));

        $this->newRequest();
        $this->assertSame($data, UserDataCache::getInstance()->getUserData('andi'));
        $this->assertSame(1, $this->auth->calls);
    }

    public function testFirstLevelHit()
    {
        $cache = UserDataCache::getInstance();
        $this->assertSame('Andi', $cache->getUserData('andi')['name']);
        $this->assertSame('Andi', $cache->getUserData('andi')['name']);
        $this->assertSame(1, $this->auth->calls);
    }

    public function testSecondLevelHit()
    {
        UserDataCache::getInstance()->getUserData('andi');
        $this->assertFileExists($this->getFile('andi'));

        $this->newRequest();
        $this->assertSame(['user'], UserDataCache::getInstance()->getUserData('andi')['grps']);
        $this->assertSame(1, $this->auth->calls);
    }

    public function testChangedAuthPluginEmptiesFirstLevel()
    {
        global $auth;

        $this->auth->useCache = false;
        UserDataCache::getInstance()->getUserData('andi');

        $auth = new AuthUserDataPlugin();
        $auth->useCache = false;
        $this->assertFalse(UserDataCache::getInstance()->getUserData('andi'));
        $this->assertSame(1, $auth->calls);
    }

    public function testGroupsFlag()
    {
        $cache = UserDataCache::getInstance();
        $this->assertArrayNotHasKey('grps', $cache->getUserData('andi', false));
        $this->assertSame(['user'], $cache->getUserData('andi')['grps']);
        $this->assertSame(2, $this->auth->calls);

        // an entry with groups also serves a request without groups, on both levels
        $this->assertSame(['user'], $cache->getUserData('andi', false)['grps']);
        $this->newRequest();
        $this->assertSame(['user'], UserDataCache::getInstance()->getUserData('andi', false)['grps']);
        $this->assertSame(2, $this->auth->calls);
    }

    public function testGroupsFromBackendThatIgnoresTheParameter()
    {
        $this->auth->skipGroups = false;

        UserDataCache::getInstance()->getUserData('andi', false);
        $this->assertSame(['user'], UserDataCache::getInstance()->getUserData('andi')['grps']);

        $this->newRequest();
        $this->assertSame(['user'], UserDataCache::getInstance()->getUserData('andi')['grps']);
        $this->assertSame(1, $this->auth->calls);
    }

    public function testGroupsFlagSecondLevel()
    {
        UserDataCache::getInstance()->getUserData('andi', false);

        $this->newRequest();
        $this->assertSame(['user'], UserDataCache::getInstance()->getUserData('andi')['grps']);
        $this->assertSame(2, $this->auth->calls);
    }

    public function testUnknownUser()
    {
        $this->assertFalse(UserDataCache::getInstance()->getUserData('nobody'));
        $this->assertFalse(UserDataCache::getInstance()->getUserData('nobody'));
        $this->assertSame(1, $this->auth->calls);

        $this->newRequest();
        $this->assertFalse(UserDataCache::getInstance()->getUserData('nobody'));
        $this->assertSame(1, $this->auth->calls);
    }

    public function testNoSecondLevel()
    {
        $this->auth->useCache = false;

        $cache = UserDataCache::getInstance();
        $cache->getUserData('andi');
        $cache->getUserData('andi');
        $this->assertSame(1, $this->auth->calls);
        $this->assertFileDoesNotExist($this->getFile('andi'));

        $this->newRequest();
        UserDataCache::getInstance()->getUserData('andi');
        $this->assertSame(2, $this->auth->calls);
    }

    public function testNoAuthPlugin()
    {
        global $auth;
        $auth = null;
        $this->assertFalse(UserDataCache::getInstance()->getUserData('andi'));
    }

    /**
     * Cases for a user change that must remove the cache entry
     *
     * @return array[] login, type of the change, parameters of the change, expected name after the change
     */
    public function provideUserChanges(): array
    {
        return [
            'create' => ['new', 'create', ['new', 'secret', 'New', 'new@example.com', ['user']], 'New'],
            'change' => ['andi', 'modify', ['andi', ['name' => 'Andreas']], 'Andreas'],
            'delete' => ['andi', 'delete', [['andi']], null],
        ];
    }

    /**
     * @dataProvider provideUserChanges
     */
    public function testRemoveAfterUserChange(string $login, string $type, array $params, ?string $name)
    {
        $cache = UserDataCache::getInstance();
        $cache->getUserData($login);

        $this->auth->triggerUserMod($type, $params);
        $this->assertFileDoesNotExist($this->getFile($login));

        $data = $cache->getUserData($login);
        $this->assertSame($name, $data === false ? null : $data['name']);
    }

    public function testRemoveAfterRename()
    {
        $cache = UserDataCache::getInstance();
        $cache->getUserData('andi');
        $this->assertFalse($cache->getUserData('andreas'));

        $this->auth->triggerUserMod('modify', ['andi', ['user' => 'andreas']]);
        $this->assertFileDoesNotExist($this->getFile('andi'));
        $this->assertFileDoesNotExist($this->getFile('andreas'));
        $this->assertFalse($cache->getUserData('andi'));
        $this->assertSame('Andi', $cache->getUserData('andreas')['name']);
    }

    public function testNoRemoveAfterFailedChange()
    {
        $cache = UserDataCache::getInstance();
        $cache->getUserData('andi');

        $this->auth->triggerUserMod('modify', ['nobody', ['name' => 'Nobody']]);
        $this->assertFileExists($this->getFile('andi'));
    }
}
