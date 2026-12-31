<?php

namespace dokuwiki\test\Auth;

use dokuwiki\Auth\AuthManager;
use dokuwiki\Auth\Token;
use dokuwiki\Auth\TokenStore;
use dokuwiki\Session;

/**
 * Tests for the login flow
 */
class AuthManagerTest extends \DokuWikiTest
{
    /** @var AuthManager */
    protected $manager;

    /** @var TokenStore */
    protected $store;

    /** @var mixed the auth plugin before the test */
    protected $oldAuth;

    /** @inheritdoc */
    public function setUp(): void
    {
        global $auth;
        global $conf;
        parent::setUp();

        $this->oldAuth = $auth;
        io_rmdir($conf['userdir'], true);
        io_mkdir_p($conf['userdir']);
        Session::getInstance()->set('auth', null);

        (new \ReflectionProperty(AuthManager::class, 'instance'))->setValue(null, null);
        $this->manager = AuthManager::getInstance();
        $this->store = new TokenStore();
    }

    /** @inheritdoc */
    public function tearDown(): void
    {
        global $auth;
        global $INPUT;
        $auth = $this->oldAuth;
        $INPUT->remove('u');
        $INPUT->remove('p');
        unset($_SERVER['REMOTE_USER'], $_SERVER['HTTP_AUTHORIZATION'], $_COOKIE[DOKU_LOGIN_COOKIE]);
        parent::tearDown();
    }

    /**
     * Use an auth plugin with an external login
     *
     * @param bool|null $result the result of trustExternal(), true logs in the user "external"
     * @return object the auth plugin
     */
    protected function useExternalAuth($result)
    {
        global $auth;
        $auth = new class ($result) extends \auth_plugin_authplain {
            public $loggedOff = false;

            public function __construct(public $result)
            {
                parent::__construct();
                $this->cando['external'] = true;
            }

            public function trustExternal($user, $pass, $sticky = false)
            {
                if ($this->result) $_SERVER['REMOTE_USER'] = 'external';
                return $this->result;
            }

            public function logOff()
            {
                $this->loggedOff = true;
            }
        };
        return $auth;
    }

    /**
     * @return array[]
     */
    public function provideApiToken()
    {
        return [
            'API token' => [Token::TYPE_API, [], AuthManager::METHOD_API],
            'expired API token' => [Token::TYPE_API, ['expires' => time() - 1], AuthManager::METHOD_NONE],
            'browser token' => [Token::TYPE_BROWSER, [], AuthManager::METHOD_NONE],
        ];
    }

    /**
     * @dataProvider provideApiToken
     * @param string $type the type of the token
     * @param array $data the fields of the token file
     * @param string $method the expected login method
     */
    public function testApiToken($type, $data, $method)
    {
        $token = $this->store->create('testuser', $type, $data);
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . $token->toJWT();

        $this->assertSame($method === AuthManager::METHOD_API, $this->manager->loginWithApiToken());
        $this->assertSame($method, $this->manager->getLoginMethod());
    }

    /**
     * @return array[]
     */
    public function provideLoginCookie()
    {
        return [
            'used token' => [[], 60, true],
            'unused token' => [[], Token::INACTIVE_LIMIT + 60, false],
            'unused sticky token' => [
                ['sticky' => true, 'expires' => time() + Token::STICKY_LIFETIME],
                Token::INACTIVE_LIMIT + 60,
                true,
            ],
            'expired sticky token' => [['sticky' => true, 'expires' => time() - 60], 60, false],
            'revoked token' => [[], null, false],
        ];
    }

