<?php

namespace dokuwiki\test\Action;

use dokuwiki\Action\Exception\ActionException;
use dokuwiki\Action\Exception\FatalException;
use dokuwiki\Action\Plugin;
use dokuwiki\ActionRouter;
use dokuwiki\Extension\Event;
use dokuwiki\test\mock\AuthRecordingPlugin;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Which action a request ends up with, depending on user, ACL and configuration
 */
class PermissionsTest extends ActionTestCase
{
    /** @var string[] the actions the router went through */
    private array $visited = [];

    public function setUp(): void
    {
        parent::setUp();
        global $EVENT_HANDLER;
        $this->visited = [];
        $EVENT_HANDLER->register_hook('ACTION_ACT_PREPROCESS', 'BEFORE', null, function (Event $event) {
            $this->visited[] = is_string($event->data) ? $event->data : '';
        });
    }

    /**
     * @return array<string, array{string, string, string|null, string}>
     */
    public static function permissionProvider(): array
    {
        return [
            // action, page, user, resulting action
            'read page' => ['show', 'wiki:syntax', null, 'show'],
            'read forbidden page' => ['show', 'private:page', null, 'denied'],
            'read forbidden page as user' => ['source', 'private:page', 'jane', 'denied'],
            'view source without write access' => ['edit', 'wiki:syntax', null, 'source'],
            'edit with write access' => ['edit', 'wiki:syntax', 'jane', 'edit'],
            'create page without create access' => ['edit', 'wiki:newpage', null, 'denied'],
            'create page' => ['edit', 'wiki:newpage', 'jane', 'edit'],
            'save without write access' => ['save', 'wiki:syntax', null, 'denied'],
            'save new page without create access' => ['save', 'wiki:newpage', null, 'denied'],
            'preview without write access' => ['preview', 'wiki:syntax', null, 'source'],
            'draft without draft file' => ['draft', 'wiki:syntax', 'jane', 'edit'],
            'revisions' => ['revisions', 'wiki:syntax', null, 'revisions'],
            'revisions of forbidden page' => ['revisions', 'private:page', null, 'denied'],
            'diff of forbidden page' => ['diff', 'private:page', null, 'denied'],
            'export of forbidden page' => ['export_raw', 'private:page', null, 'denied'],
            'index of forbidden namespace' => ['index', 'private:page', null, 'index'],
            'recent changes' => ['recent', 'private:page', null, 'recent'],
            'login form' => ['login', 'wiki:syntax', null, 'login'],
            'login when logged in' => ['login', 'wiki:syntax', 'jane', 'show'],
            'register' => ['register', 'wiki:syntax', null, 'register'],
            'resend password' => ['resendpwd', 'wiki:syntax', null, 'resendpwd'],
            'profile' => ['profile', 'wiki:syntax', 'jane', 'profile'],
            'profile anonymously' => ['profile', 'wiki:syntax', null, 'show'],
            'delete profile anonymously' => ['profile_delete', 'wiki:syntax', null, 'show'],
            'logout anonymously' => ['logout', 'wiki:syntax', null, 'show'],
            'new token anonymously' => ['authtoken', 'wiki:syntax', null, 'show'],
            'revert anonymously' => ['revert', 'wiki:syntax', null, 'show'],
            'admin anonymously' => ['admin', 'wiki:syntax', null, 'show'],
            // the admin plugins check the permissions later
            'admin as user' => ['admin', 'wiki:syntax', 'jane', 'admin'],
        ];
    }

    #[DataProvider('permissionProvider')]
    public function testPermission(string $act, string $id, ?string $user, string $expected): void
    {
        if ($user !== null) $this->login($user);

        $this->assertSame($expected, $this->dispatch($act, ['id' => $id]));
    }

    public function testUserRequiredRedirectsAfterPost(): void
    {
        $this->assertSame('show', $this->dispatch('profile', ['id' => 'wiki:syntax'], 'POST'));
        $this->assertSame(['profile', 'redirect', 'show'], $this->visited);
    }

