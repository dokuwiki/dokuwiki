<?php

namespace dokuwiki\test\Action;

use dokuwiki\Extension\Event;
use dokuwiki\JWT;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

/**
 * Login, logout, registration, profile, password reset, tokens and the admin page
 *
 * Paths that send mail are not covered here.
 */
class UserActionsTest extends ActionTestCase
{
    public function setUp(): void
    {
        parent::setUp();
        global $conf;
        $conf['autopasswd'] = 0;
        $conf['profileconfirm'] = 0;
    }

    /**
     * @param array<string, string> $params
     */
    private function post(string $act, array $params = []): string
    {
        $defaults = ['id' => 'wiki:syntax', 'sectok' => getSecurityToken()];
        return $this->dispatch($act, array_merge($defaults, $params), 'POST');
    }

    public function testLoginShowsForm(): void
    {
        $this->assertSame('login', $this->dispatch('login'));
        $this->assertStringContainsString('id="dw__login"', $this->content());
    }

    public function testDeniedOffersLogin(): void
    {
        $this->assertSame('denied', $this->dispatch('show', ['id' => 'private:page']));

        $html = $this->content();
        $this->assertStringContainsString((string)p_locale_xhtml('denied'), $html);
        $this->assertStringContainsString('id="dw__login"', $html);
    }

    public function testDeniedWithoutLoginWhenLoggedIn(): void
    {
        $this->login();
        $this->dispatch('show', ['id' => 'private:page']);

        $html = $this->content();
        $this->assertStringContainsString((string)p_locale_xhtml('denied'), $html);
        $this->assertStringNotContainsString('id="dw__login"', $html);
    }

    public function testDeniedLoginFormMayBeReplaced(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('ACTION_DENIED_TPLCONTENT', 'BEFORE', null, function (Event $event) {
            echo 'custom login';
            $event->preventDefault();
        });
        $this->dispatch('show', ['id' => 'private:page']);

        $html = $this->content();
        $this->assertStringContainsString('custom login', $html);
        $this->assertStringNotContainsString('id="dw__login"', $html);
    }

    public function testLogout(): void
    {
        $this->login();

        $redirects = $this->redirects(fn() => $this->assertSame('login', $this->post('logout')));

        $this->assertSame([wl('wiki:syntax', ['do' => 'login'], true, '&')], $redirects);
        $this->assertTrue($this->authPlugin->loggedOff);
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        $this->assertStringContainsString('id="dw__login"', $this->content());
    }

    public function testLogoutKeepsForeignLock(): void
    {
        $this->login();
        io_saveFile(wikiLockFN('wiki:syntax'), "john\n");

        $this->post('logout');

        $this->assertTrue($this->authPlugin->loggedOff);
        $this->assertFileExists(wikiLockFN('wiki:syntax'));
    }

    public function testLogoutNeedsSecurityToken(): void
    {
        $this->login();

        $this->assertSame('show', $this->post('logout', ['sectok' => 'wrong']));
        $this->assertFalse($this->authPlugin->loggedOff);
        $this->assertSame('jane', $_SERVER['REMOTE_USER']);
    }

    public function testRegister(): void
    {
        $this->assertSame('login', $this->post('register', [
            'save' => '1',
            'login' => 'john',
            'fullname' => 'John Doe',
            'email' => 'john@example.com',
            'pass' => 'pw123',
            'passchk' => 'pw123',
        ]));
        $this->assertSame([['create', ['john', 'pw123', 'John Doe', 'john@example.com']]], $this->authPlugin->calls);
    }

    public function testRegisterShowsFormUntilSaved(): void
    {
        $this->assertSame('register', $this->dispatch('register'));
        $this->assertStringContainsString('id="dw__register"', $this->content());
        $this->assertSame([], $this->authPlugin->calls);
    }

    public function testProfileShowsForm(): void
    {
        $this->login();

        $this->assertSame('profile', $this->dispatch('profile'));
        $this->assertStringContainsString('<input type="hidden" name="do" value="profile" />', $this->content());
    }

    public function testProfileUpdate(): void
    {
        global $lang;
        $this->login();

        $this->assertSame('show', $this->post('profile', [
            'save' => '1',
            'fullname' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
        ]));
        $this->assertSame(
            [['modify', ['jane', ['name' => 'Jane Smith', 'mail' => 'jane.smith@example.com']]]],
            $this->authPlugin->calls
        );
        $this->assertSame([$lang['profchanged']], $this->messages);
    }

    public function testProfileDelete(): void
    {
        global $lang;
        $this->login();

        $this->assertSame('show', $this->post('profile_delete', ['delete' => '1', 'confirm_delete' => '1']));
        $this->assertSame([['delete', [['jane']]]], $this->authPlugin->calls);
        $this->assertTrue($this->authPlugin->loggedOff);
        $this->assertSame([$lang['profdeleted']], $this->messages);
    }

