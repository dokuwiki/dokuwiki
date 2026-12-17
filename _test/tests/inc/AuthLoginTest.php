<?php

use dokuwiki\Extension\Event;
use dokuwiki\Input\Input;
use dokuwiki\JWT;
use dokuwiki\Logger;
use dokuwiki\test\mock\AuthRecordingPlugin;
use dokuwiki\test\mock\MessageCollector;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Login, cookie and session handling in inc/auth.php
 */
class AuthLoginTest extends DokuWikiTest
{
    use MessageCollector;

    private AuthRecordingPlugin $authPlugin;

    public function setUp(): void
    {
        parent::setUp();
        global $auth;

        $this->authPlugin = new AuthRecordingPlugin();
        $auth = $this->authPlugin;

        // tests before may have closed the session (send_redirect), auth_logoff() would reload it from storage
        if (session_status() === PHP_SESSION_NONE && !headers_sent()) session_start();

        unset($_SERVER['REMOTE_USER'], $_COOKIE[DOKU_COOKIE], $_SESSION[DOKU_COOKIE]);
        $_SERVER['REMOTE_ADDR'] = '192.168.10.20';
        $_SERVER['HTTP_USER_AGENT'] = 'TestBrowser/1.0';
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'en';
        $this->collectMessages();
    }

    /**
     * The wiki's session data
     *
     * @return array<string, mixed>
     */
    private function session(): array
    {
        /** @var array<string, mixed> $session */
        $session = $_SESSION[DOKU_COOKIE] ?? [];
        return $session;
    }

    /**
     * The auth part of the wiki's session data
     *
     * @return array<string, mixed>
     */
    private function authSession(): array
    {
        /** @var array<string, mixed> $auth */
        $auth = $this->session()['auth'] ?? [];
        return $auth;
    }

    /**
     * The password fingerprint auth_setCookie() stores in the session and auth_login() compares
     */
    private function sessionPass(string $encrypted): string
    {
        return sha1($encrypted);
    }

    /**
     * Put a login cookie for the given user and cleartext password into $_COOKIE
     */
    private function setLoginCookie(string $user, string $pass, bool $sticky = false): string
    {
        $encrypted = auth_encrypt($pass, auth_cookiesalt(!$sticky, true));
        $_COOKIE[DOKU_COOKIE] = base64_encode($user) . '|' . ((int)$sticky) . '|' . base64_encode($encrypted);
        return $encrypted;
    }

    public function testLoginWithoutAuthBackendFails(): void
    {
        global $auth;
        $auth = null;

        $this->assertFalse(auth_login('jane', 'secret'));
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
    }

    public function testLoginWithValidCredentials(): void
    {
        global $USERINFO;

        $this->assertTrue(auth_login('jane', 'secret'));

        $this->assertSame('jane', $_SERVER['REMOTE_USER']);
        $this->assertSame('Jane Doe', $USERINFO['name']);
        $this->assertSame(['user'], $USERINFO['grps']);

        $session = $this->authSession();
        $this->assertSame('jane', $session['user']);
        $this->assertSame(auth_browseruid(), $session['buid']);
        $this->assertSame($USERINFO, $session['info']);
        $this->assertEqualsWithDelta(time(), $session['time'], 5);
        // the session stores a hash of the encrypted password, never the password itself
        $this->assertIsString($session['pass']);
        $this->assertSame(40, strlen($session['pass']));
        $this->assertSame([], $this->messages);
    }

    public function testLoginWithWrongPasswordFails(): void
    {
        global $lang;
        $_SERVER['REMOTE_USER'] = 'jane';
        $_SESSION[DOKU_COOKIE] = ['auth' => ['user' => 'jane'], 'bc' => ['start' => 'start']];

        $this->assertFalse(auth_login('jane', 'wrong'));

        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        $this->assertArrayNotHasKey('user', $this->authSession());
        $this->assertArrayNotHasKey('bc', $this->session());
        $this->assertTrue($this->authPlugin->loggedOff);
        $this->assertSame([$lang['badlogin']], $this->messages);
    }

    public function testSilentLoginFailureShowsNoMessage(): void
    {
        $this->assertFalse(auth_login('jane', 'wrong', false, true));
        $this->assertSame([], $this->messages);
    }

    public function testLoginWithEmptyPasswordFails(): void
    {
        $this->authPlugin->users['nopass'] = ['pass' => '', 'name' => 'N', 'mail' => 'n@example.com', 'grps' => []];

        $this->assertFalse(auth_login('nopass', ''));
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
    }

