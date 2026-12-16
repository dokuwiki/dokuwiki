<?php

namespace dokuwiki\test\Action;

use dokuwiki\Action\Exception\ActionException;
use dokuwiki\ActionRouter;
use dokuwiki\Input\Input;
use dokuwiki\test\mock\AuthRecordingPlugin;
use dokuwiki\test\mock\MessageCollector;
use DokuWikiTest;
use TestRequest;

/**
 * Runs requests through the ActionRouter the way doku.php does
 *
 * The auth backend is an AuthRecordingPlugin with the users jane (group user)
 * and admin (group admin), nobody is logged in by default.
 */
abstract class ActionTestCase extends DokuWikiTest
{
    use MessageCollector;

    protected AuthRecordingPlugin $authPlugin;

    protected ActionRouter $router;

    public function setUp(): void
    {
        parent::setUp();
        global $auth, $AUTH_ACL, $USERINFO, $conf;

        $this->authPlugin = new AuthRecordingPlugin([
            'addUser' => true,
            'delUser' => true,
            'modPass' => true,
            'modName' => true,
            'modMail' => true,
        ]);
        $this->authPlugin->users['admin'] = [
            'pass' => 'secret',
            'name' => 'Admin',
            'mail' => 'admin@example.com',
            'grps' => ['admin', 'user'],
        ];
        $auth = $this->authPlugin;
        $conf['superuser'] = '@admin';
        $AUTH_ACL = [
            "*\t@ALL\t1",
            "*\t@user\t8",
            "private:*\t@ALL\t0",
        ];
        $USERINFO = null;
        unset($_SERVER['REMOTE_USER'], $_SESSION[DOKU_COOKIE], $_COOKIE[DOKU_COOKIE]);
        $this->collectMessages();
    }

    /**
     * Log in a user of the auth backend
     */
    protected function login(string $user = 'jane'): void
    {
        global $USERINFO;
        $_SERVER['REMOTE_USER'] = $user;
        $USERINFO = $this->authPlugin->getUserData($user);
    }

    /**
     * Prepare the request globals like doku.php does
     *
     * @param array<string, string> $params request parameters
     */
    protected function prepare(array $params = [], string $method = 'GET'): void
    {
        global $INPUT, $ID, $INFO, $QUERY, $REV, $IDX, $DATE, $RANGE, $TEXT, $PRE, $SUF, $SUM;

        $_SERVER['REQUEST_METHOD'] = $method;
        $_GET = $method === 'GET' ? $params : [];
        $_POST = $method === 'POST' ? $params : [];
        $_REQUEST = $params;
        $INPUT = new Input();

        $QUERY = trim($INPUT->str('q'));
        $ID = getID();
        $REV = $INPUT->int('rev');
        $IDX = $INPUT->str('idx');
        $DATE = $INPUT->int('date');
        $RANGE = $INPUT->str('range');
        $TEXT = $INPUT->post->has('wikitext') ? cleanText($INPUT->post->str('wikitext')) : null;
        $PRE = cleanText(substr($INPUT->post->str('prefix'), 0, -1));
        $SUF = cleanText($INPUT->post->str('suffix'));
        $SUM = $INPUT->post->str('summary');
        $INFO = pageinfo();
    }

    /**
     * Run an action through the router and return the action it ends up with
     *
     * @param array<string, string> $params request parameters
     */
    protected function dispatch(string $act, array $params = [], string $method = 'GET'): string
    {
        global $ACT;
        $this->prepare($params, $method);
        $ACT = $act;
        $this->router = ActionRouter::getInstance(true);
        return $ACT;
    }

    /**
     * The HTML the template shows for the action of the last dispatch()
     *
     * @phpstan-impure
     */
    protected function content(): string
    {
        ob_start();
        tpl_content(false);
        return (string)ob_get_clean();
    }

    /**
     * Run a step and return the URLs send_redirect() was called with
     *
     * @param callable(): mixed $step
     * @return string[]
     */
    protected function redirects(callable $step): array
    {
        // send_redirect() reports to the running TestRequest instead of exiting
        $recorder = new class extends TestRequest {
            /**
             * @param callable(): mixed $step
             * @return string[]
             */
            public function record(callable $step): array
            {
                self::$running = $this;
                try {
                    $step();
                } finally {
                    self::$running = null;
                }
                return $this->data['send_redirect'] ?? [];
            }
        };
        return $recorder->record($step);
    }

    /**
     * Call a step of an action and return the action it asks to continue with
     *
     * @param callable(): void $step
     */
    protected function newAction(callable $step): string
    {
        try {
            $step();
        } catch (ActionException $e) {
            return (string)$e->getNewAction();
        }
        $this->fail('No ActionException thrown');
    }
}
