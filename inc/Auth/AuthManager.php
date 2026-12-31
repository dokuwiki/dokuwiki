<?php

namespace dokuwiki\Auth;

use dokuwiki\Extension\AuthPlugin;
use dokuwiki\Extension\Event;
use dokuwiki\Extension\PluginController;
use dokuwiki\Ip;
use dokuwiki\Logger;
use dokuwiki\Session;
use dokuwiki\Utf8\Clean;

/**
 * Manages the login of the current request
 */
class AuthManager
{
    /** @var string login with an API token from a request header */
    public const METHOD_API = 'api';

    /** @var string login with a browser token from the login cookie */
    public const METHOD_BROWSER = 'browser';

    /** @var string login with a user name and a password, without a token */
    public const METHOD_CREDENTIALS = 'credentials';

    /** @var string login that the auth plugin or another plugin made by its own means */
    public const METHOD_EXTERNAL = 'external';

    /** @var string no user is logged in */
    public const METHOD_NONE = 'none';

    /** @var AuthManager|null the instance for the current request */
    protected static $instance;

    /** @var string|null the METHOD_* constant of the login that this class made, null without such a login */
    protected ?string $method = null;

    /** @var Token|null the token of the login that this class made */
    protected ?Token $token = null;

    /**
     * Objects are available from getInstance() only
     */
    protected function __construct()
    {
    }

    /**
     * Get the instance for the current request
     *
     * @return AuthManager
     */
    public static function getInstance(): AuthManager
    {
        if (!self::$instance instanceof AuthManager) {
            self::$instance = new static();
        }
        return self::$instance;
    }

    // region setup

    /**
     * Initialize the authentication for the request
     *
     * Sets the global $auth, the current user and the ACL rules.
     *
     * @triggers AUTH_LOGIN_CHECK
     * @return void
     */
    public function setup(): void
    {
        /* @var \dokuwiki\Input\Input $INPUT */
        global $INPUT;
        global $AUTH_ACL;
        $AUTH_ACL = [];

        if ($INPUT->server->str('REMOTE_USER') === '') {
            $INPUT->server->remove('REMOTE_USER');
        }

        if (!$this->loadAuthPlugin()) return;
        $this->loginFromRequest();
        $AUTH_ACL = auth_loadACL();
    }

    /**
     * Load the configured auth plugin into the global $auth
     *
     * @return bool false when the wiki uses no ACL or the auth plugin is not available
     */
    protected function loadAuthPlugin(): bool
    {
        global $conf;
        /* @var AuthPlugin $auth */
        global $auth;
        global $lang;
        /* @var PluginController $plugin_controller */
        global $plugin_controller;

        if (!$conf['useacl']) return false;

        foreach ($plugin_controller->getList('auth') as $plugin) {
            if ($conf['authtype'] === $plugin) {
                $auth = $plugin_controller->load('auth', $plugin);
                break;
            }
        }

        if (!$auth instanceof AuthPlugin || !$auth->success) {
            // no logout(), because a temporary failure of the backend must not revoke the token
            $auth = null;
            $this->removeCurrentUser();
            $this->removeSessionCopy();
            msg($lang['authtempfail'], -1);
            return false;
        }
        return true;
    }

    /**
     * Log in the user of the request
     *
     * The first source with a result decides about the login:
     *
     * - an API token in the request headers
     * - the external login of the auth plugin
     * - the user name and the password in the request
     * - the browser token in the login cookie
     *
     * @triggers AUTH_LOGIN_CHECK
     * @return void
     */
    protected function loginFromRequest(): void
    {
        global $conf;
        /* @var AuthPlugin $auth */
        global $auth;
        /* @var \dokuwiki\Input\Input $INPUT */
        global $INPUT;

        // plugins read the cleaned values from $INPUT
        if (!$conf['rememberme']) $INPUT->set('r', false);
        $INPUT->set('u', $auth->cleanUser(stripctl($INPUT->str('u'))));
        $INPUT->set('p', stripctl($INPUT->str('p')));

        $user = $INPUT->str('u');
        $pass = $INPUT->str('p');
        $sticky = $INPUT->bool('r');

        $this->expireLegacyCookie();

        if ($this->loginWithApiToken()) return;

        // false also ends the login, because the plugin rejected the request
        $external = $auth->canDo('external') ? $auth->trustExternal($user, $pass, $sticky) : null;
        if ($external !== null) return;

        $this->triggerLoginCheck($user, $pass, $sticky);
    }

