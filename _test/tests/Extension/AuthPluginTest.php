<?php

namespace dokuwiki\test\Extension;

use dokuwiki\test\mock\AuthPlugin;
use dokuwiki\test\mock\MessageCollector;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Default implementations of the auth plugin base class
 */
class AuthPluginTest extends \DokuWikiTest
{
    use MessageCollector;

    private string $purgeFile;

    public function setUp(): void
    {
        parent::setUp();
        global $conf;
        $this->collectMessages();
        $this->purgeFile = $conf['cachedir'] . '/sessionpurge';
    }

    public function tearDown(): void
    {
        global $conf;
        unset($_SESSION[DOKU_COOKIE]);
        if (file_exists($this->purgeFile)) unlink($this->purgeFile);
        touch($conf['cachedir']);
        parent::tearDown();
    }

    /**
     * @return array<string, array{string, bool}>
     */
    public static function provideUserModCapabilities(): array
    {
        return [
            'login' => ['modLogin', true],
            'groups' => ['modGroups', true],
            'mail' => ['modMail', true],
            'nothing' => ['external', false],
        ];
    }

    #[DataProvider('provideUserModCapabilities')]
    public function testUserModNeedsOneModification(string $capability, bool $expected): void
    {
        $auth = $this->authWith([$capability => true]);

        $this->assertSame($expected, $auth->canDo('UserMod'));
    }

    public function testGetUserDataComplainsWithoutBackend(): void
    {
        $this->assertFalse((new AuthPlugin())->getUserData('jane'));
        $this->assertSame(['no valid authorisation system in use'], $this->messages);
    }

    public function testGetUserDataIsSilentForExternalAuth(): void
    {
        $this->assertFalse($this->authWith(['external' => true])->getUserData('jane'));
        $this->assertSame([], $this->messages);
    }

    public function testRetrieveUsersIsNotSupported(): void
    {
        $this->assertSame([], (new AuthPlugin())->retrieveUsers());
        $this->assertSame(['authorisation method does not support mass retrieval of user data'], $this->messages);
    }

    public function testSessionCacheIsValidUntilPurged(): void
    {
        global $conf;
        // the cache directory itself is older than any session
        touch($conf['cachedir'], 1000);
        touch($this->purgeFile, 5000);
        $auth = new AuthPlugin();

        $_SESSION[DOKU_COOKIE] = ['auth' => ['time' => 5000]];
        $this->assertTrue($auth->useSessionCache('jane'));

        $_SESSION[DOKU_COOKIE] = ['auth' => ['time' => 4999]];
        $this->assertFalse($auth->useSessionCache('jane'));
    }

    /**
     * @param array<string, bool> $cando
     */
    private function authWith(array $cando): AuthPlugin
    {
        return new class ($cando) extends AuthPlugin {
            /**
             * @param array<string, bool> $cando
             */
            public function __construct(array $cando)
            {
                $this->cando = array_merge($this->cando, $cando);
            }
        };
    }
}
