<?php

namespace dokuwiki\test\Ui;

use dokuwiki\JWT;
use dokuwiki\Menu\Item\Register;
use dokuwiki\test\mock\AuthRecordingPlugin;
use dokuwiki\Ui\Login;
use dokuwiki\Ui\UserProfile;
use dokuwiki\Ui\UserRegister;
use dokuwiki\Ui\UserResendPwd;

/**
 * The forms of the user actions: login, register, password reset and profile.
 */
class UserFormsTest extends \DokuWikiTest
{
    private AuthRecordingPlugin $authPlugin;

    public function setUp(): void
    {
        parent::setUp();
        global $ID, $auth;
        $ID = 'start';
        $this->authPlugin = new AuthRecordingPlugin(['delUser' => true, 'modPass' => true, 'modName' => true,
            'modMail' => true]);
        $auth = $this->authPlugin;
        unset($_SERVER['REMOTE_USER']);
    }

    public function tearDown(): void
    {
        global $INPUT;
        foreach (['u', 'http_credentials', 'pwauth', 'login', 'fullname', 'email'] as $key) {
            $INPUT->remove($key);
            $INPUT->post->remove($key);
        }
        unset($_SERVER['REMOTE_USER']);
        parent::tearDown();
    }

    /**
     * @param callable(): void $show
     */
    private function render(callable $show): string
    {
        ob_start();
        $show();
        return (string)ob_get_clean();
    }

    /**
     * A labeled input as the Form classes render it.
     */
    private function field(string $label, string $input): string
    {
        return '<label class="block">' . NL . '<span>' . $label . '</span>' . NL . $input . NL . '</label><br>' . NL;
    }

    public function testLoginForm(): void
    {
        global $lang, $INPUT;
        $INPUT->set('u', 'jane');
        $html = $this->render(static fn() => (new Login())->show());

        $this->assertStringStartsWith(
            p_locale_xhtml('login') . '<div class="centeralign">' . NL
            . '<form id="dw__login" action="' . wl('start')
            . '" method="post" accept-charset="utf-8" class="doku_form">'
            . '<input type="hidden" name="sectok" value="" /><input type="hidden" name="id" value="start" />'
            . '<input type="hidden" name="do" value="login" /><div class="no"><fieldset >' . NL
            . '<legend>' . $lang['btn_login'] . '</legend><label for="focus__this" class="block">' . NL
            . '<span>' . $lang['user'] . '</span>' . NL
            . '<input name="u" type="text" id="focus__this" class="edit" value="jane" autocomplete="username" />' . NL
            . '</label><br>' . NL
            . $this->field(
                $lang['pass'],
                '<input name="p" type="password" class="block edit" autocomplete="current-password" value="" />'
            )
            . '<label for="remember__me">' . NL . '<input name="r" type="checkbox" value="1" id="remember__me" />' . NL
            . '<span>' . $lang['remember'] . '</span>' . NL . '</label>'
            . '<button value="1" type="submit">' . $lang['btn_login'] . '</button></fieldset></div>',
            $html
        );
        $this->assertStringEndsWith(
            '</fieldset></div><p>' . $lang['pwdforget'] . ': <a href="' . wl('start', ['do' => 'resendpwd'])
                . '" title="'
            . $lang['btn_resendpwd'] . '" rel="nofollow" class="resendpwd">' . $lang['btn_resendpwd']
            . '</a></p></form></div>',
            $html
        );
    }

    public function testLoginFormWithRegistrationAndWithoutRememberMe(): void
    {
        global $lang, $conf, $INPUT;
        $this->authPlugin = new AuthRecordingPlugin(['addUser' => true]);
        $GLOBALS['auth'] = $this->authPlugin;
        $conf['rememberme'] = 0;
        $conf['disableactions'] = 'resendpwd';
        // Login leaves out a name from HTTP credentials, but the form fills it in from the request anyway
        $INPUT->set('u', 'jane');
        $INPUT->set('http_credentials', '1');
        $html = $this->render(static fn() => (new Login(true))->show());

        $this->assertStringContainsString('value="jane" autocomplete="username" />', $html);
        $this->assertStringNotContainsString('remember__me', $html);
        $this->assertStringContainsString(
            '<button value="1" type="submit">' . $lang['btn_login'] . '</button></fieldset></div><p>'
                . $lang['reghere'] . ': '
            . (new Register())->asHtmlLink('', true) . '</p></form></div>',
            $html
        );
    }

