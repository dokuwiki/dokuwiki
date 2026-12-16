<?php

use dokuwiki\Input\Input;
use dokuwiki\test\mock\AuthRecordingPlugin;
use dokuwiki\test\mock\MessageCollector;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Registration, profile changes and password reset in inc/auth.php
 *
 * Paths that send mail are not covered here.
 */
class AuthProfileTest extends DokuWikiTest
{
    use MessageCollector;

    private AuthRecordingPlugin $authPlugin;

    public function setUp(): void
    {
        parent::setUp();
        global $auth, $conf;

        $this->authPlugin = new AuthRecordingPlugin([
            'addUser' => true,
            'delUser' => true,
            'modPass' => true,
            'modName' => true,
            'modMail' => true,
        ]);
        $auth = $this->authPlugin;
        $conf['autopasswd'] = 0;
        $conf['profileconfirm'] = 0;
        $_SERVER['REMOTE_USER'] = 'jane';
        unset($_SESSION[DOKU_COOKIE], $_COOKIE[DOKU_COOKIE]);
        $this->collectMessages();
    }

    /**
     * Simulate a POST request
     */
    /**
     * @param array<string, string> $data
     */
    private function post(array $data): void
    {
        global $INPUT;
        $_POST = $data;
        $_REQUEST = $data;
        $INPUT = new Input();
    }

    /**
     * The auth part of the wiki's session data
     *
     * @return array<string, mixed>
     */
    private function authSession(): array
    {
        /** @var array{auth?: array<string, mixed>} $session */
        $session = $_SESSION[DOKU_COOKIE] ?? [];
        return $session['auth'] ?? [];
    }

    /**
     * @param array<string, string> $override
     */
    private function postRegistration(array $override = []): void
    {
        $this->post(array_merge([
            'save' => '1',
            'login' => 'john',
            'fullname' => 'John Doe',
            'email' => 'john@example.com',
            'pass' => 'pw123',
            'passchk' => 'pw123',
        ], $override));
    }

    public function testRegisterNeedsSaveFlag(): void
    {
        $this->postRegistration(['save' => '']);

        $this->assertFalse(register());
        $this->assertSame([], $this->authPlugin->calls);
    }

    public function testRegisterDisabledWhenBackendCannotAddUsers(): void
    {
        global $auth;
        $auth = new AuthRecordingPlugin(['addUser' => false]);
        $this->postRegistration();

        $this->assertFalse(register());
        $this->assertSame([], $auth->calls);
    }

    public function testRegisterDisabledByConfig(): void
    {
        global $conf;
        $conf['disableactions'] = 'register';
        $this->postRegistration();

        $this->assertFalse(register());
        $this->assertSame([], $this->authPlugin->calls);
    }

    public function testRegisterCreatesUser(): void
    {
        global $lang;
        $this->postRegistration(['fullname' => " John <b>Doe</b>;\x01 ", 'email' => ' john@example.com ']);

        $this->assertTrue(register());

        // control chars and special chars are stripped from name and mail
        $this->assertSame([['create', ['john', 'pw123', 'John bDoe/b', 'john@example.com']]], $this->authPlugin->calls);
        $this->assertSame([$lang['regsuccess2']], $this->messages);
    }

    /**
     * @return array<string, array{array<string, string>, string}>
     */
    public static function provideInvalidRegistrations(): array
    {
        return [
            'no login' => [['login' => ''], 'regmissing'],
            'no name' => [['fullname' => ''], 'regmissing'],
            'name only special chars' => [['fullname' => '<>;'], 'regmissing'],
            'no mail' => [['email' => ''], 'regmissing'],
            'no password' => [['pass' => ''], 'regmissing'],
            'no password check' => [['passchk' => ''], 'regmissing'],
            'passwords differ' => [['passchk' => 'other'], 'regbadpass'],
            'invalid mail' => [['email' => 'john.example.com'], 'regbadmail'],
        ];
    }

    /**
     * @param array<string, string> $override
     */
    #[DataProvider('provideInvalidRegistrations')]
    public function testRegisterRejectsInvalidInput(array $override, string $message): void
    {
        global $lang;
        $this->postRegistration($override);

        $this->assertFalse(register());
        $this->assertSame([], $this->authPlugin->calls);
        $this->assertSame([$lang[$message]], $this->messages);
    }

    public function testRegisterReportsBackendFailure(): void
    {
        global $lang;
        $this->authPlugin->modResult = false;
        $this->postRegistration();

        $this->assertFalse(register());
        $this->assertCount(1, $this->authPlugin->calls);
        $this->assertSame([$lang['regfail']], $this->messages);
    }

    /**
     * @param array<string, string> $override
     */
    private function postProfile(array $override = []): void
    {
        $this->post(array_merge([
            'save' => '1',
            'sectok' => getSecurityToken(),
            'fullname' => 'Jane Smith',
            'email' => 'jane.smith@example.com',
            'newpass' => '',
            'passchk' => '',
            'oldpass' => '',
        ], $override));
    }

