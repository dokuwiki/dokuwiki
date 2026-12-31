<?php

namespace dokuwiki\test\Auth;

use dokuwiki\Auth\User;
use dokuwiki\Auth\UserDataCache;
use dokuwiki\test\mock\AuthUserDataPlugin;

/**
 * Tests for the user data object
 */
class UserTest extends \DokuWikiTest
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
        $this->auth->users['andi'] = ['name' => 'Andi', 'mail' => 'andi@example.com', 'grps' => ['user'], 'x' => 1];
        $auth = $this->auth;

        (new \ReflectionProperty(UserDataCache::class, 'instance'))->setValue(null, null);
        foreach (glob($conf['cachedir'] . '/*/*.userdata') as $file) {
            unlink($file);
        }
    }

    /** @inheritdoc */
    public function tearDown(): void
    {
        global $auth;
        $auth = $this->oldAuth;
        (new \ReflectionProperty(UserDataCache::class, 'instance'))->setValue(null, null);
        parent::tearDown();
    }

    public function testLoad()
    {
        $user = User::load(' andi ');
        $this->assertSame('andi', $user->getLogin());
        $this->assertSame('Andi', $user->getFullName());
        $this->assertSame('andi@example.com', $user->getMail());
        $this->assertSame(['user'], $user->getGroups());
        $this->assertSame(1, $user->getData()['x']);
    }

    public function testLoadUnknownUser()
    {
        $this->assertNull(User::load('nobody'));

        $this->auth->users['empty'] = [];
        $this->assertNull(User::load('empty'));
    }

    public function testLoadWithoutAuthPlugin()
    {
        global $auth;
        $auth = null;
        $this->assertNull(User::load('andi'));
    }

    public function testMissingFields()
    {
        $this->auth->users['bare'] = ['x' => 1];
        $user = User::load('bare');
        $this->assertSame('', $user->getFullName());
        $this->assertSame('', $user->getMail());
        $this->assertSame([], $user->getGroups());
    }

    public function testGroupsLoadedLater()
    {
        $user = User::load('andi', false);
        $this->assertArrayNotHasKey('grps', $user->getData());
        $this->assertSame(1, $this->auth->calls);

        $this->assertSame(['user'], $user->getGroups());
        $this->assertSame(['user'], $user->getData()['grps']);
        $this->assertSame(2, $this->auth->calls);
    }

    public function testCleanLogin()
    {
        global $auth;

        $this->assertSame('Andi', User::cleanLogin(' Andi '));

        $this->auth->caseSensitive = false;
        $this->assertSame('andi', User::cleanLogin(' Andi '));

        $auth = null;
        $this->assertSame('Andi', User::cleanLogin('Andi'));
    }

    public function testCaseInsensitiveBackend()
    {
        $this->auth->caseSensitive = false;

        $this->assertSame('andi', User::load('Andi')->getLogin());
        $this->assertSame('Andi', User::load('ANDI')->getFullName());
        $this->assertSame(1, $this->auth->calls);
    }

    public function testCaseSensitiveBackend()
    {
        $this->auth->users['Andi'] = ['name' => 'Other', 'mail' => 'other@example.com', 'grps' => []];

        $this->assertSame('Other', User::load('Andi')->getFullName());
        $this->assertSame('Andi', User::load('andi')->getFullName());
        $this->assertSame(2, $this->auth->calls);
    }

    public function testRemoveAfterChangeWithOtherSpelling()
    {
        $this->auth->caseSensitive = false;
        User::load('andi');

        $this->auth->triggerUserMod('modify', ['ANDI', ['name' => 'Andreas']]);
        $this->assertSame('Andreas', User::load('andi')->getFullName());
    }
}