    public function testRegisterForm(): void
    {
        global $lang, $conf, $INPUT;
        $conf['autopasswd'] = 0;
        $INPUT->post->set('login', 'joe');
        $INPUT->post->set('fullname', 'Joe <Doe>');
        $INPUT->post->set('email', 'joe@example.com');
        $html = $this->render(static fn() => (new UserRegister())->show());

        $attrs = 'size="50" required="required" class="edit"';
        $this->assertSame(
            p_locale_xhtml('register') . '<div class="centeralign">'
            . '<form id="dw__register" action="' . wl('start')
            . '" method="post" accept-charset="utf-8" class="doku_form">'
            . '<input type="hidden" name="sectok" value="" /><input type="hidden" name="do" value="register" />'
            . '<input type="hidden" name="save" value="1" /><div class="no"><fieldset >' . NL
            . '<legend>' . $lang['btn_register'] . '</legend>'
            . $this->field($lang['user'], '<input name="login" type="text" ' . $attrs . ' value="joe" />')
            . $this->field($lang['pass'], '<input name="pass" type="password" ' . $attrs . ' />')
            . $this->field($lang['passchk'], '<input name="passchk" type="password" ' . $attrs . ' />')
            . $this->field($lang['fullname'], '<input name="fullname" type="text" ' . $attrs
            . ' value="Joe &lt;Doe&gt;" />')
            . $this->field($lang['email'], '<input name="email" type="email" ' . $attrs . ' value="joe@example.com" />')
            . '<button value="1" type="submit">' . $lang['btn_register'] . '</button></fieldset></div></form></div>',
            $html
        );
    }

    public function testRegisterFormWithGeneratedPasswords(): void
    {
        $html = $this->render(static fn() => (new UserRegister())->show());
        $this->assertStringNotContainsString('name="pass"', $html);
        $this->assertStringContainsString(
            '<input name="email" type="email" size="50" required="required" class="edit" value="" />',
            $html
        );
    }

    public function testRequestNewPasswordForm(): void
    {
        global $lang, $INPUT;
        // a token is ignored while passwords are generated
        $INPUT->set('pwauth', 'abc123');
        $html = $this->render(static fn() => (new UserResendPwd())->show());

        $this->assertSame(
            p_locale_xhtml('resetpwd') . '<div class="centeralign">'
            . '<form id="dw__resendpwd" action="' . wl('start')
            . '" method="post" accept-charset="utf-8" class="doku_form">'
            . '<input type="hidden" name="sectok" value="" /><input type="hidden" name="do" value="resendpwd" />'
            . '<input type="hidden" name="save" value="1" /><div class="no"><fieldset >' . NL
            . '<legend>' . $lang['btn_resendpwd'] . '</legend><br>' . NL
            . $this->field($lang['user'], '<input name="login" type="text" class="edit" />')
            . '<br>' . NL
            . '<button value="1" type="submit">' . $lang['btn_resendpwd'] . '</button></fieldset></div></form></div>',
            $html
        );
    }

    public function testSetNewPasswordForm(): void
    {
        global $lang, $conf, $INPUT;
        $conf['autopasswd'] = 0;
        $INPUT->set('pwauth', 'abc-123 xyz');
        $html = $this->render(static fn() => (new UserResendPwd())->show());

        $this->assertSame(
            p_locale_xhtml('resetpwd') . '<div class="centeralign">'
            . '<form id="dw__resendpwd" action="' . wl('start')
            . '" method="post" accept-charset="utf-8" class="doku_form">'
            . '<input type="hidden" name="sectok" value="" /><input type="hidden" name="token" value="abc123" />'
            . '<input type="hidden" name="do" value="resendpwd" /><div class="no"><fieldset >' . NL
            . '<legend>' . $lang['btn_resendpwd'] . '</legend>'
            . $this->field($lang['pass'], '<input name="pass" type="password" size="50" class="edit" />')
            . $this->field($lang['passchk'], '<input name="passchk" type="password" size="50" class="edit" />')
            . '<button value="1" type="submit">' . $lang['btn_resendpwd'] . '</button></fieldset></div></form></div>',
            $html
        );

        // without a valid token the request form is shown
        $INPUT->set('pwauth', 'xyz');
        $this->assertStringContainsString('name="login"', $this->render(static fn() => (new UserResendPwd())->show()));
    }

    /**
     * Log in jane for the profile forms.
     */
    private function loginJane(): void
    {
        global $USERINFO, $INFO;
        $_SERVER['REMOTE_USER'] = 'jane';
        $USERINFO = $this->authPlugin->getUserData('jane');
        $INFO = ['userinfo' => $USERINFO];
    }