    /**
     * Expire a legacy login cookie, which contains an encrypted password
     *
     * A legacy cookie has three fields with the sticky flag as the second one. Cookies in the formats of plugins stay.
     *
     * @return void
     */
    protected function expireLegacyCookie(): void
    {
        $fields = explode('|', (string)($_COOKIE[DOKU_COOKIE] ?? ''));
        if (count($fields) !== 3 || !in_array($fields[1], ['0', '1'], true)) return;

        $this->sendCookie(DOKU_COOKIE, '', time() - 600000);
    }

    // endregion
    // region API token login

    /**
     * Log in the user of the API token in the request headers
     *
     * The login is valid for the current request only. An invalid token causes an error message.
     *
     * @return bool true when the user is logged in
     */
    public function loginWithApiToken(): bool
    {
        global $auth;
        if (!$auth instanceof AuthPlugin) return false;

        $jwt = $this->getHeaderToken();
        if ($jwt === '') return false;

        try {
            $token = (new TokenStore())->fromJWT($jwt, Token::TYPE_API)
                ?? throw new \Exception('JWT expired or revoked');
        } catch (\Exception $e) {
            Logger::debug('Token login failed: ' . $e->getMessage(), null, $e->getFile(), $e->getLine());
            msg(hsc($e->getMessage()), -1);
            return false;
        }

        return $this->setLogin($token->getUser(), self::METHOD_API, $token);
    }

    /**
     * Get the API token from the Authorization or the X-DokuWiki-Token header
     *
     * @return string empty when the request has no such token
     */
    protected function getHeaderToken(): string
    {
        $headers = [];

        if (function_exists('getallheaders')) {
            $headers = getallheaders();
            if (is_array($headers)) {
                $headers = array_change_key_case($headers);
            }
        }

        if (!$headers) {
            foreach ($_SERVER as $key => $value) {
                if (str_starts_with($key, 'HTTP_')) {
                    // underscores in $_SERVER keys stand for dashes in the header name
                    $headers[strtolower(strtr(substr($key, 5), '_', '-'))] = $value;
                }
            }
        }

        $jwt = '';
        if (isset($headers['authorization'])) {
            [$type, $jwt] = sexplode(' ', $headers['authorization'], 2, '');
            if ($type !== 'Bearer') $jwt = '';
        }
        if (isset($headers['x-dokuwiki-token'])) {
            $jwt = $headers['x-dokuwiki-token'];
        }
        return (string)$jwt;
    }

    // endregion
    // region credential and cookie login

    /**
     * Log in a user with a user name and a password
     *
     * The auth plugin and the handlers of AUTH_LOGIN_CHECK check the credentials. The method does not call
     * trustExternal() of the auth plugin. A failed check logs out the current user.
     *
     * @triggers AUTH_LOGIN_CHECK
     * @param string $user the user name
     * @param string $pass the clear text password
     * @param bool $sticky true for a login that lasts longer than the browser session
     * @param bool $silent true to show no error message for wrong credentials
     * @param bool $issueToken false to log the user in for the current request only, without a token and a cookie
     * @return bool true when the user is logged in
     */
    public function loginWithCredentials(
        string $user,
        string $pass,
        bool $sticky = false,
        bool $silent = false,
        bool $issueToken = true
    ): bool {
        global $auth;
        if (!$auth instanceof AuthPlugin) return false;

        $user = $auth->cleanUser(stripctl($user));
        $pass = stripctl($pass);
        if ($user === '') return false; // the event would check the login cookie
        return $this->triggerLoginCheck($user, $pass, $sticky, $silent, $issueToken);
    }

