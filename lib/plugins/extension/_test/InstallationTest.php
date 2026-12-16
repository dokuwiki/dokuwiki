<?php

namespace dokuwiki\plugin\extension\test;

use dokuwiki\plugin\extension\Exception as ExtensionException;
use dokuwiki\plugin\extension\Extension;
use dokuwiki\plugin\extension\Installer;
use PHPUnit\Framework\Attributes\Group;

/**
 * Installing, updating, uninstalling, enabling and disabling extensions
 */
#[Group('plugin_extension')]
#[Group('plugins')]
class InstallationTest extends ExtensionTestCase
{
    protected function expectExtensionException(string $langKey, string|int ...$context): void
    {
        $this->expectException(ExtensionException::class);
        $this->expectExceptionMessage($this->lang($langKey, ...$context));
    }

    /**
     * @return string[] the keys in the manager.dat
     */
    protected function managerKeys(string $base): array
    {
        $lines = (array)file(DOKU_PLUGIN . $base . '/manager.dat', FILE_IGNORE_NEW_LINES);
        return array_map(static fn($line) => explode('=', (string)$line)[0], $lines);
    }

    public function testInstallWithDependency(): void
    {
        $installer = new Installer();
        $installer->installFromId('dwtestalpha');

        // the dependency is installed first
        $this->assertSame(
            ['dwtestbeta' => Installer::STATUS_INSTALLED, 'dwtestalpha' => Installer::STATUS_INSTALLED],
            $installer->getProcessed()
        );
        $this->assertSame('// alpha', file_get_contents(DOKU_PLUGIN . 'dwtestalpha/script.js'));
        $this->assertFileExists(DOKU_PLUGIN . 'dwtestbeta/style.css');

        $this->assertSame(['downloadurl', 'installed'], $this->managerKeys('dwtestalpha'));
        $this->assertSame(
            $this->downloadUrl('dwtestbeta.zip'),
            Extension::createFromId('dwtestbeta')->getManager()->getDownloadURL()
        );

        $extension = Extension::createFromId('dwtestalpha');
        $this->assertTrue($extension->isInstalled());
        $this->assertSame('2026-11-01', $extension->getInstalledVersion());
        $this->assertTrue($extension->isUpdateAvailable());
        $this->assertNotNull($extension->getManager()->getInstallDate());
    }

    public function testInstalledExtensionsAreSkippedWithoutOverwrite(): void
    {
        (new Installer())->installFromId('dwtestbeta');

        $installer = new Installer();
        $installer->installFromId('dwtestbeta');
        $this->assertSame(['dwtestbeta' => Installer::STATUS_SKIPPED], $installer->getProcessed());

        // installed dependencies are not updated either
        $installer = new Installer(true);
        $installer->installFromId('dwtestalpha');
        $this->assertSame(['dwtestalpha' => Installer::STATUS_INSTALLED], $installer->getProcessed());
    }

    public function testUpdateRemovesDeletedFiles(): void
    {
        (new Installer())->installFromUrl($this->downloadUrl('dwtestalpha.tgz'));
        $this->assertFileExists(DOKU_PLUGIN . 'dwtestalpha/old.js');

        $installer = new Installer(true);
        $installer->installFromUrl($this->downloadUrl('dwtestalpha-next.tar.gz'));

        $this->assertSame(['dwtestalpha' => Installer::STATUS_UPDATED], $installer->getProcessed());
        $this->assertSame('// alpha, next version', file_get_contents(DOKU_PLUGIN . 'dwtestalpha/script.js'));
        $this->assertFileDoesNotExist(DOKU_PLUGIN . 'dwtestalpha/old.js');
        $this->assertSame(['downloadurl', 'installed', 'updated'], $this->managerKeys('dwtestalpha'));
        // the repository still announces the first archive
        $this->assertTrue(Extension::createFromId('dwtestalpha')->hasChangedURL());
        $this->assertSame('2026-12-01', Extension::createFromId('dwtestalpha')->getInstalledVersion());

        // deleted.files can't reach outside the extension
        global $config_cascade;
        $this->assertFileExists(reset($config_cascade['main']['local']));
    }