    /**
     * @return array<string, array{string}>
     */
    public static function aclActionProvider(): array
    {
        return [
            'login' => ['login'],
            'register' => ['register'],
            'resendpwd' => ['resendpwd'],
            'profile' => ['profile'],
            'logout' => ['logout'],
        ];
    }

    #[DataProvider('aclActionProvider')]
    public function testAclActionsNeedAcl(string $act): void
    {
        global $conf;
        $conf['useacl'] = 0;
        $this->login();

        $this->assertSame('show', $this->dispatch($act, ['id' => 'wiki:syntax']));
    }

    #[DataProvider('aclActionProvider')]
    public function testAclActionsNeedAuthBackend(string $act): void
    {
        global $auth;
        $auth = null;
        $this->login();

        // without a backend nobody may read either
        $this->assertSame('denied', $this->dispatch($act, ['id' => 'wiki:syntax']));
        $this->assertSame([$act, 'show', 'denied'], $this->visited);
    }

    /**
     * @return array<string, array{string, array<string, bool>, array<string, int>, bool}>
     */
    public static function disabledProvider(): array
    {
        return [
            'logout' => ['logout', ['logout' => false], [], true],
            'profile' => ['profile', ['modPass' => false, 'modName' => false, 'modMail' => false], [], true],
            'delete profile' => ['profile_delete', ['delUser' => false], [], true],
            'register by backend' => ['register', ['addUser' => false], [], false],
            'register by config' => ['register', [], ['openregister' => 0], false],
            'resend password by backend' => ['resendpwd', ['modPass' => false], [], false],
            'resend password by config' => ['resendpwd', [], ['resendpasswd' => 0], false],
        ];
    }

    /**
     * @param array<string, bool> $cando backend capabilities
     * @param array<string, int> $config
     */
    #[DataProvider('disabledProvider')]
    public function testDisabledByBackendOrConfig(string $act, array $cando, array $config, bool $loggedIn): void
    {
        global $auth, $conf;
        $auth = $this->authPlugin = new AuthRecordingPlugin($cando);
        $conf = array_merge($conf, $config);
        if ($loggedIn) $this->login();

        $this->assertSame('show', $this->dispatch($act, ['id' => 'wiki:syntax']));
        $this->assertSame(["Action disabled: $act"], $this->messages);
    }

    public function testDisabledAction(): void
    {
        global $conf;
        $conf['disableactions'] = 'recent, index';

        $this->assertSame('show', $this->dispatch('index'));
        $this->assertSame(['Action disabled: index'], $this->messages);
    }

    public function testAuthTokenNeedsSecurityToken(): void
    {
        $this->login();

        $this->assertSame('profile', $this->dispatch('authtoken', ['sectok' => 'wrong']));
        $this->assertSame(['Security Token did not match. Possible CSRF attack.'], $this->messages);
    }

    public function testUnknownAction(): void
    {
        $this->assertSame('show', $this->dispatch('nonsense'));
        $this->assertSame(['Action unknown: nonsense'], $this->messages);
    }

    public function testActionNameIsCleaned(): void
    {
        $this->assertSame('recent', $this->dispatch(' ReCent '));
    }

    public function testDisabledFallbackIsFatal(): void
    {
        global $conf;
        $conf['disableactions'] = 'show';

        $this->expectException(FatalException::class);
        $this->expectExceptionMessage('Infinite loop in actions');
        $this->dispatch('show');
    }

    public function testTooManyTransitionsAreFatal(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('ACTION_ACT_PREPROCESS', 'BEFORE', null, function (Event $event) {
            throw new ActionException($event->data === 'recent' ? 'index' : 'recent');
        });

        $this->expectException(FatalException::class);
        $this->expectExceptionMessage('Maximum action transitions reached');
        $this->dispatch('recent');
    }

