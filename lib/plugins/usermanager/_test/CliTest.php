<?php

namespace dokuwiki\plugin\usermanager\test;

use admin_plugin_usermanager;
use auth_plugin_authplain;
use dokuwiki\test\mock\AuthRecordingPlugin;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use splitbrain\phpcli\Colors;
use splitbrain\phpcli\Exception;
use splitbrain\phpcli\Options;

/**
 * The commands of bin/plugin.php usermanager (main() exits, so the commands are called directly)
 *
 * The bundled php-cli still has implicitly nullable parameters, which PHP 8.4 reports when loading it.
 */
#[IgnoreDeprecations('Implicitly marking parameter \$\w+ as nullable is deprecated')]
#[Group('plugin_usermanager')]
#[Group('plugins')]
class CliTest extends DokuWikiTest
{
    protected RecordingCli $cli;

    protected auth_plugin_authplain $authplain;

    public function setUp(): void
    {
        parent::setUp();
        global $auth, $config_cascade;

        copy(DOKU_INC . '_test/conf/users.auth.php', $config_cascade['plainauth.users']['default']);
        $this->authplain = new auth_plugin_authplain();
        $auth = $this->authplain;

        $this->cli = new RecordingCli();
        $_SERVER['COLUMNS'] = '120'; // the table width, instead of asking tput
    }

    /**
     * @param mixed ...$args
     */
    protected function command(string $command, ...$args): int
    {
        $result = self::callInaccessibleMethod($this->cli, $command, $args);
        return is_int($result) ? $result : -1;
    }

    protected function lang(string $key): string
    {
        return (string)(new admin_plugin_usermanager())->getLang($key);
    }

    /**
     * @return array<string, mixed>|false
     */
    protected function storedUser(string $user): array|false
    {
        return (new auth_plugin_authplain())->getUserData($user);
    }

    public function testCommandsAreRegistered(): void
    {
        $colors = new Colors();
        $colors->disable(); // colored help on a TTY would not match the patterns
        $options = new Options($colors);
        self::callInaccessibleMethod($this->cli, 'setup', [$options]);

        $help = $options->help();
        foreach (['list', 'add', 'delete', 'addtogroup', 'removefromgroup'] as $command) {
            $this->assertMatchesRegularExpression('/^   ' . $command . '\b/m', $help);
        }
    }

    public function testListWithDetails(): void
    {
        $this->authplain->createUser('ford', 'secret', 'Ford Prefect', 'ford@example.com', ['user', 'crew']);

        ob_start();
        $this->assertSame(0, $this->command('cmdList', true));
        $list = (string)ob_get_clean();

        $this->assertMatchesRegularExpression('/^ford\s+Ford Prefect\s+ford@example.com\s+user, crew\s*$/m', $list);
        $this->assertMatchesRegularExpression('/^testuser\s+Arthur Dent\s+arthur@example.com\s*$/m', $list);
    }

    public function testListUnsupported(): void
    {
        global $auth;
        $auth = new AuthRecordingPlugin();

        $this->assertSame(1, $this->command('cmdList', false));
        $this->assertSame([['error', $this->lang('nosupport')]], $this->cli->log);
    }

    public function testAdd(): void
    {
        $this->assertSame(
            0,
            $this->command('cmdAdd', false, ['ford', 'ford@example.com', 'Ford Prefect', 'user, crew', 'towel'])
        );

        $this->assertSame([['success', $this->lang('add_ok')]], $this->cli->log);
        $this->assertSame(
            ['name' => 'Ford Prefect', 'mail' => 'ford@example.com', 'grps' => ['user', 'crew']],
            array_diff_key((array)$this->storedUser('ford'), ['pass' => ''])
        );
        $this->assertTrue((new auth_plugin_authplain())->checkPass('ford', 'towel'));
    }

    public function testAddFailures(): void
    {
        $this->assertSame(1, $this->command('cmdAdd', false, ['ford', 'ford@example.com', 'Ford Prefect', '', '']));
        $this->assertSame(
            [
                ['error', $this->lang('add_fail')],
                ['error', $this->lang('addUser_error_missing_pass')],
            ],
            $this->cli->log
        );

        $this->cli->log = [];
        $this->assertSame(1, $this->command('cmdAdd', false, ['testuser', 'a@example.com', 'Arthur', '', 'pass']));
        $this->assertSame(
            [
                ['error', $this->lang('add_fail')],
                ['error', $this->lang('addUser_error_create_event_failed')],
            ],
            array_slice($this->cli->log, -2)
        );
        $this->assertFalse($this->storedUser('ford'));
    }