    public function testInstallTemplate(): void
    {
        $installer = new Installer();
        $installer->installFromId('template:dwtesttpl');

        $this->assertSame(['template:dwtesttpl' => Installer::STATUS_INSTALLED], $installer->getProcessed());
        $this->assertFileExists(DOKU_INC . 'lib/tpl/dwtesttpl/style.ini');
        $this->assertSame(['Template'], Extension::createFromId('template:dwtesttpl')->getComponentTypes());
    }

    public function testInstallArchiveWithSeveralExtensions(): void
    {
        $installer = new Installer();
        $installer->installFromUrl($this->downloadUrl('dwtestmulti.zip'));

        $processed = $installer->getProcessed();
        ksort($processed);
        $this->assertSame(
            ['dwtestmultione' => Installer::STATUS_INSTALLED, 'dwtestmultitwo' => Installer::STATUS_INSTALLED],
            $processed
        );
        $this->assertDirectoryExists(DOKU_PLUGIN . 'dwtestmultione');
        $this->assertDirectoryExists(DOKU_PLUGIN . 'dwtestmultitwo');
    }

    public function testInstallArchiveWithoutInfoFile(): void
    {
        $installer = new Installer();
        $installer->installFromUrl($this->downloadUrl('dwtestnoinfo.tgz'));

        // named after the directory in the archive
        $this->assertSame(['dwtestnoinfo-main' => Installer::STATUS_INSTALLED], $installer->getProcessed());
        $this->assertFileExists(DOKU_PLUGIN . 'dwtestnoinfo-main/script.js');
    }

    public function testDownloadUsesAttachmentName(): void
    {
        $installer = new Installer();
        $archive = $installer->downloadArchive(self::$server->url . '/attachment');

        $this->assertSame('dwtestbeta', basename($archive));
        $this->assertFileEquals(self::$archives . '/dwtestbeta.zip', $archive);
    }

    public function testDownloadRejectsOtherSchemes(): void
    {
        $this->expectExtensionException('error_badurl');
        (new Installer())->downloadArchive('ftp://example.com/dwtestbeta.zip');
    }

    public function testDownloadFailure(): void
    {
        $url = $this->downloadUrl('missing.tgz');
        $this->expectExtensionException('error_download', $url, '', 404);
        (new Installer())->installFromUrl($url);
    }

    public function testBrokenArchive(): void
    {
        $this->expectException(ExtensionException::class);
        try {
            (new Installer())->installFromUrl($this->downloadUrl('broken.tgz'));
        } finally {
            $this->assertSame([], (array)glob(DOKU_PLUGIN . 'dwtest*'));
        }
    }

    public function testExtensionWithoutDownloadUrl(): void
    {
        $this->expectExtensionException('error_nourl', 'dwtestnourl');
        (new Installer())->installFromId('dwtestnourl');
    }

    public function testPhpRequirementIsChecked(): void
    {
        $installer = new Installer();
        try {
            $installer->installFromUrl($this->downloadUrl('dwtestphp.tgz'));
            $this->fail('the PHP requirement was not checked');
        } catch (ExtensionException $e) {
            $this->assertStringContainsString('99.0', $e->getMessage());
        }
        $this->assertDirectoryDoesNotExist(DOKU_PLUGIN . 'dwtestphp');
        $this->assertSame([], $installer->getProcessed());
    }

    public function testFailedUpload(): void
    {
        $_FILES['upload'] = ['name' => 'dwtestbeta.zip', 'tmp_name' => '', 'error' => UPLOAD_ERR_NO_FILE];
        $this->expectExtensionException('msg_upload_failed', UPLOAD_ERR_NO_FILE);
        (new Installer())->installFromUpload('upload');
    }

    public function testUploadMustBeAnUploadedFile(): void
    {
        $_FILES['upload'] = [
            'name' => 'dwtestbeta.zip',
            'tmp_name' => self::$archives . '/dwtestbeta.zip',
            'error' => 0,
        ];
        $this->expectExtensionException('msg_upload_failed', 'move failed');
        (new Installer())->installFromUpload('upload');
    }

