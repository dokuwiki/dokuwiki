<?php

namespace dokuwiki\test\Remote;

use dokuwiki\Extension\PluginController;
use dokuwiki\Extension\RemotePlugin;
use dokuwiki\Remote\Api;
use dokuwiki\test\Remote\Mock\TestPlugin2;
use DokuWikiTest;

class ApiPluginLoadingTest extends DokuWikiTest
{
    public function testBrokenRemotePluginsAreSkipped(): void
    {
        global $plugin_controller;
        $broken = new class extends RemotePlugin {
            public function getMethods()
            {
                throw new \ReflectionException('no docs');
            }
        };
        $controller = $this->createStub(PluginController::class);
        $controller->method('getList')->willReturn(['notremote', 'broken', 'working']);
        $controller->method('load')->willReturnCallback(static fn($type, $name) => match ($name) {
            'notremote' => new \stdClass(),
            'broken' => $broken,
            default => new TestPlugin2(),
        });
        $plugin_controller = $controller;

        // plugins are loaded in alphabetical order
        $this->expectLogMessage('Remote Plugin broken failed to return methods');
        $this->expectLogMessage('Remote Plugin notremote does not implement dokuwiki\Extension\RemotePlugin');

        $this->assertSame(['plugin.working.commented'], array_keys((new Api())->getPluginMethods()));
    }
}