    /**
     * Trigger AUTH_LOGIN_CHECK for credentials or for the login cookie
     *
     * @param string $user the cleaned user name, empty to check the login cookie
     * @param string $pass the clear text password
     * @param bool $sticky true for a login that lasts longer than the browser session
     * @param bool $silent true to show no error message for wrong credentials
     * @param bool $issueToken false to log the user in for the current request only
     * @return bool true when the user is logged in
     */
    protected function triggerLoginCheck(
        string $user,
        string $pass,
        bool $sticky,
        bool $silent = false,
        bool $issueToken = true
    ): bool {
        $data = [
            'user' => $user,
            'password' => $pass,
            'sticky' => $sticky,
            'silent' => $silent,
            'issueToken' => $issueToken,
        ];
        return (bool)Event::createAndTrigger('AUTH_LOGIN_CHECK', $data, $this->handleLoginCheck(...));
    }

    /**
     * Default action of AUTH_LOGIN_CHECK
     *
     * Checks the credentials when the data contains a user name, and the login cookie otherwise.
     *
     * @param array $data the event data with the keys user, password, sticky, silent and issueToken. A missing
     *                    issueToken means true.
     * @return bool true when the user is logged in
     */
    public function handleLoginCheck(array $data): bool
    {
        global $auth;
        if (!$auth instanceof AuthPlugin) return false;

        $user = (string)$data['user'];
        if ($user === '') return $this->loginWithCookie();

        return $this->checkCredentials(
            $user,
            (string)$data['password'],
            (bool)$data['sticky'],
            (bool)$data['silent'],
            (bool)($data['issueToken'] ?? true)
        );
    }

    /**
     * Log in a user when the password is correct, and log out the current user otherwise
     *
     * @param string $user the cleaned user name
     * @param string $pass the clear text password
     * @param bool $sticky true for a login that lasts longer than the browser session
     * @param bool $silent true to show no error message for wrong credentials
     * @param bool $issueToken false to log the user in for the current request only
     * @return bool true when the user is logged in
     */
    protected function checkCredentials(
        string $user,
        string $pass,
        bool $sticky,
        bool $silent,
        bool $issueToken
    ): bool {
        /* @var AuthPlugin $auth */
        global $auth;
        global $lang;

        $ok = false;
        if ($pass !== '') {
            usleep(random_int(0, 250)); // add a random delay to prevent timing attacks #4491
            $ok = $auth->checkPass($user, $pass);
        }
        if ($ok) {
            $ok = $issueToken
                ? $this->keepOrIssueToken($user, $sticky)
                : $this->setLogin($user, self::METHOD_CREDENTIALS);
        }
        if ($ok) return true;

        if (!$silent) {
            http_status(403, 'Login failed');
            msg($lang['badlogin'], -1);
        }
        $this->logout();
        return false;
    }

    /**
     * Log in a user whose password is correct
     *
     * A valid browser token of the user in the login cookie stays in use. Without one, the user gets a new token.
     *
     * @param string $user the user name
     * @param bool $sticky true for a new token that lasts longer than the browser session
     * @return bool false when the auth plugin has no data for the user
     */
    protected function keepOrIssueToken(string $user, bool $sticky): bool
    {
        try {
            $token = $this->getCookieToken();
            if ($token instanceof Token && User::cleanLogin($token->getUser()) === User::cleanLogin($user)) {
                return $this->setLogin($user, self::METHOD_BROWSER, $token);
            }
        } catch (\Exception) {
            // the request has no valid token
        }
        return $this->loginUser($user, $sticky);
    }

    /**
     * Log in the user of the browser token in the login cookie
     *
     * Without a valid token, the request has no current user, even when the web server set a user name.
     *
     * @return bool true when the user is logged in
     */
    protected function loginWithCookie(): bool
    {
        global $lang;

        if (isset($_COOKIE[DOKU_LOGIN_COOKIE])) {
            try {
                $token = $this->getCookieToken();
                if (!$token instanceof Token) {
                    $this->rejectCookie($lang['loginended']);
                } elseif ($this->setLogin($token->getUser(), self::METHOD_BROWSER, $token)) {
                    return true;
                }
            } catch (\Exception $e) {
                // a new cookie salt makes all tokens invalid at once, so this is no error
                Logger::debug('Login cookie rejected: ' . $e->getMessage(), null, $e->getFile(), $e->getLine());
                $this->rejectCookie();
            }
        }

        $this->removeCurrentUser();
        $this->removeSessionCopy();
        return false;
    }