    public function testLoginWithoutUserOrCookieLogsOffButKeepsBreadcrumbs(): void
    {
        $_SESSION[DOKU_COOKIE] = ['auth' => ['info' => ['name' => 'old']], 'bc' => ['start' => 'start']];

        $this->assertFalse(auth_login('', ''));

        $this->assertSame(['start' => 'start'], $this->session()['bc']);
        $this->assertArrayNotHasKey('info', $this->authSession());
        $this->assertTrue($this->authPlugin->loggedOff);
    }

    public function testCookieWithMatchingSessionSkipsPasswordCheck(): void
    {
        global $USERINFO;
        $encrypted = $this->setLoginCookie('jane', 'secret');
        $_SESSION[DOKU_COOKIE] = ['auth' => [
            'user' => 'jane',
            'pass' => $this->sessionPass($encrypted),
            'buid' => auth_browseruid(),
            'info' => ['name' => 'From Session', 'grps' => ['cached']],
            'time' => time(),
        ]];
        // the backend would reject the password now, so success must come from the session
        $this->authPlugin->users['jane']['pass'] = 'changed';

        $this->assertTrue(auth_login('', ''));
        $this->assertSame('jane', $_SERVER['REMOTE_USER']);
        $this->assertSame(['name' => 'From Session', 'grps' => ['cached']], $USERINFO);
    }

    /**
     * Session values that must make auth_login() distrust the session and recheck the password
     */
    /**
     * @return array<string, array{string, string|int}>
     */
    public static function provideUntrustedSessions(): array
    {
        return [
            'expired' => ['time', -1],
            'other browser' => ['buid', 'otherbrowser'],
            'other user' => ['user', 'john'],
            'other password' => ['pass', 'otherhash'],
        ];
    }

    #[DataProvider('provideUntrustedSessions')]
    public function testCookieWithUntrustedSessionRechecksPassword(string $key, string|int $value): void
    {
        global $conf;
        $encrypted = $this->setLoginCookie('jane', 'secret');
        $session = [
            'user' => 'jane',
            'pass' => $this->sessionPass($encrypted),
            'buid' => auth_browseruid(),
            'info' => ['name' => 'From Session'],
            'time' => time(),
        ];
        if ($key === 'time') $value = time() - $conf['auth_security_timeout'] - 10;
        $session[$key] = $value;
        $_SESSION[DOKU_COOKIE] = ['auth' => $session];

        // password in the cookie is still valid: login succeeds through the backend
        $this->assertTrue(auth_login('', ''));
        $this->assertSame('jane', $_SERVER['REMOTE_USER']);

        // password in the cookie is no longer valid: login fails without a message
        $_SESSION[DOKU_COOKIE] = ['auth' => $session];
        $this->authPlugin->users['jane']['pass'] = 'changed';
        $this->assertFalse(auth_login('', ''));
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        $this->assertSame([], $this->messages);
    }

    public function testCookieWithoutSessionRechecksPassword(): void
    {
        $this->setLoginCookie('jane', 'secret', true);

        $this->assertTrue(auth_login('', ''));
        $this->assertSame('jane', $_SERVER['REMOTE_USER']);
    }

    public function testCookieEncryptedWithOtherSecretIsRejected(): void
    {
        $encrypted = auth_encrypt('secret', 'another secret');
        $_COOKIE[DOKU_COOKIE] = base64_encode('jane') . '|0|' . base64_encode($encrypted);
        Logger::getInstance()->expect('BadDecryptionException');

        $this->assertFalse(auth_login('', ''));
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
    }

    public function testCookieRoundtrip(): void
    {
        $this->assertSame([null, null, null], auth_getCookie());

        $_COOKIE[DOKU_COOKIE] = base64_encode('jäne|x') . '|1|' . base64_encode("\x00binary|pass");
        $this->assertSame(['jäne|x', true, "\x00binary|pass"], auth_getCookie());

        $_COOKIE[DOKU_COOKIE] = base64_encode('jane') . '|0|';
        $this->assertSame(['jane', false, ''], auth_getCookie());
    }

    public function testSetCookieFillsSession(): void
    {
        global $USERINFO;

        $this->assertTrue(auth_setCookie('jane', 'encrypted', false));

        $this->assertSame('Jane Doe', $USERINFO['name']);
        $session = $this->authSession();
        $this->assertSame('jane', $session['user']);
        $this->assertSame($this->sessionPass('encrypted'), $session['pass']);
        $this->assertSame(auth_browseruid(), $session['buid']);
        $this->assertSame($USERINFO, $session['info']);
    }

    public function testSetCookieWithoutAuthBackendFails(): void
    {
        global $auth;
        $auth = null;

        $this->assertFalse(auth_setCookie('jane', 'encrypted', false));
        $this->assertArrayNotHasKey('auth', $this->session());
    }

