<?php

namespace dokuwiki\plugin\extension\test;

use dokuwiki\Logger;
use dokuwiki\plugin\extension\Extension;
use dokuwiki\plugin\extension\ExtensionApiResponse;
use dokuwiki\Remote\AccessDeniedException;
use dokuwiki\Remote\Api;
use dokuwiki\Remote\RemoteException;
use PHPUnit\Framework\Attributes\Group;

/**
 * The plugin.extension.* API calls
 */
#[Group('plugin_extension')]
#[Group('plugins')]
class RemoteTest extends ExtensionTestCase
{
    protected Api $api;

    public function setUp(): void
    {
        parent::setUp();
        global $conf, $USERINFO;
        $conf['remote'] = 1;
        $conf['remoteuser'] = '';
        $conf['useacl'] = 1;
        // auth_isadmin() caches its result per user name and groups, so use names no other test uses
        $conf['superuser'] = '@dwtestremoteadmins';
        $_SERVER['REMOTE_USER'] = 'dwtestremoteadmin';
        $USERINFO = ['name' => 'Admin', 'mail' => 'admin@example.com', 'grps' => ['dwtestremoteadmins']];
        $this->api = new Api();
    }

    public function testListInstalledExtensions(): void
    {
        $list = $this->api->call('plugin.extension.list');

        $this->assertIsArray($list);
        $byId = [];
        foreach ($list as $response) {
            $this->assertInstanceOf(ExtensionApiResponse::class, $response);
            $byId[$response->id] = $response;
        }
        $this->assertArrayHasKey('template:dokuwiki', $byId);

        $extension = $byId['extension'];
        $this->assertSame('plugin', $extension->type);
        $this->assertSame('extension', $extension->base);
        $this->assertSame('Extension Manager', $extension->name);
        $this->assertSame('Andreas Gohr', $extension->author);
        $this->assertTrue($extension->isInstalled);
        $this->assertTrue($extension->isEnabled);
        $this->assertTrue($extension->isBundled);
        $this->assertFalse($extension->isGitControlled);
        $this->assertFalse($extension->updateAvailable);
        $this->assertContains('Admin', $extension->componentTypes);
        $this->assertSame('', $extension->downloadURL);
        $this->assertSame([], $extension->notices);
        $this->assertSame('extension', (string)$extension);
    }

    public function testSearch(): void
    {
        $result = $this->api->call('plugin.extension.search', ['query' => 'test plugin', 'max' => 2]);

        $this->assertIsArray($result);
        $this->assertCount(2, $result);

        $result = $this->api->call('plugin.extension.search', ['query' => 'insecure']);
        $this->assertIsArray($result);
        $insecure = $result[0];
        $this->assertInstanceOf(ExtensionApiResponse::class, $insecure);
        $this->assertSame('dwtestinsecure', $insecure->id);
        $this->assertFalse($insecure->isInstalled);
        $this->assertSame('2026-09-01', $insecure->lastUpdate);
        $this->assertContains('Security Issue: XSS in the toolbar', $insecure->notices);
    }

    public function testInstallDisableEnableUninstall(): void
    {
        $installed = $this->api->call('plugin.extension.install', ['extension' => 'dwtestalpha']);
        $this->assertSame(['dwtestbeta', 'dwtestalpha'], $installed);
        $this->registerPlugins('dwtestalpha', 'dwtestbeta');

        $this->assertTrue($this->api->call('plugin.extension.disable', ['extension' => 'dwtestalpha']));
        $this->assertFalse(Extension::createFromId('dwtestalpha')->isEnabled());
        $this->assertTrue($this->api->call('plugin.extension.enable', ['extension' => 'dwtestalpha']));
        $this->assertTrue(Extension::createFromId('dwtestalpha')->isEnabled());

        $this->assertTrue($this->api->call('plugin.extension.uninstall', ['extension' => 'dwtestalpha']));
        $this->assertDirectoryDoesNotExist(DOKU_PLUGIN . 'dwtestalpha');
        $this->assertDirectoryExists(DOKU_PLUGIN . 'dwtestbeta');
    }

    public function testErrorsAreThrown(): void
    {
        $this->expectException(RemoteException::class);
        $this->expectExceptionMessage('Extension dwtestbeta is not installed');
        Logger::getInstance()->expect('Extension dwtestbeta is not installed');
        $this->api->call('plugin.extension.uninstall', ['extension' => 'dwtestbeta']);
    }

    public function testOnlyAdminsMayUseTheApi(): void
    {
        global $USERINFO;
        $USERINFO['grps'] = ['user'];
        $calls = [
            'plugin.extension.list' => [],
            'plugin.extension.search' => ['query' => 'alpha'],
            'plugin.extension.enable' => ['extension' => 'dwtestbeta'],
            'plugin.extension.disable' => ['extension' => 'dwtestbeta'],
            'plugin.extension.install' => ['extension' => 'dwtestbeta'],
            'plugin.extension.uninstall' => ['extension' => 'dwtestbeta'],
        ];

        foreach ($calls as $method => $args) {
            try {
                $this->api->call($method, $args);
                $this->fail("$method is allowed for users");
            } catch (AccessDeniedException $e) {
                $this->assertSame(114, $e->getCode(), $method);
            }
        }
        $this->assertSame([], $this->requests());
    }
}
