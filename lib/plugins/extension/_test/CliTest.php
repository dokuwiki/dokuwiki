<?php

namespace dokuwiki\plugin\extension\test;

use dokuwiki\plugin\extension\Extension;
use dokuwiki\plugin\extension\Installer;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;
use splitbrain\phpcli\Colors;
use splitbrain\phpcli\Options;

/**
 * The commands of bin/plugin.php extension (main() exits, so the commands are called directly)
 *
 * The bundled php-cli still has implicitly nullable parameters, which PHP 8.4 reports when loading it.
 */
#[IgnoreDeprecations('Implicitly marking parameter \$\w+ as nullable is deprecated')]
#[Group('plugin_extension')]
#[Group('plugins')]
class CliTest extends ExtensionTestCase
{
    protected RecordingCli $cli;

    public function setUp(): void
    {
        parent::setUp();
        $this->cli = new RecordingCli();
        $_SERVER['COLUMNS'] = '160'; // the table width, instead of asking tput
    }

    /**
     * @param mixed ...$args
     * @return array{int, string} exit code and output
     */
    protected function command(string $command, ...$args): array
    {
        ob_start();
        $result = self::callInaccessibleMethod($this->cli, $command, $args);
        return [is_int($result) ? $result : -1, (string)ob_get_clean()];
    }

    public function testCommandsAreRegistered(): void
    {
        $colors = new Colors();
        $colors->disable(); // colored help on a TTY would not match the patterns
        $options = new Options($colors);
        self::callInaccessibleMethod($this->cli, 'setup', [$options]);

        $help = $options->help();
        foreach (['search', 'list', 'upgrade', 'install', 'uninstall', 'enable', 'disable'] as $command) {
            $this->assertMatchesRegularExpression('/^   ' . $command . '\b/m', $help);
        }
    }

    public function testList(): void
    {
        (new Installer())->installFromUrl($this->downloadUrl('dwtestalpha.tgz'));
        global $plugin_controller;
        $plugin_controller->disable('acl');

        [$code, $output] = $this->command('cmdList', false, '');

        $this->assertSame(0, $code);
        $this->assertMatchesRegularExpression(
            '/^extension\s+b\s+<bundled>\s+Extension Manager by Andreas Gohr\s*$/m',
            $output
        );
        $this->assertMatchesRegularExpression('/^acl\s+bd\s+<bundled>/m', $output);
        $this->assertMatchesRegularExpression(
            '/^dwtestalpha\s+iud\S*\s+2026-11-01\s+Dwtestalpha by Alice Example\s*$/m',
            $output
        );
        $this->assertMatchesRegularExpression('/^template:dokuwiki\s+b\s+<bundled>/m', $output);

        [, $output] = $this->command('cmdList', true, 'd');
        $this->assertMatchesRegularExpression('/^acl\s+bd/m', $output);
        $this->assertMatchesRegularExpression('/^\s+Test extension dwtestalpha\s*$/m', $output);
        $this->assertDoesNotMatchRegularExpression('/^extension\s/m', $output);
    }

    public function testSearch(): void
    {
        [$code, $output] = $this->command('cmdSearch', 'test plugin', true, 1);

        $this->assertSame(0, $code);
        $this->assertSame(1, preg_match_all('/^dwtest\w+\s/m', $output));

        [, $output] = $this->command('cmdSearch', 'insecure', true, 0);
        $this->assertMatchesRegularExpression(
            '/^dwtestinsecure\s+SE\s+2026-09-01\s+Insecure Test Plugin by Eve Example/m',
            $output
        );
        $this->assertStringContainsString('S Security Issue: XSS in the toolbar', $output);
        $this->assertStringContainsString('A plugin with known problems', $output);
    }

    public function testInstallByIdAndUrl(): void
    {
        [$code] = $this->command('cmdInstall', ['dwtestbeta', $this->downloadUrl('dwtesttpl.tar')]);

        $this->assertSame(0, $code);
        $this->assertSame(
            [
                ['success', $this->lang('msg_install_success', 'dwtestbeta')],
                ['success', $this->lang('msg_install_success', 'template:dwtesttpl')],
            ],
            $this->cli->log
        );

        $this->cli->log = [];
        $this->command('cmdInstall', ['dwtestbeta']);
        $this->assertSame([['success', $this->lang('msg_update_success', 'dwtestbeta')]], $this->cli->log);
    }

    public function testInstallFailuresAreCounted(): void
    {
        [$code] = $this->command('cmdInstall', ['dwtestnourl', $this->downloadUrl('broken.tgz'), 'dwtestbeta']);

        $this->assertSame(2, $code);
        $this->assertSame(['error', $this->lang('error_nourl', 'dwtestnourl')], $this->cli->log[0]);
        $this->assertSame('error', $this->cli->log[1][0]);
        $this->assertSame(['success', $this->lang('msg_install_success', 'dwtestbeta')], $this->cli->log[2]);
    }

    public function testUpgrade(): void
    {
        (new Installer())->installFromUrl($this->downloadUrl('dwtestalpha.tgz'));
        (new Installer())->installFromUrl($this->downloadUrl('dwtestbeta.zip'));
        io_saveFile(DOKU_PLUGIN . 'dwtestbeta/.git/HEAD', "ref: refs/heads/main\n");

        [$code] = $this->command('cmdUpgrade', false);

        // only the outdated alpha, beta is up to date and under git control
        $this->assertSame(0, $code);
        $this->assertSame([['success', $this->lang('msg_update_success', 'dwtestalpha')]], $this->cli->log);
    }

    public function testUninstall(): void
    {
        (new Installer())->installFromId('dwtestbeta');

        [$code] = $this->command('cmdUnInstall', ['dwtestbeta', 'dwtestbeta']);

        $this->assertSame(1, $code);
        $this->assertSame(
            [
                ['success', $this->lang('msg_delete_success', 'dwtestbeta')],
                ['error', $this->lang('error_notinstalled', 'dwtestbeta')],
            ],
            $this->cli->log
        );
        $this->assertDirectoryDoesNotExist(DOKU_PLUGIN . 'dwtestbeta');
    }

    public function testEnableAndDisable(): void
    {
        (new Installer())->installFromId('dwtestbeta');
        $this->registerPlugins('dwtestbeta');

        [$code] = $this->command('cmdEnable', false, ['dwtestbeta', 'authplain']);
        $this->assertSame(1, $code);
        $this->assertSame(
            [
                ['success', $this->lang('msg_disabled', 'dwtestbeta')],
                ['error', $this->lang('error_disable_protected', 'authplain')],
            ],
            $this->cli->log
        );
        $this->assertFalse(Extension::createFromId('dwtestbeta')->isEnabled());

        $this->cli->log = [];
        [$code] = $this->command('cmdEnable', true, ['dwtestbeta']);
        $this->assertSame(0, $code);
        $this->assertSame([['success', $this->lang('msg_enabled', 'dwtestbeta')]], $this->cli->log);
        $this->assertTrue(Extension::createFromId('dwtestbeta')->isEnabled());
    }
}