    public function testPluginMayTakeOverAction(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('ACTION_ACT_PREPROCESS', 'BEFORE', null, function (Event $event) {
            if ($event->data === 'myplugin') $event->preventDefault();
        });

        $this->assertSame('myplugin', $this->dispatch('myplugin'));
        $this->assertInstanceOf(Plugin::class, $this->router->getAction());
        $this->assertSame([], $this->messages);

        $EVENT_HANDLER->register_hook('TPL_ACT_UNKNOWN', 'BEFORE', null, function (Event $event) {
            if ($event->data !== 'myplugin') return;
            echo 'plugin output';
            $event->preventDefault();
        });
        $this->assertSame('plugin output', $this->content());
    }

    public function testUnhandledPluginActionShowsError(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('ACTION_ACT_PREPROCESS', 'BEFORE', null, function (Event $event) {
            $event->preventDefault();
        });
        $this->dispatch('myplugin');

        $this->assertSame('', $this->content());
        $this->assertSame(['Failed to handle action: myplugin'], $this->messages);
    }

    public function testMessagesAreErrors(): void
    {
        global $conf;
        $conf['disableactions'] = 'index';

        $this->dispatch('index');
        $this->dispatch('nonsense');
        $this->assertSame(['error', 'error'], $this->messageLevels);
    }

    public function testLoginNeedsAcl(): void
    {
        global $conf;
        $conf['useacl'] = 0;

        $this->assertSame('show', $this->dispatch('login', ['id' => 'wiki:syntax']));
    }

    public function testAuthTokenNeedsNoPagePermission(): void
    {
        $this->login();

        $this->assertSame(
            'profile',
            $this->dispatch('authtoken', ['id' => 'private:page', 'sectok' => getSecurityToken()])
        );
        $this->assertSame([], $this->messages);
    }

    public function testFatalLoopsAnswerWithServerError(): void
    {
        global $conf;
        $conf['disableactions'] = 'show';

        try {
            $this->dispatch('show');
            $this->fail('No FatalException thrown');
        } catch (FatalException $e) {
            $this->assertSame(500, $e->getCode());
        }
    }

    public function testTooManyTransitionsAnswerWithServerError(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('ACTION_ACT_PREPROCESS', 'BEFORE', null, function (Event $event) {
            throw new ActionException($event->data === 'recent' ? 'index' : 'recent');
        });

        $this->expectException(FatalException::class);
        $this->expectExceptionCode(500);
        $this->dispatch('recent');
    }

    public function testUnhandledPluginActionFinishesEvent(): void
    {
        global $EVENT_HANDLER;
        $after = false;
        $EVENT_HANDLER->register_hook('ACTION_ACT_PREPROCESS', 'BEFORE', null, function (Event $event) {
            $event->preventDefault();
        });
        $EVENT_HANDLER->register_hook('TPL_ACT_UNKNOWN', 'AFTER', null, function () use (&$after) {
            $after = true;
        });
        $this->dispatch('myplugin');
        $this->content();

        $this->assertTrue($after);
        $this->assertSame(['error'], $this->messageLevels);
    }

    public function testRouterIsKeptUntilReinitialized(): void
    {
        $this->dispatch('recent');

        $this->assertSame($this->router, ActionRouter::getInstance());
        $this->assertNotSame($this->router, ActionRouter::getInstance(true));
    }

    public function testPreprocessEventIsFinished(): void
    {
        global $EVENT_HANDLER;
        $after = [];
        $EVENT_HANDLER->register_hook('ACTION_ACT_PREPROCESS', 'AFTER', null, function (Event $event) use (&$after) {
            $after[] = $event->data;
        });

        $this->dispatch('recent');
        $this->assertSame(['recent'], $after);
    }

    public function testUnexpectedErrorsAnswerWithServerError(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('ACTION_ACT_PREPROCESS', 'BEFORE', null, function () {
            throw new \RuntimeException('broken plugin');
        });
        http_response_code(200);

        try {
            $this->dispatch('recent');
            $this->fail('No exception thrown');
        } catch (\RuntimeException) {
            $this->assertSame(500, http_response_code());
        }
    }
}