    /**
     * @dataProvider provideLoginCookie
     * @param array $data the fields of the token file
     * @param int|null $age seconds since the last use, null for a revoked token
     * @param bool $valid
     */
    public function testLoginCookie($data, $age, $valid)
    {
        $token = $this->store->create('testuser', Token::TYPE_BROWSER, $data);
        $file = $this->callInaccessibleMethod($this->store, 'getTokenFile', ['testuser', $token->getId()]);
        if ($age === null) {
            $this->store->delete($token);
        } else {
            touch($file, time() - $age);
        }
        $_COOKIE[DOKU_LOGIN_COOKIE] = $token->toJWT();

        $this->assertSame($valid, $this->callInaccessibleMethod($this->manager, 'loginWithCookie', []));
        $this->assertSame($valid ? 'testuser' : '', $this->manager->getUser());
        $this->assertSame($valid ? $token->getId() : null, $this->manager->getToken()?->getId());
    }

    public function testApiTokenInLoginCookie()
    {
        $_COOKIE[DOKU_LOGIN_COOKIE] = $this->store->create('testuser', Token::TYPE_API)->toJWT();

        $this->assertFalse($this->callInaccessibleMethod($this->manager, 'loginWithCookie', []));
    }

    public function testCredentials()
    {
        $this->assertTrue($this->manager->loginWithCredentials(' testuser', 'testpass', true));
        $this->assertSame(AuthManager::METHOD_BROWSER, $this->manager->getLoginMethod());

        $tokens = $this->store->listTokens('testuser');
        $this->assertCount(1, $tokens);
        $this->assertSame($tokens[0]->getId(), $this->manager->getToken()->getId());
        $this->assertTrue($tokens[0]->isSticky());
        $this->assertEqualsWithDelta(time() + Token::STICKY_LIFETIME, $tokens[0]->getExpires(), 5);
    }

    public function testWrongCredentials()
    {
        $_SERVER['REMOTE_USER'] = 'testuser';

        $this->assertFalse($this->manager->loginWithCredentials('testuser', 'wrong', false, true));
        $this->assertSame(AuthManager::METHOD_NONE, $this->manager->getLoginMethod());
        $this->assertCount(0, $this->store->listTokens('testuser'));
    }

    public function testCredentialsKeepToken()
    {
        $this->manager->loginWithCredentials('testuser', 'testpass');
        $token = $this->manager->getToken();
        $_COOKIE[DOKU_LOGIN_COOKIE] = $token->toJWT();

        $this->assertTrue($this->manager->loginWithCredentials('testuser', 'testpass'));
        $this->assertSame($token->getId(), $this->manager->getToken()->getId());
        $this->assertCount(1, $this->store->listTokens('testuser'));
    }

    public function testCredentialsWithoutToken()
    {
        $this->assertTrue($this->manager->loginWithCredentials('testuser', 'testpass', false, false, false));
        $this->assertSame(AuthManager::METHOD_CREDENTIALS, $this->manager->getLoginMethod());
        $this->assertNull($this->manager->getToken());
        $this->assertCount(0, $this->store->listTokens('testuser'));
    }

    public function testLoginCheckDataWithoutIssueToken()
    {
        $data = ['user' => 'testuser', 'password' => 'testpass', 'sticky' => false, 'silent' => true];

        $this->assertTrue($this->manager->handleLoginCheck($data));
        $this->assertCount(1, $this->store->listTokens('testuser'));
    }

    public function testLoginUser()
    {
        $this->assertTrue($this->manager->loginUser('testuser', false, ['foo' => 'bar']));
        $this->assertSame('bar', $this->manager->getToken()->getPluginData('foo'));

        $this->assertFalse($this->manager->loginUser('unknown'));
        $this->assertCount(0, $this->store->listTokens('unknown'));
    }

    /**
     * @return array[]
     */
    public function provideLoginOrder()
    {
        return [
            'API token before external login' => [true, true, 'testuser', AuthManager::METHOD_API],
            'external login before login cookie' => [true, false, 'external', AuthManager::METHOD_EXTERNAL],
            'external rejection' => [false, false, '', AuthManager::METHOD_NONE],
            'login cookie after no external result' => [null, false, 'testuser', AuthManager::METHOD_BROWSER],
        ];
    }