    public function testProfileDeleteNeedsConfirmation(): void
    {
        global $lang;
        $this->login();

        $this->assertSame('profile', $this->post('profile_delete', ['delete' => '1']));
        $this->assertSame([], $this->authPlugin->calls);
        $this->assertSame([$lang['profconfdeletemissing']], $this->messages);
    }

    public function testAuthTokenCreatesToken(): void
    {
        $this->login();

        $this->assertSame('profile', $this->dispatch('authtoken', ['sectok' => getSecurityToken()]));

        $token = JWT::validate(io_readFile(JWT::getStorageFile('jane')));
        $this->assertSame('jane', $token->getUser());
    }

    public function testResendPasswordShowsForm(): void
    {
        $this->assertSame('resendpwd', $this->dispatch('resendpwd'));
        $this->assertStringContainsString('id="dw__resendpwd"', $this->content());
        $this->assertSame([], $this->messages);
    }

    /**
     * Create a password reset token file for the given user
     */
    private function createResetToken(string $user, int $age = 0): string
    {
        $token = bin2hex(random_bytes(16));
        $file = $this->tokenFile($token);
        io_saveFile($file, $user);
        if ($age) touch($file, time() - $age);
        return $token;
    }

    private function tokenFile(string $token): string
    {
        global $conf;
        return $conf['cachedir'] . '/' . $token[0] . '/' . $token . '.pwauth';
    }

    public function testResendPasswordWithToken(): void
    {
        $token = $this->createResetToken('jane');

        $this->assertSame('login', $this->post('resendpwd', ['pwauth' => $token, 'pass' => 'new', 'passchk' => 'new']));
        $this->assertSame([['modify', ['jane', ['pass' => 'new']]]], $this->authPlugin->calls);
        $this->assertFileDoesNotExist($this->tokenFile($token));
    }

    public function testResendPasswordAsksForPassword(): void
    {
        $token = $this->createResetToken('jane');

        $this->assertSame('resendpwd', $this->dispatch('resendpwd', ['pwauth' => $token]));
        $this->assertSame([], $this->messages);
        $this->assertFileExists($this->tokenFile($token));
        $this->assertStringContainsString('pwauth=' . $token . '" method="post"', $this->content());
    }

    /**
     * @return array<string, array{array<string, string>, string, bool}>
     */
    public static function resendErrorProvider(): array
    {
        return [
            'passwords differ' => [['pass' => 'new', 'passchk' => 'other'], 'regbadpass', true],
            'backend fails' => [['pass' => 'new', 'passchk' => 'new', 'fail' => '1'], 'proffail', true],
        ];
    }

    /**
     * @param array<string, string> $params
     */
    #[DataProvider('resendErrorProvider')]
    public function testResendPasswordErrors(array $params, string $message, bool $keepsToken): void
    {
        global $lang;
        $token = $this->createResetToken('jane');
        $this->authPlugin->modResult = !isset($params['fail']);

        $this->assertSame('resendpwd', $this->post('resendpwd', array_merge(['pwauth' => $token], $params)));
        $this->assertSame([$lang[$message]], $this->messages);
        $this->assertSame($keepsToken, file_exists($this->tokenFile($token)));
    }

    public function testResendPasswordWithUnknownToken(): void
    {
        global $lang;

        $this->assertSame('resendpwd', $this->post('resendpwd', ['pwauth' => bin2hex(random_bytes(16))]));
        $this->assertSame([$lang['resendpwdbadauth']], $this->messages);
    }

    public function testResendPasswordWithExpiredToken(): void
    {
        global $lang;
        $token = $this->createResetToken('jane', 4 * 24 * 3600);

        $this->assertSame('resendpwd', $this->post('resendpwd', ['pwauth' => $token]));
        $this->assertSame([$lang['resendpwdbadauth']], $this->messages);
        $this->assertFileDoesNotExist($this->tokenFile($token));
    }

    public function testResendPasswordWithTokenOfDeletedUser(): void
    {
        global $lang;
        $token = $this->createResetToken('ghost');

        $this->assertSame('resendpwd', $this->post('resendpwd', ['pwauth' => $token, 'pass' => 'x', 'passchk' => 'x']));
        $this->assertSame([$lang['resendpwdnouser']], $this->messages);
        $this->assertSame([], $this->authPlugin->calls);
    }

    public function testResendPasswordRequestNeedsLogin(): void
    {
        global $lang;

        $this->assertSame('resendpwd', $this->post('resendpwd', ['save' => '1']));
        $this->assertSame([$lang['resendpwdmissing']], $this->messages);
    }

    public function testResendPasswordRequestForUnknownUser(): void
    {
        global $lang;

        $this->assertSame('resendpwd', $this->post('resendpwd', ['save' => '1', 'login' => 'ghost']));
        $this->assertSame([$lang['resendpwdnouser']], $this->messages);
    }

