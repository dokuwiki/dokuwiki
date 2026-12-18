<?php

namespace dokuwiki\test;

use dokuwiki\ChangeLog\ChangeLog;
use dokuwiki\Extension\Event;
use dokuwiki\Input\Input;
use dokuwiki\Search\Indexer;
use dokuwiki\TaskRunner;
use DokuWikiTest;

/**
 * The background tasks of lib/exe/taskrunner.php, run with debug output instead of the image
 */
class TaskRunnerTest extends DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        global $conf;
        // every test changes the index or the changelogs
        self::setupDataDir();
        $conf['allowdebug'] = 1;
        $conf['sitemap'] = 0;
        $conf['disableactions'] = 'subscribe';
    }

    private function runTasks(string $id = ''): string
    {
        global $INPUT;
        $_REQUEST = ['id' => $id, 'debug' => '1'];
        $INPUT = new Input();

        ob_start();
        (new TaskRunner())->run();
        return (string)ob_get_clean();
    }

    public function testIndexesThePage(): void
    {
        saveWikiText('tasks:page', 'unusualword', 'create');

        $output = $this->runTasks('tasks:page');

        $this->assertStringContainsString('runIndexer(): started', $output);
        $this->assertContains('tasks:page', (new Indexer())->getAllPages());
        // the indexer was the task, nothing else ran
        $this->assertStringNotContainsString('runSitemapper', $output);
    }

    public function testRemovesDeletedPageFromIndex(): void
    {
        saveWikiText('tasks:deleted', 'text', 'create');
        (new Indexer())->addPage('tasks:deleted');
        unlink(wikiFN('tasks:deleted'));

        $this->runTasks('tasks:deleted');

        $this->assertContains('tasks:deleted', (new Indexer())->getAllPages());
        $this->assertNotContains('tasks:deleted', (new Indexer())->getAllPages(true));
    }

    public function testRunsAllTasksWithoutPage(): void
    {
        global $EVENT_HANDLER;
        $after = false;
        $EVENT_HANDLER->register_hook('INDEXER_TASKS_RUN', 'AFTER', null, function () use (&$after) {
            $after = true;
        });

        $output = $this->runTasks();

        $this->assertStringContainsString("runSitemapper(): started", $output);
        $this->assertStringContainsString("sendDigest(): disabled", $output);
        $this->assertStringContainsString("runTrimRecentChanges(): finished", $output);
        $this->assertStringContainsString("runTrimRecentChanges(1): finished", $output);
        // no task had something to do
        $this->assertTrue($after);
    }

    public function testPluginsCanTakeOver(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('INDEXER_TASKS_RUN', 'BEFORE', null, static function (Event $event) {
            echo 'plugin task';
            $event->preventDefault();
        });

        $this->assertSame('plugin task', $this->runTasks('tasks:page'));
    }

    /**
     * Write a changelog with lines of the given ages in days
     *
     * @param int[] $ages
     */
    private function writeChangelog(string $file, array $ages): void
    {
        $lines = '';
        foreach ($ages as $i => $age) {
            $info = [
                'date' => time() - $age * 86400,
                'ip' => '127.0.0.1',
                'type' => DOKU_CHANGE_TYPE_EDIT,
                'id' => "page$i",
                'user' => '',
                'sum' => '',
                'extra' => '',
                'sizechange' => 0,
            ];
            $lines .= ChangeLog::buildLogLine($info);
        }
        io_saveFile($file, $lines);
    }

    public function testTrimsOldChanges(): void
    {
        global $conf, $EVENT_HANDLER;
        $conf['recent'] = 2;
        $conf['recent_days'] = 7;
        // oldest first, the two newest old lines are kept to reach the minimum
        $this->writeChangelog($conf['changelog'], [30, 20, 10, 1]);
        $removed = [];
        $EVENT_HANDLER->register_hook(
            'TASK_RECENTCHANGES_TRIM',
            'BEFORE',
            null,
            static function (Event $event) use (&$removed) {
                /** @var array{removedChangelogLines: array<string, string>} $data */
                $data = $event->data;
                $removed = array_values($data['removedChangelogLines']);
            }
        );

        $this->runTasks();

        $ids = array_map(
            static fn($line) => (ChangeLog::parseLogLine($line) ?: [])['id'] ?? '',
            file($conf['changelog']) ?: []
        );
        $this->assertSame(['page2', 'page3'], $ids);
        $this->assertCount(2, $removed);
        $this->assertFileExists($conf['changelog'] . '.trimmed');
        $this->assertFileDoesNotExist($conf['changelog'] . '_tmp');
    }

    public function testTrimsOnlyOnceADay(): void
    {
        global $conf;
        $conf['recent'] = 1;
        $conf['recent_days'] = 7;
        $this->writeChangelog($conf['media_changelog'], [30, 20, 1]);
        touch($conf['media_changelog'] . '.trimmed');

        $this->runTasks();
        $this->assertCount(3, file($conf['media_changelog']) ?: []);

        touch($conf['media_changelog'] . '.trimmed', time() - 2 * 86400);
        clearstatcache();
        $this->runTasks();
        $this->assertCount(1, file($conf['media_changelog']) ?: []);
    }

    public function testKeepsShortOrRecentChangelogs(): void
    {
        global $conf;
        $conf['recent'] = 10;
        $this->writeChangelog($conf['changelog'], [30, 20]);
        $this->runTasks();
        $this->assertCount(2, file($conf['changelog']) ?: []);

        $conf['recent'] = 1;
        $conf['recent_days'] = 60;
        unlink($conf['changelog'] . '.trimmed');
        $this->runTasks();
        $this->assertCount(2, file($conf['changelog']) ?: []);
        $this->assertFileDoesNotExist($conf['changelog'] . '_tmp');
    }
}