    public function testAddWithLimitedBackend(): void
    {
        global $auth;
        $auth = new AuthRecordingPlugin(['addUser' => false]);
        $this->assertSame(1, $this->command('cmdAdd', false, ['ford', 'ford@example.com', 'Ford', '', 'towel']));
        $this->assertSame([['error', $this->lang('nosupport')]], $this->cli->log);

        $this->cli->log = [];
        $auth = new AuthRecordingPlugin(['addUser' => true, 'modPass' => false]);
        $this->assertSame(1, $this->command('cmdAdd', false, ['ford', 'ford@example.com', 'Ford', '', 'towel']));
        $this->assertSame(
            [
                ['error', $this->lang('add_fail')],
                ['error', $this->lang('addUser_error_modPass_disabled')],
            ],
            $this->cli->log
        );

        $this->assertSame(0, $this->command('cmdAdd', false, ['ford', 'ford@example.com', 'Ford', 'a,b', '']));
        $this->assertSame([['create', ['ford', '', 'Ford', 'ford@example.com']]], $auth->calls);
    }

    public function testDelete(): void
    {
        $this->authplain->createUser('ford', 'secret', 'Ford Prefect', 'ford@example.com');

        $this->assertSame(0, $this->command('cmdDelete', ['ford,testuser']));
        $this->assertFalse($this->storedUser('ford'));
        $this->assertFalse($this->storedUser('testuser'));
    }

    public function testDeleteFailures(): void
    {
        $this->assertSame(1, $this->command('cmdDelete', ['testuser,nobody']));
        $this->assertSame(
            [[
                'error',
                str_replace('%d', '1', $this->lang('delete_ok')) . ', ' .
                str_replace('%d', '1', $this->lang('delete_fail')),
            ]],
            $this->cli->log
        );

        global $auth;
        $auth = new AuthRecordingPlugin(['delUser' => false]);
        $this->cli->log = [];
        $this->assertSame(1, $this->command('cmdDelete', ['jane']));
        $this->assertSame([['error', $this->lang('nosupport')]], $this->cli->log);
    }

    public function testAddToGroup(): void
    {
        $this->authplain->createUser('ford', 'secret', 'Ford Prefect', 'ford@example.com', ['user']);

        $this->assertSame(0, $this->command('cmdAddToGroup', ['ford', 'crew, user,towel']));
        $this->assertSame([['success', $this->lang('update_ok')]], $this->cli->log);
        $this->assertSame(['user', 'crew', 'towel'], ((array)$this->storedUser('ford'))['grps']);

        // nothing to change
        $this->cli->log = [];
        $this->assertSame(0, $this->command('cmdAddToGroup', ['ford', 'crew']));
        $this->assertSame([], $this->cli->log);
    }

    public function testRemoveFromGroup(): void
    {
        $this->authplain->createUser('ford', 'secret', 'Ford Prefect', 'ford@example.com', ['user', 'crew', 'towel']);

        $this->assertSame(0, $this->command('cmdRemoveFromGroup', ['ford', 'towel,crew,nogroup']));
        $this->assertSame([['success', $this->lang('update_ok')]], $this->cli->log);
        $this->assertSame(['user'], ((array)$this->storedUser('ford'))['grps']);

        $this->cli->log = [];
        $this->assertSame(0, $this->command('cmdRemoveFromGroup', ['ford', 'nogroup']));
        $this->assertSame([], $this->cli->log);
    }

    public function testGroupChangesReportBackendFailures(): void
    {
        global $auth;
        $recording = new AuthRecordingPlugin(['modGroups' => true]);
        $recording->modResult = false;
        $recording->users['jane']['grps'] = ['user', 'crew'];
        $auth = $recording;

        $this->assertSame(1, $this->command('cmdAddToGroup', ['jane', 'towel']));
        $this->assertSame(1, $this->command('cmdRemoveFromGroup', ['jane', 'crew']));
        $this->assertSame(
            [['error', $this->lang('update_fail')], ['error', $this->lang('update_fail')]],
            $this->cli->log
        );
        $this->assertSame(
            [['modify', ['jane', ['grps' => ['user', 'crew', 'towel']]]], ['modify', ['jane', ['grps' => ['user']]]]],
            $recording->calls
        );
    }

