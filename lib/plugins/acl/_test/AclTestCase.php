<?php

namespace dokuwiki\plugin\acl\test;

use dokuwiki\Input\Input;
use dokuwiki\test\mock\AuthRecordingPlugin;
use dokuwiki\test\mock\MessageCollector;
use DokuWikiTest;

/**
 * Common setup for the ACL plugin tests: an admin user and a known ACL file
 */
abstract class AclTestCase extends DokuWikiTest
{
    use MessageCollector;

    protected const HEADER = "# acl.auth.php\n# managed by the ACL plugin\n";

    protected const RULES = "*\t@ALL\t1\n" .
        "*\t@user\t8\n" .
        "wiki:*\t@editors\t16\n" .
        "wiki:syntax\tjane\t2\n" .
        "start\tjohn%2edoe\t1 # a comment\n";

    protected string $aclFile;

    public function setUp(): void
    {
        parent::setUp();
        global $auth, $conf, $config_cascade, $ID, $USERINFO;

        $auth = new AuthRecordingPlugin();
        $conf['useacl'] = 1;
        $conf['superuser'] = 'acladmin';
        $conf['manager'] = 'boss';
        $_SERVER['REMOTE_USER'] = 'acladmin';
        $USERINFO = ['grps' => []];
        $ID = 'wiki:syntax';

        $this->aclFile = DOKU_TMP_DATA . 'acl-plugin-test.auth.php';
        file_put_contents($this->aclFile, self::HEADER . self::RULES);
        $config_cascade['acl']['default'] = $this->aclFile;
        $this->collectMessages();
    }

    public function tearDown(): void
    {
        @unlink($this->aclFile);
        parent::tearDown();
    }

    /**
     * Simulate a POST request
     *
     * @param array<string, mixed> $request
     */
    protected function request(array $request): void
    {
        global $INPUT;
        $_REQUEST = $request;
        $_POST = $request;
        $INPUT = new Input();
    }

    /**
     * Load the admin plugin and run handle() for the given request
     *
     * @param array<string, mixed> $request
     */
    protected function handle(array $request): \admin_plugin_acl
    {
        $this->request($request);
        $acl = new \admin_plugin_acl();
        $acl->handle();
        return $acl;
    }

    protected function aclFileContent(): string
    {
        return (string)file_get_contents($this->aclFile);
    }

    protected function render(callable $output): string
    {
        ob_start();
        $output();
        return (string)ob_get_clean();
    }
}
