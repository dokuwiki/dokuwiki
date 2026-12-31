<?php

namespace dokuwiki\test\Auth;

use dokuwiki\Auth\JWT;
use dokuwiki\Auth\Token;
use dokuwiki\Auth\TokenStore;

/**
 * Tests for the token storage
 */
class TokenStoreTest extends \DokuWikiTest
{
    /** @var TokenStore */
    protected $store;

    /** @inheritdoc */
    public function setUp(): void
    {
        global $conf;
        parent::setUp();
        io_rmdir($conf['userdir'], true);
        io_mkdir_p($conf['userdir']);
        $this->store = new TokenStore();
    }

    public function testCreate()
    {
        $token = $this->store->create('testuser', Token::TYPE_API, ['label' => 'my client']);
        $loaded = $this->store->fromJWT($token->toJWT(), Token::TYPE_API);

        $this->assertSame($token->getId(), $loaded->getId());
        $this->assertSame('my client', $loaded->getLabel());
        $this->assertStringEndsWith($loaded->getEnding(), $token->toJWT());
    }

    public function testEmptyTokenFile()
    {
        $token = $this->store->create('testuser', Token::TYPE_API);
        file_put_contents($this->getTokenFile($token), '');

        $this->assertNull($this->store->fromJWT($token->toJWT(), Token::TYPE_API));
    }

    public function testRevoked()
    {
        $token = $this->store->create('testuser', Token::TYPE_API);
        $this->store->delete($token);

        $this->assertNull($this->store->fromJWT($token->toJWT(), Token::TYPE_API));
    }

    public function testExpired()
    {
        $token = $this->store->create('testuser', Token::TYPE_API, ['expires' => time() - 1]);

        $this->assertNull($this->store->fromJWT($token->toJWT(), Token::TYPE_API));
    }

    public function testWrongType()
    {
        $token = $this->store->create('testuser', Token::TYPE_BROWSER);

        $this->expectExceptionMessage('Unsupported JWT type');
        $this->store->fromJWT($token->toJWT(), Token::TYPE_API);
    }

    /**
     * @return array[]
     */
    public function provideLastUse()
    {
        return [
            'recent use' => [Token::TYPE_API, TokenStore::TOUCH_INTERVAL - 60, false],
            'old use' => [Token::TYPE_API, TokenStore::TOUCH_INTERVAL + 60, true],
            'expired token' => [Token::TYPE_BROWSER, Token::INACTIVE_LIMIT + 60, false],
        ];
    }

    /**
     * @dataProvider provideLastUse
     */
    public function testLastUse($type, $age, $updated)
    {
        $token = $this->store->create('testuser', $type);
        $file = $this->getTokenFile($token);
        $lastUse = time() - $age;
        touch($file, $lastUse);

        $this->store->fromJWT($token->toJWT(), $type);
        clearstatcache();
        $this->assertSame($updated, filemtime($file) > $lastUse);
    }

    public function testBrowserTokenLimit()
    {
        for ($i = 0; $i < TokenStore::BROWSER_LIMIT; $i++) {
            $token = $this->store->create('testuser', Token::TYPE_BROWSER);
        }
        touch($this->getTokenFile($token), time() - 3600);
        $api = $this->store->create('testuser', Token::TYPE_API);
        touch($this->getTokenFile($api), time() - 7200);

        $this->store->create('testuser', Token::TYPE_BROWSER);
        $ids = array_map(fn($token) => $token->getId(), $this->store->listTokens('testuser'));
        $this->assertCount(TokenStore::BROWSER_LIMIT + 1, $ids);
        $this->assertNotContains($token->getId(), $ids);
        $this->assertContains($api->getId(), $ids);
    }

    public function testPluginData()
    {
        $token = $this->store->create('testuser', Token::TYPE_API);

        $token->setPluginData('foo', ['a' => 1]);
        $this->assertSame(['a' => 1], $token->getPluginData('foo'));
        $this->assertSame(['a' => 1], $this->store->load('testuser', $token->getId())->getPluginData('foo'));

        $token->setPluginData('foo', null);
        $this->assertNull($this->store->load('testuser', $token->getId())->getPluginData('foo'));
    }

    public function testImportLegacyTokens()
    {
        global $conf;
        $jwt = JWT::encode(['sub' => 'testuser', 'iat' => 1000]);
        io_saveFile($conf['metadir'] . '/jwt/a/valid.token', $jwt);
        io_saveFile($conf['metadir'] . '/jwt/b/invalid.token', 'invalid');

        $this->assertTrue($this->store->importLegacyTokens());
        $token = $this->store->fromJWT($jwt, Token::TYPE_API);
        $this->assertSame(1000, $token->getCreated());
        $this->assertStringEndsWith($token->getEnding(), $jwt);
        $this->assertFalse($this->store->importLegacyTokens());
    }

    /**
     * @return array[]
     */
    public function provideUserMods()
    {
        return [
            'delete' => ['delete', [['testuser']], 0],
            'rename' => ['modify', ['testuser', ['user' => 'newuser']], 0],
            'other change' => ['modify', ['testuser', ['name' => 'New Name']], 1],
        ];
    }

    /**
     * @dataProvider provideUserMods
     */
    public function testUserMod($type, $params, $remaining)
    {
        global $auth;
        $this->store->create('testuser', Token::TYPE_API);
        $this->callInaccessibleMethod($auth, 'cleanupUserMod', [$type, $params]);
        $this->assertCount($remaining, $this->store->listTokens('testuser'));
    }

    public function testCleanup()
    {
        $this->store->create('expired', Token::TYPE_BROWSER, ['sticky' => true, 'expires' => time() - 1]);
        $this->store->create('valid', Token::TYPE_API);

        $this->store->cleanup();

        $this->assertDirectoryDoesNotExist($this->store->getUserDir('expired'));
        $this->assertCount(1, $this->store->listTokens('valid'));
    }

    public function testCleanupWithoutUserFile()
    {
        $this->store->create('testuser', Token::TYPE_API);
        unlink($this->store->getUserDir('testuser') . '/user');

        $this->store->cleanup();

        $this->assertCount(1, $this->store->listTokens('testuser'));
    }

    /**
     * Get the token file of a token
     *
     * @param Token $token
     * @return string
     */
    protected function getTokenFile($token)
    {
        return $this->callInaccessibleMethod($this->store, 'getTokenFile', [$token->getUser(), $token->getId()]);
    }
}