    /**
     * Get the valid browser token from the login cookie
     *
     * @return Token|null null when the token has expired or was revoked
     * @throws \Exception when the cookie is missing or contains no browser token
     */
    protected function getCookieToken(): ?Token
    {
        return (new TokenStore())->fromJWT((string)($_COOKIE[DOKU_LOGIN_COOKIE] ?? ''), Token::TYPE_BROWSER);
    }

    /**
     * Expire the login cookie and show a message
     *
     * Only a request for the main script has an effect, because other scripts cannot show the message.
     *
     * @param string $message empty for no message
     * @return void
     */
    protected function rejectCookie(string $message = ''): void
    {
        /* @var \dokuwiki\Input\Input $INPUT */
        global $INPUT;

        if (basename($INPUT->server->str('SCRIPT_NAME')) !== DOKU_SCRIPT) return;

        $this->sendCookie(DOKU_LOGIN_COOKIE, '', time() - 600000);
        if ($message !== '') msg($message);
    }

    /**
     * Log in a user whose identity the caller has checked
     *
     * The user gets a new browser token in the login cookie.
     *
     * @param string $user the user name
     * @param bool $sticky true for a login that lasts longer than the browser session
     * @param array $pluginData data that plugins keep with the token, with the plugin names as keys
     * @return bool false when the auth plugin has no data for the user
     */
    public function loginUser(string $user, bool $sticky = false, array $pluginData = []): bool
    {
        /* @var \dokuwiki\Input\Input $INPUT */
        global $INPUT;

        if (!User::load($user) instanceof User) return false;

        $token = (new TokenStore())->create($user, Token::TYPE_BROWSER, [
            'sticky' => $sticky,
            'expires' => $sticky ? time() + Token::STICKY_LIFETIME : null,
            'ip' => clientIP(true),
            'agent' => substr(Clean::replaceBadBytes($INPUT->server->str('HTTP_USER_AGENT')), 0, 255),
            'plugins' => $pluginData,
        ]);
        $this->sendCookie(DOKU_LOGIN_COOKIE, $token->toJWT(), (int)$token->getExpires());

        // a session ID that an attacker fixed before the login must not give access to data of the user
        Session::getInstance()->regenerate();

        return $this->setLogin($user, self::METHOD_BROWSER, $token);
    }

    // endregion
    // region logout

    /**
     * Log out the current user
     *
     * Revokes the browser token of the request. The other tokens of the user stay valid.
     *
     * @return void
     */
    public function logout(): void
    {
        /* @var AuthPlugin $auth */
        global $auth;
        /* @var \dokuwiki\Input\Input $INPUT */
        global $INPUT;

        if (isset($_COOKIE[DOKU_LOGIN_COOKIE])) {
            try {
                $token = $this->getCookieToken();
                if ($token instanceof Token) {
                    (new TokenStore())->delete($token);
                }
            } catch (\Exception) {
                // the request has no valid token
            }
            $this->sendCookie(DOKU_LOGIN_COOKIE, '', time() - 600000);
        }

        // plugins keep their own logins in this cookie and read it in their logOff()
        if (isset($_COOKIE[DOKU_COOKIE])) {
            $this->sendCookie(DOKU_COOKIE, '', time() - 600000);
        }

        $this->removeSessionCopy();
        $session = Session::getInstance();
        if ($session->has('bc')) $session->set('bc', null);

        // only for a real logout, a new ID breaks the page locks of anonymous editors
        if ($INPUT->server->has('REMOTE_USER')) $session->regenerate(true);

        $this->removeCurrentUser();

        // temporary fix until all auth plugins use the Session class: some write to $_SESSION in logOff()
        $session->open();

        // must be the last step, the auth plugin can end the request with a redirect
        if ($auth instanceof AuthPlugin) $auth->logOff();
    }

    // endregion
    // region current user