    public function testLogoffClearsAuthData(): void
    {
        global $USERINFO;
        $_SERVER['REMOTE_USER'] = 'jane';
        $USERINFO = ['name' => 'Jane Doe'];
        $_COOKIE[DOKU_COOKIE] = 'something';
        $_SESSION[DOKU_COOKIE] = [
            'auth' => ['user' => 'jane', 'pass' => 'x', 'info' => [], 'buid' => 'b'],
            'bc' => ['start' => 'start'],
        ];

        auth_logoff();

        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        $this->assertNull($GLOBALS['USERINFO']);
        $this->assertSame(['buid' => 'b'], $this->authSession());
        $this->assertArrayNotHasKey('bc', $this->session());
        $this->assertTrue($this->authPlugin->loggedOff);
    }

    public function testLogoffWithoutAuthBackend(): void
    {
        global $auth;
        $auth = null;
        $_SERVER['REMOTE_USER'] = 'jane';
        $_SESSION[DOKU_COOKIE] = ['bc' => ['start' => 'start']];

        auth_logoff(true);

        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        $this->assertSame(['start' => 'start'], $this->session()['bc']);
    }

    public function testBrowserUidDependsOnBrowserAndNetwork(): void
    {
        $uid = auth_browseruid();
        $this->assertMatchesRegularExpression('/^[0-9a-f]{64}$/', $uid);

        // same /16 network: same uid
        $_SERVER['REMOTE_ADDR'] = '192.168.200.1';
        $this->assertSame($uid, auth_browseruid());

        // other network
        $_SERVER['REMOTE_ADDR'] = '10.0.0.1';
        $this->assertNotSame($uid, auth_browseruid());
        $_SERVER['REMOTE_ADDR'] = '192.168.10.20';

        // other browser or language
        $_SERVER['HTTP_USER_AGENT'] = 'OtherBrowser/2.0';
        $this->assertNotSame($uid, auth_browseruid());
        $_SERVER['HTTP_USER_AGENT'] = 'TestBrowser/1.0';
        $_SERVER['HTTP_ACCEPT_LANGUAGE'] = 'de';
        $this->assertNotSame($uid, auth_browseruid());
    }

    public function testBrowserUidUsesHalfOfIpv6Address(): void
    {
        $_SERVER['REMOTE_ADDR'] = '2001:db8:1:2::1';
        $uid = auth_browseruid();

        $_SERVER['REMOTE_ADDR'] = '2001:db8:1:2:ffff::99';
        $this->assertSame($uid, auth_browseruid());

        $_SERVER['REMOTE_ADDR'] = '2001:db8:1:3::1';
        $this->assertNotSame($uid, auth_browseruid());
    }

    public function testDecryptWithWrongSecretReturnsNull(): void
    {
        $ciphertext = auth_encrypt('data', 'secret');
        $this->assertSame('data', auth_decrypt($ciphertext, 'secret'));
        Logger::getInstance()->expect('BadDecryptionException');
        $this->assertNull(auth_decrypt($ciphertext, 'wrong'));
    }

    public function testTokenLoginWithDokuWikiTokenHeader(): void
    {
        global $USERINFO;
        $token = JWT::fromUser('jane')->getToken();
        $_SERVER['HTTP_X_DOKUWIKI_TOKEN'] = $token;

        $this->assertTrue(auth_tokenlogin());

        $this->assertSame('jane', $_SERVER['REMOTE_USER']);
        $this->assertSame('Jane Doe', $USERINFO['name']);
        $this->assertSame('jane', $this->authSession()['user']);
        $this->assertSame($token, $this->authSession()['token']);
    }

    public function testTokenLoginIgnoresOtherAuthorizationTypes(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Basic ' . base64_encode('jane:secret');

        $this->assertFalse(auth_tokenlogin());
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        $this->assertSame([], $this->messages);
    }

    public function testTokenLoginWithInvalidToken(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer invalid';

        $this->assertFalse(auth_tokenlogin());
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        $this->assertSame(['Invalid JWT signature'], $this->messages);
    }

    public function testTokenLoginForUnknownUser(): void
    {
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . JWT::fromUser('ghost')->getToken();

        $this->assertFalse(auth_tokenlogin());
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
    }

    public function testTokenLoginWithoutAuthBackend(): void
    {
        global $auth;
        $auth = null;
        $_SERVER['HTTP_AUTHORIZATION'] = 'Bearer ' . JWT::fromUser('jane')->getToken();

        $this->assertFalse(auth_tokenlogin());
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
    }

