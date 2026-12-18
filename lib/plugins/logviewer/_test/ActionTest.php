<?php

namespace dokuwiki\plugin\logviewer\test;

use dokuwiki\Extension\Event;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\Group;

/**
 * Pruning old log files once a day
 */
#[Group('plugin_logviewer')]
#[Group('plugins')]
class ActionTest extends DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        // the tests write their own log files
        self::setupDataDir();
    }

    private function prune(): void
    {
        $data = [];
        (new \action_plugin_logviewer())->pruneLogs(new Event('INDEXER_TASKS_RUN', $data), null);
    }

    public function testRegistersIndexerTask(): void
    {
        global $EVENT_HANDLER;
        $plugin = new \action_plugin_logviewer();
        $plugin->register($EVENT_HANDLER);

        $this->assertTrue($this->isRegistered($plugin, 'INDEXER_TASKS_RUN_AFTER', 'pruneLogs'));
    }

    public function testKeepsConfiguredNumberOfLogs(): void
    {
        global $conf;
        $conf['logretain'] = 2;
        foreach (['2026-01-01', '2026-01-02', '2026-01-03'] as $date) {
            io_saveFile($conf['logdir'] . "/debug/$date.log", 'log');
            io_saveFile($conf['logdir'] . "/error/$date.log", 'log');
        }
        io_saveFile($conf['logdir'] . '/deprecated/2026-01-01.log', 'log');

        $this->prune();

        $this->assertFileDoesNotExist($conf['logdir'] . '/debug/2026-01-01.log');
        $this->assertFileExists($conf['logdir'] . '/debug/2026-01-02.log');
        $this->assertFileExists($conf['logdir'] . '/debug/2026-01-03.log');
        $this->assertFileDoesNotExist($conf['logdir'] . '/error/2026-01-01.log');
        $this->assertFileExists($conf['logdir'] . '/deprecated/2026-01-01.log');
        $this->assertFileExists($conf['logdir'] . '/pruned');
    }

    public function testPrunesOnlyOnceADay(): void
    {
        global $conf;
        $conf['logretain'] = 1;
        io_saveFile($conf['logdir'] . '/pruned', '');
        // pruned a bit less than a day ago
        touch($conf['logdir'] . '/pruned', time() - (int)(23.8 * 3600));
        io_saveFile($conf['logdir'] . '/debug/2026-01-01.log', 'log');
        io_saveFile($conf['logdir'] . '/debug/2026-01-02.log', 'log');

        $this->prune();
        $this->assertFileExists($conf['logdir'] . '/debug/2026-01-01.log');

        touch($conf['logdir'] . '/pruned', time() - (int)(24.2 * 3600));
        clearstatcache();
        $this->prune();
        $this->assertFileDoesNotExist($conf['logdir'] . '/debug/2026-01-01.log');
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