    /**
     * The admin plugin is cached in a static variable of plugin_getRequestAdminPlugin()
     */
    #[RunInSeparateProcess]
    public function testAdminRunsPlugin(): void
    {
        $this->login('admin');

        $this->assertSame('admin', $this->dispatch('admin', ['page' => 'acl', 'ns' => 'wiki']));
        $this->assertStringContainsString('id="acl_manager"', $this->content());
    }

    #[RunInSeparateProcess]
    public function testAdminPluginForAdminsOnly(): void
    {
        $this->login();

        $this->assertSame('admin', $this->dispatch('admin', ['page' => 'acl']));
        $this->assertSame(['For admins only'], $this->messages);
        $this->assertStringNotContainsString('id="acl_manager"', $this->content());
    }

    public function testDeniedFinishesEvent(): void
    {
        global $EVENT_HANDLER;
        $after = false;
        $EVENT_HANDLER->register_hook('ACTION_DENIED_TPLCONTENT', 'AFTER', null, function () use (&$after) {
            $after = true;
        });

        $this->dispatch('show', ['id' => 'private:page']);
        $this->content();
        $this->assertTrue($after);
    }

    public function testProfileMessagesAreSuccess(): void
    {
        $this->login();
        $this->post('profile', ['save' => '1', 'fullname' => 'Jane Smith', 'email' => 'jane@example.com']);
        $this->post('profile_delete', ['delete' => '1', 'confirm_delete' => '1']);

        $this->assertSame(['success', 'success'], $this->messageLevels);
    }

    public function testAuthTokenReplacesStoredToken(): void
    {
        $this->login();
        $file = JWT::getStorageFile('jane');
        $old = JWT::fromUser('jane')->getToken();
        // pretend the stored token is from yesterday
        $payload = base64_encode(json_encode(
            ['iss' => 'dokuwiki', 'sub' => 'jane', 'iat' => time() - 86400],
            JSON_THROW_ON_ERROR
        ));
        $header = explode('.', $old)[0];
        $signature = base64_encode(hash_hmac('sha256', "$header.$payload", auth_cookiesalt(false, true), true));
        io_saveFile($file, "$header.$payload.$signature");

        $this->dispatch('authtoken', ['sectok' => getSecurityToken()]);

        $this->assertGreaterThan(time() - 60, JWT::validate(io_readFile($file))->getIssued());
    }

    public function testAuthTokenWithBadSecurityTokenCreatesNothing(): void
    {
        $this->login();
        $file = JWT::getStorageFile('jane');
        if (file_exists($file)) unlink($file);

        $this->dispatch('authtoken', ['sectok' => 'wrong']);
        $this->assertFileDoesNotExist($file);
    }

    public function testAuthTokenIsCreated(): void
    {
        $this->login();
        $file = JWT::getStorageFile('jane');
        if (file_exists($file)) unlink($file);

        $this->dispatch('authtoken', ['sectok' => getSecurityToken()]);
        $this->assertFileExists($file);
    }

    public function testResendPasswordDisabledByLegacyOption(): void
    {
        global $conf;
        $conf['resendpasswd'] = 0;

        $this->assertSame('show', $this->dispatch('resendpwd'));
    }

    public function testResendPasswordTokenExpiresAfterThreeDays(): void
    {
        $valid = $this->createResetToken('jane', 3 * 24 * 3600 - 60);
        $expired = $this->createResetToken('jane', 3 * 24 * 3600 + 60);

        $this->assertSame('resendpwd', $this->dispatch('resendpwd', ['pwauth' => $valid]));
        $this->assertSame([], $this->messages);

        $this->assertSame('resendpwd', $this->dispatch('resendpwd', ['pwauth' => $expired]));
        $this->assertSame(['error'], $this->messageLevels);
        // the form asks for the login again
        $this->assertStringNotContainsString('pwauth=', $this->content());
    }

    public function testResendPasswordWithUnknownTokenAsksForLogin(): void
    {
        $this->post('resendpwd', ['pwauth' => bin2hex(random_bytes(16))]);

        $this->assertSame(['error'], $this->messageLevels);
        $this->assertStringNotContainsString('pwauth=', $this->content());
    }

    public function testResendPasswordErrorsAreErrors(): void
    {
        $this->post('resendpwd', ['save' => '1']);
        $this->post('resendpwd', ['save' => '1', 'login' => 'ghost']);
        $token = $this->createResetToken('jane');
        $this->post('resendpwd', ['pwauth' => $token, 'pass' => 'a', 'passchk' => 'b']);
        $this->authPlugin->modResult = false;
        $this->post('resendpwd', ['pwauth' => $token, 'pass' => 'a', 'passchk' => 'a']);
        $this->post('resendpwd', ['pwauth' => $this->createResetToken('ghost'), 'pass' => 'a', 'passchk' => 'a']);

        $this->assertSame(['error', 'error', 'error', 'error', 'error'], $this->messageLevels);
    }
}