    /**
     * Run auth_setup() with the given request and the authplain backend from the test config
     *
     * @param array<string, string> $request
     * @param array<string, string> $server
     */
    private function runSetup(array $request = [], array $server = []): bool
    {
        global $INPUT, $auth;
        $auth = null;
        $_REQUEST = $request;
        $_POST = $request;
        foreach ($server as $key => $value) $_SERVER[$key] = $value;
        $INPUT = new Input();
        return auth_setup();
    }

    public function testSetupWithoutAclDoesNothing(): void
    {
        global $conf, $auth;
        $conf['useacl'] = 0;
        $_SERVER['REMOTE_USER'] = '';

        $this->assertFalse($this->runSetup(['u' => 'testuser', 'p' => 'testpass']));
        $this->assertNull($auth);
        // an empty REMOTE_USER is removed even without ACL
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
    }

    public function testSetupWithUnknownBackendFails(): void
    {
        global $conf, $lang, $auth;
        $conf['authtype'] = 'doesnotexist';

        $this->assertFalse($this->runSetup());
        $this->assertNull($auth);
        $this->assertSame([$lang['authtempfail']], $this->messages);
    }

    public function testSetupLogsInWithRequestCredentials(): void
    {
        global $auth, $AUTH_ACL, $INPUT;

        $this->assertTrue($this->runSetup(['u' => 'testuser', 'p' => 'testpass']));

        $this->assertInstanceOf(auth_plugin_authplain::class, $auth);
        $this->assertSame('testuser', $_SERVER['REMOTE_USER']);
        $this->assertFalse($INPUT->bool('http_credentials'));
        $this->assertContains("*\t@ALL        8", $AUTH_ACL);
        // %USER% lines are resolved for the logged in user
        $this->assertContains("users:testuser:*\ttestuser       16", $AUTH_ACL);
    }

    public function testSetupStripsControlCharsFromCredentials(): void
    {
        global $INPUT;

        $this->assertTrue($this->runSetup(['u' => "test\x01user", 'p' => "test\x00pass"]));

        $this->assertSame('testuser', $INPUT->str('u'));
        $this->assertSame('testuser', $_SERVER['REMOTE_USER']);
    }

    public function testSetupLogsInWithBasicAuthHeader(): void
    {
        global $INPUT;

        $this->assertTrue($this->runSetup([], ['HTTP_AUTHORIZATION' => 'Basic ' . base64_encode('testuser:testpass')]));

        $this->assertSame('testuser', $_SERVER['REMOTE_USER']);
        $this->assertTrue($INPUT->bool('http_credentials'));
    }

    public function testSetupReadsBasicAuthFromRedirectHeader(): void
    {
        $server = ['REDIRECT_HTTP_AUTHORIZATION' => 'Basic ' . base64_encode('testuser:testpass')];

        $this->assertTrue($this->runSetup([], $server));
        $this->assertSame('testuser', $_SERVER['REMOTE_USER']);
    }

    public function testSetupFailedBasicAuthIsSilent(): void
    {
        $this->assertTrue($this->runSetup([], ['HTTP_AUTHORIZATION' => 'Basic ' . base64_encode('testuser:wrong')]));

        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        $this->assertSame([], $this->messages);
    }

    public function testSetupPrefersRequestCredentialsOverBasicAuth(): void
    {
        global $lang;
        $server = ['HTTP_AUTHORIZATION' => 'Basic ' . base64_encode('testuser:testpass')];

        $this->assertTrue($this->runSetup(['u' => 'testuser', 'p' => 'wrong'], $server));

        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        $this->assertSame([$lang['badlogin']], $this->messages);
    }

    public function testSetupIgnoresRememberMeWhenDisabled(): void
    {
        global $conf, $INPUT;
        $conf['rememberme'] = 0;

        $this->assertTrue($this->runSetup(['u' => 'testuser', 'p' => 'testpass', 'r' => '1']));
        $this->assertFalse($INPUT->bool('r'));
    }

    public function testSetupLogsInWithToken(): void
    {
        $token = JWT::fromUser('testuser')->getToken();

        $server = ['HTTP_AUTHORIZATION' => 'Bearer ' . $token];

        $this->assertTrue($this->runSetup(['u' => 'testuser', 'p' => 'wrong'], $server));

        $this->assertSame('testuser', $_SERVER['REMOTE_USER']);
        $this->assertSame([], $this->messages);
    }

    public function testSetupLoginCheckEventCanReplaceLogin(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('AUTH_LOGIN_CHECK', 'BEFORE', null, function (Event $event) {
            /** @var array{user: string, password: string} $data */
            $data = $event->data;
            $this->assertSame('testuser', $data['user']);
            $this->assertSame('testpass', $data['password']);
            $event->preventDefault();
            $event->result = false;
        });

        $this->assertTrue($this->runSetup(['u' => 'testuser', 'p' => 'testpass']));
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
    }
}