    public function testProfileForms(): void
    {
        global $lang, $conf;
        $conf['profileconfirm'] = 1;
        $this->loginJane();
        $html = $this->render(static fn() => (new UserProfile())->show());

        $sectok = getSecurityToken();
        $confirm = $this->field(
            $lang['oldpass'],
            '<input name="oldpass" type="password" size="50" required="required" class="edit" />'
        );
        $this->assertSame(
            p_locale_xhtml('updateprofile') . '<div class="centeralign">'
            . '<form id="dw__register" action="' . wl('start')
            . '" method="post" accept-charset="utf-8" class="doku_form">'
            . '<input type="hidden" name="sectok" value="' . $sectok
            . '" /><input type="hidden" name="do" value="profile" />'
            . '<input type="hidden" name="save" value="1" /><div class="no"><fieldset >' . NL
            . '<legend>' . $lang['profile'] . '</legend>'
            . $this->field(
                $lang['user'],
                '<input name="login" type="text" size="50" disabled="disabled" class="edit" value="jane" />'
            )
            . $this->field(
                $lang['fullname'],
                '<input name="fullname" type="text" size="50" class="edit" value="Jane Doe" />'
            )
            . $this->field(
                $lang['email'],
                '<input name="email" type="email" size="50" class="edit" value="jane@example.com" />'
            )
            . $this->field($lang['newpass'], '<input name="newpass" type="password" size="50" class="edit" />')
            . $this->field($lang['passchk'], '<input name="passchk" type="password" size="50" class="edit" />')
            . '<br>' . NL . $confirm
            . '<button value="1" type="submit">' . $lang['btn_save'] . '</button>'
            . '<button value="1" type="reset">' . $lang['btn_reset'] . '</button></fieldset></div></form>'
            . '<form id="dw__profiletoken" action="' . wl()
            . '" method="POST" accept-charset="utf-8" class="doku_form">'
            . '<input type="hidden" name="sectok" value="' . $sectok
            . '" /><input type="hidden" name="do" value="authtoken" />'
            // the hidden field carries the literal text "ID", not the page id
            . '<input type="hidden" name="id" value="ID" /><fieldset >' . NL
            . '<legend>' . $lang['proftokenlegend'] . '</legend><p>' . $lang['proftokeninfo'] . '</p>'
            . '<p><code style="display: block; word-break: break-word">' . JWT::fromUser('jane')->getToken()
            . '</code></p>'
            . '<button name="regen" value="1">' . $lang['proftokengenerate'] . '</button></fieldset></form>'
            . '<form id="dw__profiledelete" action="' . wl('start')
            . '" method="post" accept-charset="utf-8" class="doku_form">'
            . '<input type="hidden" name="sectok" value="' . $sectok
            . '" /><input type="hidden" name="do" value="profile_delete" />'
            . '<input type="hidden" name="delete" value="1" /><div class="no"><fieldset >' . NL
            . '<legend>' . $lang['profdeleteuser'] . '</legend><label for="dw__confirmdelete">' . NL
            . '<input name="confirm_delete" type="checkbox" value="1" required="required" id="dw__confirmdelete" />'
            . NL
            . '<span>' . $lang['profconfdelete'] . '</span>' . NL . '</label><br>' . NL . $confirm
            . '<button value="1" type="submit">' . $lang['btn_deleteuser'] . '</button></fieldset></div></form></div>',
            $html
        );
    }

    public function testProfileWithLimitedBackend(): void
    {
        global $INPUT, $auth, $conf;
        $auth = new AuthRecordingPlugin();
        $conf['profileconfirm'] = 0;
        $this->loginJane();
        $INPUT->post->set('fullname', 'Posted Name');
        $html = $this->render(static fn() => (new UserProfile())->show());

        $this->assertStringContainsString(
            '<input name="fullname" type="text" size="50" disabled="disabled" class="edit" value="Posted Name" />',
            $html
        );
        $this->assertStringContainsString(
            '<input name="email" type="email" size="50" disabled="disabled" class="edit" value="jane@example.com" />',
            $html
        );
        $this->assertStringNotContainsString('newpass', $html);
        $this->assertStringNotContainsString('oldpass', $html);
        $this->assertStringNotContainsString('dw__profiledelete', $html);
    }

    public function testProfileDeleteCanBeDisabled(): void
    {
        global $conf;
        $conf['disableactions'] = 'profile_delete';
        $this->loginJane();
        $html = $this->render(static fn() => (new UserProfile())->show());
        $this->assertStringNotContainsString('dw__profiledelete', $html);
        $this->assertStringEndsWith('</fieldset></form></div>', $html);
    }
}
