<?php

namespace dokuwiki\plugin\safefnrecode\test;

use dokuwiki\Extension\Event;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\Group;

/**
 * Renaming of files from the old safe file name encoding to the new post indicator
 */
#[Group('plugin_safefnrecode')]
#[Group('plugins')]
class ActionTest extends DokuWikiTest
{
    /** @var string[] */
    protected $pluginsEnabled = ['safefnrecode'];

    private const DIRS = ['datadir', 'olddir', 'metadir', 'mediadir'];

    public function setUp(): void
    {
        parent::setUp();
        global $conf;
        // every test needs its own markers and files
        self::setupDataDir();
        foreach (self::DIRS as $dir) {
            if (file_exists($conf[$dir] . '_safefn.recoded')) unlink($conf[$dir] . '_safefn.recoded');
        }
    }

    private function runIndexerTasks(): void
    {
        $data = [];
        (new Event('INDEXER_TASKS_RUN', $data))->advise_before();
    }

    public function testRegistersIndexerTask(): void
    {
        global $EVENT_HANDLER;
        $plugin = new \action_plugin_safefnrecode();
        $plugin->register($EVENT_HANDLER);

        $this->assertTrue($this->isRegistered($plugin, 'INDEXER_TASKS_RUN_BEFORE', 'handleIndexerTasksRun'));
    }

    public function testRecodesAllDirectories(): void
    {
        global $conf;
        $conf['fnencode'] = 'safe';
        io_saveFile($conf['datadir'] . '/sub/old%x.page.txt', 'text');
        io_saveFile($conf['metadir'] . '/old%x', 'meta');
        io_saveFile($conf['mediadir'] . '/plain.png', 'png');
        io_saveFile($conf['olddir'] . '/new%x]already.txt', 'attic');

        $this->runIndexerTasks();

        $this->assertFileExists($conf['datadir'] . '/sub/old%x]page.txt');
        $this->assertFileExists($conf['metadir'] . '/old%x]');
        $this->assertFileExists($conf['mediadir'] . '/plain.png');
        $this->assertFileExists($conf['olddir'] . '/new%x]already.txt');
        foreach (self::DIRS as $dir) {
            $this->assertFileExists($conf[$dir] . '_safefn.recoded', $dir);
        }
    }

    public function testRecodesOnlyOnce(): void
    {
        global $conf;
        $conf['fnencode'] = 'safe';
        $this->runIndexerTasks();
        foreach (self::DIRS as $dir) {
            io_saveFile($conf[$dir] . '/late%x.file.txt', 'text');
        }

        $this->runIndexerTasks();

        foreach (self::DIRS as $dir) {
            $this->assertFileExists($conf[$dir] . '/late%x.file.txt', $dir);
        }
    }

    public function testOnlyForSafeEncoding(): void
    {
        global $conf;
        $conf['fnencode'] = 'url';
        io_saveFile($conf['datadir'] . '/old%x.page.txt', 'text');

        $this->runIndexerTasks();

        $this->assertFileExists($conf['datadir'] . '/old%x.page.txt');
        $this->assertFileDoesNotExist($conf['datadir'] . '_safefn.recoded');
    }

    /**
     * Whether the given object handles the event
     */
    private function isRegistered(object $plugin, string $hook, string $method): bool
    {
        global $EVENT_HANDLER;
        /** @var array<string, array<int, list<array{mixed, mixed, mixed}>>> $hooks */
        $hooks = $EVENT_HANDLER->getEventHandlers();
        foreach ($hooks[$hook] ?? [] as $handlers) {
            foreach ($handlers as [$object, $name]) {
                if ($object === $plugin && $name === $method) return true;
            }
        }
        return false;
    }
}