    public function testUpdateProfileNeedsSaveFlagAndToken(): void
    {
        $this->postProfile(['save' => '']);
        $this->assertFalse(updateprofile());

        $this->postProfile(['sectok' => 'invalid']);
        $this->assertFalse(updateprofile());

        $this->assertSame([], $this->authPlugin->calls);
    }

    public function testUpdateProfileDisabled(): void
    {
        global $conf, $lang;
        $conf['disableactions'] = 'profile';
        $this->postProfile();

        $this->assertFalse(updateprofile());
        $this->assertSame([$lang['profna']], $this->messages);
    }

    public function testUpdateProfileChangesNameAndMail(): void
    {
        $_SESSION[DOKU_COOKIE] = ['auth' => ['time' => time()]];
        $this->postProfile(['fullname' => ' Jane <Smith> ']);

        $this->assertTrue(updateprofile());

        $this->assertSame(
            [['modify', ['jane', ['name' => 'Jane Smith', 'mail' => 'jane.smith@example.com']]]],
            $this->authPlugin->calls
        );
        // the cached session is invalidated so the new data gets loaded
        $this->assertSame(0, $this->authSession()['time']);
        $this->assertSame([], $this->messages);
    }

    public function testUpdateProfileChangesPasswordAndRenewsCookie(): void
    {
        $this->postProfile(['newpass' => 'newpw', 'passchk' => 'newpw']);

        $this->assertTrue(updateprofile());

        $this->assertSame(
            [['modify', ['jane', ['pass' => 'newpw', 'name' => 'Jane Smith', 'mail' => 'jane.smith@example.com']]]],
            $this->authPlugin->calls
        );
        $session = $this->authSession();
        $this->assertSame('jane', $session['user']);
        $this->assertSame(auth_browseruid(), $session['buid']);
    }

    public function testUpdateProfileSkipsUnsupportedChanges(): void
    {
        global $auth;
        $auth = new AuthRecordingPlugin(['modPass' => true]);
        $this->postProfile(['fullname' => '', 'email' => '', 'newpass' => 'newpw', 'passchk' => 'newpw']);

        $this->assertTrue(updateprofile());
        $this->assertSame([['modify', ['jane', ['pass' => 'newpw']]]], $auth->calls);
    }

    /**
     * @return array<string, array{array<string, string>, string}>
     */
    public static function provideInvalidProfiles(): array
    {
        return [
            'passwords differ' => [['newpass' => 'a', 'passchk' => 'b'], 'regbadpass'],
            'empty name' => [['fullname' => ' '], 'profnoempty'],
            'empty mail' => [['email' => ''], 'profnoempty'],
            'invalid mail' => [['email' => 'jane'], 'regbadmail'],
        ];
    }

    /**
     * @param array<string, string> $override
     */
    #[DataProvider('provideInvalidProfiles')]
    public function testUpdateProfileRejectsInvalidInput(array $override, string $message): void
    {
        global $lang;
        $this->postProfile($override);

        $this->assertFalse(updateprofile());
        $this->assertSame([], $this->authPlugin->calls);
        $this->assertSame([$lang[$message]], $this->messages);
    }

    public function testUpdateProfileWithNothingToChange(): void
    {
        global $auth, $lang;
        $auth = new AuthRecordingPlugin(['modPass' => true]);
        $this->postProfile(['fullname' => 'ignored', 'email' => 'ignored@example.com']);

        $this->assertFalse(updateprofile());
        $this->assertSame([], $auth->calls);
        $this->assertSame([$lang['profnochange']], $this->messages);
    }

    public function testUpdateProfileChecksOldPasswordWhenConfigured(): void
    {
        global $conf, $lang;
        $conf['profileconfirm'] = 1;

        $this->postProfile(['oldpass' => 'wrong']);
        $this->assertFalse(updateprofile());
        $this->assertSame([], $this->authPlugin->calls);
        $this->assertSame([$lang['badpassconfirm']], $this->messages);

        $this->postProfile(['oldpass' => 'secret']);
        $this->assertTrue(updateprofile());
        $this->assertCount(1, $this->authPlugin->calls);
    }

    public function testUpdateProfileReportsBackendFailure(): void
    {
        global $lang;
        $this->authPlugin->modResult = false;
        $this->postProfile();

        $this->assertFalse(updateprofile());
        $this->assertSame([$lang['proffail']], $this->messages);
    }

    public function testDeleteProfileNeedsConfirmation(): void
    {
        global $lang;
        $this->post(['delete' => '1', 'sectok' => getSecurityToken()]);

        $this->assertFalse(auth_deleteprofile());
        $this->assertSame([], $this->authPlugin->calls);
        $this->assertSame([$lang['profconfdeletemissing']], $this->messages);
    }

    public function testDeleteProfileKeepsUserLoggedInWhenBackendFails(): void
    {
        $this->authPlugin->modResult = false;
        $this->post(['delete' => '1', 'confirm_delete' => '1', 'sectok' => getSecurityToken()]);

        $this->assertFalse(auth_deleteprofile());
        $this->assertSame([['delete', [['jane']]]], $this->authPlugin->calls);
        $this->assertSame('jane', $_SERVER['REMOTE_USER']);
        $this->assertFalse($this->authPlugin->loggedOff);
    }

