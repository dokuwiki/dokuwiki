<?php

use dokuwiki\test\mock\AuthPlugin;
use dokuwiki\test\mock\MessageCollector;

/**
 * Update messages, message visibility, runtime information and debug helpers of inc/infoutils.php
 */
class InfoUtilsTest extends DokuWikiTest
{
    use MessageCollector;

    public function setUp(): void
    {
        parent::setUp();
        global $updateVersion;
        $updateVersion = '58';
        $this->collectMessages();
    }

    private function updateCache(): string
    {
        global $updateVersion;
        return getCacheName($updateVersion, '.updmsg');
    }

    public function testCachedUpdateMessagesAreShown(): void
    {
        global $conf, $INFO;
        $conf['updatecheck'] = 1;
        $conf['useacl'] = 1;
        $INFO['ismanager'] = true;
        // fresh cache, nothing is downloaded
        io_saveFile($this->updateCache(), "First message\n%\nSecond message");
        touch($this->updateCache(), time() + 60);
        clearstatcache();

        checkUpdateMessages();

        $this->assertSame(['First message', 'Second message'], $this->messages);
        $this->assertSame(['notify', 'notify'], $this->messageLevels);
    }

    public function testUpdateMessagesOnlyForManagersWhenEnabled(): void
    {
        global $conf, $INFO;
        io_saveFile($this->updateCache(), 'A message');
        touch($this->updateCache(), time() + 60);
        clearstatcache();

        $conf['updatecheck'] = 0;
        checkUpdateMessages();

        $conf['updatecheck'] = 1;
        $conf['useacl'] = 1;
        $INFO['ismanager'] = false;
        checkUpdateMessages();

        $this->assertSame([], $this->messages);
    }

    public function testMessageVisibility(): void
    {
        global $INFO, $auth;
        $auth = new AuthPlugin();
        $INFO = ['userinfo' => ['name' => 'Jane'], 'ismanager' => true, 'isadmin' => false];

        $this->assertTrue(info_msg_allowed(['msg' => 'x']));
        $this->assertTrue(info_msg_allowed(['msg' => 'x', 'allow' => MSG_PUBLIC]));
        $this->assertTrue(info_msg_allowed(['msg' => 'x', 'allow' => MSG_USERS_ONLY]));
        $this->assertTrue(info_msg_allowed(['msg' => 'x', 'allow' => MSG_MANAGERS_ONLY]));
        $this->assertFalse(info_msg_allowed(['msg' => 'x', 'allow' => MSG_ADMINS_ONLY]));

        $INFO = ['userinfo' => [], 'ismanager' => false, 'isadmin' => false];
        $this->assertFalse(info_msg_allowed(['msg' => 'x', 'allow' => MSG_USERS_ONLY]));

        $auth = null;
        $this->assertFalse(info_msg_allowed(['msg' => 'x', 'allow' => MSG_USERS_ONLY]));
        $this->assertTrue(info_msg_allowed(['msg' => 'x', 'allow' => MSG_PUBLIC]));
    }

    public function testRuntimeVersions(): void
    {
        $versions = getRuntimeVersions();

        $this->assertSame('PHP ' . PHP_VERSION, $versions['php']);
        $this->assertSame(php_uname('s') . ' ' . php_uname('r'), $versions['os']);
        $this->assertSame(PHP_SAPI, $versions['sapi']);
        $osRelease = getOsRelease();
        if (isset($osRelease['PRETTY_NAME'])) {
            $this->assertSame($osRelease['PRETTY_NAME'], $versions['dist']);
        }
        if (file_exists('/etc/os-release')) {
            $this->assertArrayHasKey('ID', $osRelease);
        }
    }

    public function testDbg(): void
    {
        ob_start();
        dbg(['a' => '<b>']); // @phpstan-ignore argument.type
        dbg('hidden', true);
        $output = (string)ob_get_clean();

        $this->assertStringContainsString(
            '<pre class="dbg">Array' . "\n(\n    [a] =&gt; &lt;b&gt;\n)\n</pre>",
            $output
        );
        $this->assertStringEndsWith("<!--\nhidden\n-->", $output);
    }

    public function testBacktrace(): void
    {
        $trace = $this->backtraceFrom('arg', [1], null, new stdClass());
        $lines = explode("\n", $trace);

        $this->assertStringStartsWith(
            self::class . '->backtraceFrom("arg", [Array], [NULL], [Object stdClass]) called at ' . __FILE__,
            end($lines)
        );
    }

    /**
     * @param int[] $array
     */
    private function backtraceFrom(string $string, array $array, mixed $null, object $object): string
    {
        return dbg_backtrace();
    }

    public function testDebugGuardHidesSensitiveData(): void
    {
        $data = [
            'title' => 'kept',
            'password' => 'secret',
            'nested' => ['mailguard' => 'x', 'other' => 'kept', 'deeper' => ['authtype' => 'x']],
            'proxy' => ['host' => 'x'],
        ];

        debug_guard($data);

        $this->assertSame([
            'title' => 'kept',
            'password' => '***',
            'nested' => ['mailguard' => '***', 'other' => 'kept', 'deeper' => ['authtype' => '***']],
            'proxy' => '***',
        ], $data);
    }

    public function testCheckReportsEnvironment(): void
    {
        global $INFO, $ID;
        $ID = 'wiki:syntax';
        $INFO = pageinfo();
        $INFO['isadmin'] = true;
        $INFO['ismanager'] = true;

        check();

        $this->assertNotSame([], $this->messages);
        $this->assertContains('PHP version ' . phpversion(), $this->messages);
    }
}