    /**
     * Make a user the current user of the request
     *
     * Sets REMOTE_USER and $USERINFO and loads the ACL rules for the user. The method checks no credentials.
     *
     * @param string $user the user name
     * @return void
     */
    public function setCurrentUser(string $user): void
    {
        /* @var \dokuwiki\Input\Input $INPUT */
        global $INPUT;
        global $USERINFO;
        global $AUTH_ACL;

        $INPUT->server->set('REMOTE_USER', $user);
        $USERINFO = User::load($user)?->getData();
        $AUTH_ACL = auth_loadACL();
        $this->method = null;
        $this->token = null;
    }

    /**
     * Remove the current user of the request
     *
     * @return void
     */
    protected function removeCurrentUser(): void
    {
        /* @var \dokuwiki\Input\Input $INPUT */
        global $INPUT;
        global $USERINFO;

        $INPUT->server->remove('REMOTE_USER');
        $USERINFO = null;
        $this->method = null;
        $this->token = null;
    }

    /**
     * Make a checked user the current user and remember how the user logged in
     *
     * @param string $user the user name
     * @param string $method one of the METHOD_* constants
     * @param Token|null $token the token of the login
     * @return bool false when the auth plugin has no data for the user
     */
    protected function setLogin(string $user, string $method, ?Token $token = null): bool
    {
        if (!User::load($user) instanceof User) return false;

        $this->setCurrentUser($user);
        $this->method = $method;
        $this->token = $token;
        $this->writeSessionCopy();
        return true;
    }

    /**
     * Get the name of the current user
     *
     * @return string empty when no user is logged in
     */
    public function getUser(): string
    {
        /* @var \dokuwiki\Input\Input $INPUT */
        global $INPUT;
        return $INPUT->server->str('REMOTE_USER');
    }

    /**
     * Get the way in which the current user logged in
     *
     * @return string one of the METHOD_* constants
     */
    public function getLoginMethod(): string
    {
        if ($this->getUser() === '') return self::METHOD_NONE;
        return $this->method ?? self::METHOD_EXTERNAL;
    }

    /**
     * Get the token of the current login
     *
     * @return Token|null null when no user is logged in or the login has no token
     */
    public function getToken(): ?Token
    {
        if ($this->getUser() === '') return null;
        return $this->token;
    }

    // endregion
    // region session copy and cookies

    /**
     * Write the login of the current user to the session, for plugins that read the login data there
     *
     * A login with an API token gets no browser ID and no time, and it does not change the login of a browser.
     *
     * @return void
     */
    protected function writeSessionCopy(): void
    {
        global $USERINFO;

        $session = Session::getInstance();
        $data = (array)$session->get('auth', []);
        $copy = ['user' => $this->getUser(), 'pass' => 'nope', 'info' => $USERINFO];

        if ($this->method === self::METHOD_API) {
            if (isset($data['buid'])) return;
        } else {
            $copy['buid'] = auth_browseruid();
            $copy['time'] = time();
        }
        $session->set('auth', array_merge($data, $copy));
    }

    /**
     * Remove the login from the login data in the session
     *
     * Auth plugins that keep their own login there trust the data until it is removed.
     *
     * @return void
     */
    protected function removeSessionCopy(): void
    {
        $session = Session::getInstance();
        $data = $session->get('auth');
        if (!is_array($data) || !array_intersect_key($data, ['user' => 1, 'pass' => 1, 'info' => 1])) return;

        unset($data['user'], $data['pass'], $data['info']);
        $session->set('auth', $data ?: null);
    }

    /**
     * Send a cookie with the settings for login cookies
     *
     * @param string $name
     * @param string $value
     * @param int $expires the expiry time, 0 for a cookie that lasts until the end of the browser session
     * @return void
     */
    protected function sendCookie(string $name, string $value, int $expires): void
    {
        global $conf;

        setcookie($name, $value, [
            'expires' => $expires,
            'path' => empty($conf['cookiedir']) ? DOKU_REL : $conf['cookiedir'],
            'secure' => ($conf['securecookie'] && Ip::isSsl()),
            'httponly' => true,
            'samesite' => $conf['samesitecookie'] ?: null, // null means browser default
        ]);
    }

    // endregion
}