    public function testErrorMessagesOfPluginsArePrinted(): void
    {
        global $MSG;
        $MSG = [['lvl' => 'error', 'msg' => 'plugin says no'], ['lvl' => 'info', 'msg' => 'ignored']];

        try {
            $this->command('cmdAdd', false, ['testuser', 'a@example.com', 'Arthur', '', 'pass']);
        } finally {
            $MSG = [];
        }

        $this->assertSame(['error', 'plugin says no'], $this->cli->log[0]);
        $this->assertNotContains(['error', 'ignored'], $this->cli->log);
    }

    /**
     * Parse a command line with the options the plugin registers
     *
     * @param string[] $args
     */
    private function parse(array $args): Options
    {
        global $argv;
        $saved = $argv;
        $argv = array_merge(['plugin.php'], $args);
        try {
            $colors = new Colors();
            $colors->disable();
            $options = new Options($colors);
            self::callInaccessibleMethod($this->cli, 'setup', [$options]);
            $options->parseOptions();
        } finally {
            $argv = $saved;
        }
        return $options;
    }

    /**
     * @return array<string, array{string[], bool}>
     */
    public static function provideCommandLines(): array
    {
        return [
            'add with login and mail' => [['add', 'ford', 'ford@example.com'], true],
            'add without mail' => [['add', 'ford'], false],
            'add without login' => [['add'], false],
            'delete' => [['delete', 'ford'], true],
            'delete without name' => [['delete'], false],
            'addtogroup' => [['addtogroup', 'ford', 'crew'], true],
            'addtogroup without group' => [['addtogroup', 'ford'], false],
            'addtogroup without name' => [['addtogroup'], false],
            'removefromgroup' => [['removefromgroup', 'ford', 'crew'], true],
            'removefromgroup without group' => [['removefromgroup', 'ford'], false],
            'removefromgroup without name' => [['removefromgroup'], false],
            'list' => [['list'], true],
        ];
    }

    /**
     * @param string[] $args
     */
    #[DataProvider('provideCommandLines')]
    public function testRequiredArguments(array $args, bool $valid): void
    {
        $options = $this->parse($args);

        if (!$valid) $this->expectException(Exception::class);
        $options->checkArguments();
        $this->assertSame($args[0], $options->getCmd());
    }

    public function testOptions(): void
    {
        $this->assertTrue($this->parse(['list', '-v'])->getOpt('verbose'));
        $add = $this->parse(['add', '-n', 'ford', 'ford@example.com']);
        $this->assertTrue($add->getOpt('notify'));
        $this->assertSame(['ford', 'ford@example.com'], $add->getArgs());
    }

    public function testHelp(): void
    {
        $help = $this->parse([])->help();

        $this->assertStringContainsString('Manage users for this DokuWiki instance', $help);
        foreach (['<name>', '<groups>', '<password>'] as $argument) {
            $this->assertStringContainsString($argument, $help);
        }
    }

    public function testGroupListsIgnoreEmptyEntries(): void
    {
        $this->assertSame(
            0,
            $this->command('cmdAdd', false, ['ford', 'ford@example.com', 'Ford', 'user,, crew,', 'towel'])
        );
        $this->assertSame(['user', 'crew'], ((array)$this->storedUser('ford'))['grps']);

        global $auth;
        $recording = new AuthRecordingPlugin(['modGroups' => true]);
        $auth = $recording;
        $this->assertSame(0, $this->command('cmdAddToGroup', ['jane', 'crew, ,']));
        $this->assertSame([['modify', ['jane', ['grps' => ['user', 'crew']]]]], $recording->calls);
    }

    public function testGroupChangeFailuresPrintPluginMessages(): void
    {
        global $MSG, $auth;
        $recording = new AuthRecordingPlugin(['modGroups' => true]);
        $recording->modResult = false;
        $recording->users['jane']['grps'] = ['user', 'crew'];
        $auth = $recording;

        foreach (['cmdAddToGroup', 'cmdRemoveFromGroup'] as $command) {
            $MSG = [['lvl' => 'error', 'msg' => 'plugin says no']];
            $this->cli->log = [];
            try {
                $this->command($command, ['jane', $command === 'cmdAddToGroup' ? 'towel' : 'crew']);
            } finally {
                $MSG = [];
            }
            $this->assertContains(['error', 'plugin says no'], $this->cli->log, $command);
        }
    }
}