    public function testUninstall(): void
    {
        (new Installer())->installFromId('dwtestbeta');

        $installer = new Installer();
        $installer->uninstall(Extension::createFromId('dwtestbeta'));

        $this->assertSame(['dwtestbeta' => Installer::STATUS_REMOVED], $installer->getProcessed());
        $this->assertDirectoryDoesNotExist(DOKU_PLUGIN . 'dwtestbeta');
    }

    public function testUninstallNotInstalled(): void
    {
        $this->expectExtensionException('error_notinstalled', 'dwtestbeta');
        (new Installer())->uninstall(Extension::createFromId('dwtestbeta'));
    }

    public function testUninstallProtected(): void
    {
        $this->expectExtensionException('error_uninstall_protected', 'authplain');
        (new Installer())->uninstall(Extension::createFromId('authplain'));
    }

    public function testUninstallWithDependants(): void
    {
        (new Installer())->installFromId('dwtestalpha');
        $this->registerPlugins('dwtestalpha', 'dwtestbeta');

        try {
            $this->expectExtensionException('error_uninstall_dependants', 'dwtestbeta', 'dwtestalpha');
            (new Installer())->uninstall(Extension::createFromId('dwtestbeta'));
        } finally {
            $this->assertDirectoryExists(DOKU_PLUGIN . 'dwtestbeta');
        }
    }

    public function testDisableAndEnable(): void
    {
        global $config_cascade;
        $localPlugins = end($config_cascade['plugins']['local']);
        (new Installer())->installFromId('dwtestbeta');
        $this->registerPlugins('dwtestbeta');
        $extension = Extension::createFromId('dwtestbeta');
        $this->assertTrue($extension->isEnabled());

        $extension->toggle();
        $this->assertFalse($extension->isEnabled());
        $this->assertStringContainsString("\$plugins['dwtestbeta'] = 0;", (string)file_get_contents($localPlugins));

        $extension->toggle();
        $this->assertTrue($extension->isEnabled());
        $this->assertStringNotContainsString("'dwtestbeta'", (string)file_get_contents($localPlugins));
    }

    public function testEnableErrors(): void
    {
        $installer = new Installer();
        $cases = [
            ['error_notinstalled', 'dwtestbeta', fn() => $installer->enable(Extension::createFromId('dwtestbeta'))],
            ['error_notinstalled', 'dwtestbeta', fn() => $installer->disable(Extension::createFromId('dwtestbeta'))],
            ['error_alreadyenabled', 'extension', fn() => $installer->enable(Extension::createFromId('extension'))],
            ['error_disable_protected', 'authplain', fn() => $installer->disable(Extension::createFromId('authplain'))],
            ['notimplemented', '', fn() => $installer->enable(Extension::createFromId('template:dokuwiki'))],
            ['notimplemented', '', fn() => $installer->disable(Extension::createFromId('template:dokuwiki'))],
        ];

        foreach ($cases as [$key, $id, $action]) {
            try {
                $action();
                $this->fail("$key was not thrown");
            } catch (ExtensionException $e) {
                $this->assertSame($this->lang($key, $id), $e->getMessage(), $key);
            }
        }

        global $plugin_controller;
        $plugin_controller->disable('acl');
        try {
            $installer->disable(Extension::createFromId('acl'));
            $this->fail('error_alreadydisabled was not thrown');
        } catch (ExtensionException $e) {
            $this->assertSame($this->lang('error_alreadydisabled', 'acl'), $e->getMessage());
        }
    }

    public function testDisableWithDependants(): void
    {
        (new Installer())->installFromId('dwtestalpha');
        $this->registerPlugins('dwtestalpha', 'dwtestbeta');

        $this->expectExtensionException('error_disable_dependants', 'dwtestbeta', 'dwtestalpha');
        Extension::createFromId('dwtestbeta')->disable();
    }

    public function testExtensionActions(): void
    {
        $extension = Extension::createFromId('dwtestbeta');

        $extension->installOrUpdate();
        $this->assertTrue($extension->isInstalled());

        $extension->uninstall();
        $this->assertFalse($extension->isInstalled());
    }
}