    /**
     * @dataProvider provideLoginOrder
     * @param bool|null $external the result of trustExternal()
     * @param bool $apiToken true to send an API token
     * @param string $user the expected user
     * @param string $method the expected login method
     */
    public function testLoginOrder($external, $apiToken, $user, $method)
    {
        $this->useExternalAuth($external);
        $_COOKIE[DOKU_LOGIN_COOKIE] = $this->store->create('testuser', Token::TYPE_BROWSER)->toJWT();
        if ($apiToken) {
            $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . $this->store->create('testuser', Token::TYPE_API)->toJWT();
        }

        $this->callInaccessibleMethod($this->manager, 'loginFromRequest', []);
        $this->assertSame($user, $this->manager->getUser());
        $this->assertSame($method, $this->manager->getLoginMethod());
    }

    public function testLogout()
    {
        $plugin = $this->useExternalAuth(null);
        $this->manager->loginUser('testuser');
        $_COOKIE[DOKU_LOGIN_COOKIE] = $this->manager->getToken()->toJWT();
        $other = $this->store->create('testuser', Token::TYPE_BROWSER);

        $this->manager->logout();
        $this->assertSame('', $this->manager->getUser());
        $this->assertSame([$other->getId()], array_map(fn($token) => $token->getId(), $this->store->listTokens('testuser')));
        $this->assertArrayNotHasKey('user', Session::getInstance()->get('auth'));
        $this->assertTrue($plugin->loggedOff);
    }

    public function testLogoutOfExternalLogin()
    {
        $plugin = $this->useExternalAuth(true);
        $_SERVER['REMOTE_USER'] = 'external';
        Session::getInstance()->set('auth', ['user' => 'external', 'own' => 1]);

        $this->manager->logout();
        $this->assertSame('', $this->manager->getUser());
        $this->assertSame(['own' => 1], Session::getInstance()->get('auth'));
        $this->assertTrue($plugin->loggedOff);
    }

    public function testSessionCopy()
    {
        $this->manager->loginUser('testuser');
        $copy = Session::getInstance()->get('auth');
        $this->assertSame('testuser', $copy['user']);
        $this->assertSame('nope', $copy['pass']);
        $this->assertSame('Arthur Dent', $copy['info']['name']);
        $this->assertSame(auth_browseruid(), $copy['buid']);
        $this->assertEqualsWithDelta(time(), $copy['time'], 5);

        $this->callInaccessibleMethod($this->manager, 'loginWithCookie', []);
        $this->assertArrayNotHasKey('user', Session::getInstance()->get('auth'));
    }

    /**
     * @return array[]
     */
    public function provideSessionCopyOfApiToken()
    {
        return [
            'no login in the session' => [[], ['user' => 'testuser']],
            'browser login in the session' => [['user' => 'other', 'buid' => 'x'], ['user' => 'other', 'buid' => 'x']],
        ];
    }

    /**
     * @dataProvider provideSessionCopyOfApiToken
     * @param array $before the login data in the session before the request
     * @param array $expected the user and the browser ID after the request
     */
    public function testSessionCopyOfApiToken($before, $expected)
    {
        Session::getInstance()->set('auth', $before);
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . $this->store->create('testuser', Token::TYPE_API)->toJWT();

        $this->manager->loginWithApiToken();
        $copy = Session::getInstance()->get('auth');
        $this->assertSame($expected, array_intersect_key($copy, ['user' => 1, 'buid' => 1]));
        $this->assertArrayNotHasKey('time', $copy);
    }

    public function testPasswordChange()
    {
        global $auth;
        $this->manager->loginUser('testuser');
        $current = $this->manager->getToken();
        $this->store->create('testuser', Token::TYPE_BROWSER);
        $api = $this->store->create('testuser', Token::TYPE_API);

        $auth->triggerUserMod('modify', ['testuser', ['pass' => 'newpass']]);
        $ids = array_map(fn($token) => $token->getId(), $this->store->listTokens('testuser'));
        $this->assertEqualsCanonicalizing([$current->getId(), $api->getId()], $ids);
    }
}