    /**
     * Create a password reset token file for the given user
     */
    private function createResetToken(string $user, int $age = 0): string
    {
        global $conf;
        $token = md5($user . microtime());
        $file = $conf['cachedir'] . '/' . $token[0] . '/' . $token . '.pwauth';
        io_saveFile($file, $user);
        if ($age) touch($file, time() - $age);
        return $token;
    }

    private function tokenFile(string $token): string
    {
        global $conf;
        return $conf['cachedir'] . '/' . $token[0] . '/' . $token . '.pwauth';
    }

    public function testResendPasswordDisabledWithoutModPass(): void
    {
        global $auth, $lang;
        $auth = new AuthRecordingPlugin();
        $this->post(['pwauth' => $this->createResetToken('jane'), 'pass' => 'a', 'passchk' => 'a']);

        $this->assertFalse(act_resendpwd());
        $this->assertSame([$lang['resendna']], $this->messages);
    }

    public function testResendPasswordWithUnknownToken(): void
    {
        global $lang, $INPUT;
        $this->post(['pwauth' => md5('unknown')]);

        $this->assertFalse(act_resendpwd());
        $this->assertFalse($INPUT->has('pwauth'));
        $this->assertSame([$lang['resendpwdbadauth']], $this->messages);
    }

    public function testResendPasswordWithExpiredToken(): void
    {
        global $lang;
        $token = $this->createResetToken('jane', 3 * 24 * 60 * 60 + 60);
        $this->post(['pwauth' => $token, 'pass' => 'a', 'passchk' => 'a']);

        $this->assertFalse(act_resendpwd());
        $this->assertFileDoesNotExist($this->tokenFile($token));
        $this->assertSame([], $this->authPlugin->calls);
        $this->assertSame([$lang['resendpwdbadauth']], $this->messages);
    }

    public function testResendPasswordSetsChosenPassword(): void
    {
        $token = $this->createResetToken('jane', 2 * 24 * 60 * 60);
        // anything but hex digits is stripped from the token
        $this->post(['pwauth' => "../$token", 'pass' => 'newpw', 'passchk' => 'newpw']);

        $this->assertTrue(act_resendpwd());
        $this->assertSame([['modify', ['jane', ['pass' => 'newpw']]]], $this->authPlugin->calls);
        $this->assertFileDoesNotExist($this->tokenFile($token));
    }

    public function testResendPasswordKeepsTokenUntilPasswordIsValid(): void
    {
        global $lang;
        $token = $this->createResetToken('jane');

        // first visit of the link: no password yet
        $this->post(['pwauth' => $token]);
        $this->assertFalse(act_resendpwd());

        $this->post(['pwauth' => $token, 'pass' => 'newpw', 'passchk' => 'other']);
        $this->assertFalse(act_resendpwd());

        $this->assertSame([], $this->authPlugin->calls);
        $this->assertFileExists($this->tokenFile($token));
        $this->assertSame([$lang['regbadpass']], $this->messages);
    }

    public function testResendPasswordForUserWithoutMail(): void
    {
        global $lang;
        // a user unknown to the backend would be the same case, but triggers a PHP warning (bug)
        $this->authPlugin->users['nomail'] = ['pass' => 'x', 'name' => 'No Mail', 'mail' => '', 'grps' => []];
        $this->post(['pwauth' => $this->createResetToken('nomail'), 'pass' => 'a', 'passchk' => 'a']);

        $this->assertFalse(act_resendpwd());
        $this->assertSame([], $this->authPlugin->calls);
        $this->assertSame([$lang['resendpwdnouser']], $this->messages);
    }

    public function testResendPasswordReportsBackendFailure(): void
    {
        global $lang;
        $this->authPlugin->modResult = false;
        $token = $this->createResetToken('jane');
        $this->post(['pwauth' => $token, 'pass' => 'a', 'passchk' => 'a']);

        $this->assertFalse(act_resendpwd());
        $this->assertFileExists($this->tokenFile($token));
        $this->assertSame([$lang['proffail']], $this->messages);
    }

    public function testResendPasswordRequestValidation(): void
    {
        global $lang;

        $this->post(['login' => 'jane']);
        $this->assertFalse(act_resendpwd());
        $this->assertSame([], $this->messages);

        $this->post(['save' => '1', 'login' => '']);
        $this->assertFalse(act_resendpwd());
        $this->assertSame([$lang['resendpwdmissing']], $this->messages);

        $this->messages = [];
        $this->authPlugin->users['nomail'] = ['pass' => 'x', 'name' => 'No Mail', 'mail' => '', 'grps' => []];
        $this->post(['save' => '1', 'login' => 'nomail']);
        $this->assertFalse(act_resendpwd());
        $this->assertSame([$lang['resendpwdnouser']], $this->messages);
    }
}
