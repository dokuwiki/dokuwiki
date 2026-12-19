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
        $output = $this->runTasks();
        $this->assertCount(2, file($conf['changelog']) ?: []);
        $this->assertStringEndsWith(
            'runTrimRecentChanges(): finished' . NL . 'runTrimRecentChanges(1): started' . NL .
            'runTrimRecentChanges(1): finished' . NL,
            $output
        );
        $this->assertFileDoesNotExist($conf['changelog'] . '_tmp');
    }

    /**
     * Run the tasks like a browser does, without debug output
     *
     * @param array<string, string> $request
     */
    private function runSilently(array $request = []): string
    {
        global $INPUT;
        $_REQUEST = $request;
        $INPUT = new Input();

        // the image is flushed, so it needs a second buffer to land in
        ob_start();
        ob_start();
        (new TaskRunner())->run();
        $inner = (string)ob_get_clean();
        return (string)ob_get_clean() . $inner;
    }

    public function testBrowsersOnlyGetTheImage(): void
    {
        global $conf;
        $gif = base64_decode('R0lGODlhAQABAIAAAAAAAP///yH5BAEAAAEALAAAAAABAAEAAAIBTAA7');
        saveWikiText('tasks:silent', 'text', 'create');

        $this->assertSame($gif, $this->runSilently(['id' => 'tasks:silent']));
        $this->assertContains('tasks:silent', (new Indexer())->getAllPages(), 'the task still ran');

        // debug output needs to be allowed
        $conf['allowdebug'] = 0;
        $this->assertSame($gif, $this->runSilently(['debug' => '1']));

        // when ignoring the abort does not work, the image is sent last
        $conf['broken_iua'] = 1;
        $this->assertSame($gif, $this->runSilently());
    }

    public function testDebugOutputListsEveryTask(): void
    {
        $this->assertSame(
            'runIndexer(): started' . NL .
            'runSitemapper(): started' . NL .
            'runSitemapper(): finished' . NL .
            'sendDigest(): started' . NL .
            'sendDigest(): disabled' . NL .
            'runTrimRecentChanges(): started' . NL .
            'runTrimRecentChanges(): finished' . NL .
            'runTrimRecentChanges(1): started' . NL .
            'runTrimRecentChanges(1): finished' . NL,
            $this->runTasks()
        );
    }

    public function testThePageIdIsCleaned(): void
    {
        saveWikiText('tasks:clean', 'text', 'create');

        $output = $this->runTasks('Tasks:Clean');

        $this->assertStringStartsWith('runIndexer(): started' . NL, $output);
        $this->assertContains('tasks:clean', (new Indexer())->getAllPages());
    }

    public function testDigestsAreSentWhenSubscriptionsAreEnabled(): void
    {
        global $conf;
        $conf['disableactions'] = '';
        $conf['subscribers'] = 1;

        $output = $this->runTasks();

        $this->assertStringContainsString(
            'sendDigest(): started' . NL . 'sendDigest(): sent 0 mails' . NL . 'sendDigest(): finished' . NL,
            $output
        );
    }

    /** @var list<array{isMedia: bool, trimmedChangelogLines: string[], removedChangelogLines: string[]}> */
    private array $trimEvents = [];

    /**
     * Collect the TASK_RECENTCHANGES_TRIM events in $trimEvents
     */
    private function watchTrimming(): void
    {
        global $EVENT_HANDLER;
        $this->trimEvents = [];
        $EVENT_HANDLER->register_hook(
            'TASK_RECENTCHANGES_TRIM',
            'BEFORE',
            null,
            function (Event $event) {
                /** @var array{isMedia: bool, trimmedChangelogLines: string[], removedChangelogLines: string[]} $data */
                $data = $event->data;
                $this->trimEvents[] = $data;
            }
        );
    }

    public function testAChangelogAtTheMinimumIsNotTrimmed(): void
    {
        global $conf;
        $conf['recent'] = 2;
        $conf['recent_days'] = 7;
        $this->writeChangelog($conf['changelog'], [30, 20]);
        $this->watchTrimming();

        $output = $this->runTasks();

        $this->assertSame([], $this->trimEvents);
        // nothing was done, so the media changelog is next
        $this->assertStringEndsWith(
            'runTrimRecentChanges(): started' . NL .
            'runTrimRecentChanges(): finished' . NL .
            'runTrimRecentChanges(1): started' . NL .
            'runTrimRecentChanges(1): finished' . NL,
            $output
        );
        $this->assertFileExists($conf['changelog'] . '.trimmed');
    }

    public function testTrimmingDropsJunkAndReportsTheMedia(): void
    {
        global $conf;
        $conf['recent'] = 1;
        $conf['recent_days'] = 7;
        $this->writeChangelog($conf['media_changelog'], [30, 1, 2]);
        file_put_contents($conf['media_changelog'], "junk\n", FILE_APPEND);
        $this->watchTrimming();

        $this->runTasks();

        $this->assertCount(1, $this->trimEvents);
        [$event] = $this->trimEvents;
        $this->assertTrue($event['isMedia']);
        // the two recent lines are enough, all old lines go
        $this->assertCount(2, $event['trimmedChangelogLines']);
        $this->assertCount(1, $event['removedChangelogLines']);
        $lines = file($conf['media_changelog']) ?: [];
        $this->assertCount(2, $lines);
        $this->assertStringNotContainsString('junk', implode('', $lines));
        // the trimmed lines are sorted by date
        $this->assertStringContainsString("\tpage2\t", $lines[0]);
    }

    public function testPluginsCanChangeTheTrimmedLines(): void
    {
        global $conf, $EVENT_HANDLER;
        $conf['recent'] = 1;
        $conf['recent_days'] = 7;
        $this->writeChangelog($conf['changelog'], [30, 1]);
        $EVENT_HANDLER->register_hook('TASK_RECENTCHANGES_TRIM', 'BEFORE', null, static function (Event $event) {
            /** @var array{trimmedChangelogLines: string[]} $data */
            $data = &$event->data;
            $data['trimmedChangelogLines'] = ["plugin line\n"];
        });

        $output = $this->runTasks();

        $this->assertSame("plugin line\n", io_readFile($conf['changelog']));
        // the trimming was the task, the media changelog is left for the next run
        $this->assertStringEndsWith('runTrimRecentChanges(): finished' . NL, $output);
    }

    public function testATrimmingInProgressIsLeftAlone(): void
    {
        global $conf;
        $conf['recent'] = 1;
        $conf['recent_days'] = 7;
        $this->writeChangelog($conf['changelog'], [30, 20, 1]);
        io_saveFile($conf['changelog'] . '_tmp', '');

        $this->runTasks();

        $this->assertCount(3, file($conf['changelog']) ?: []);
        $this->assertFileDoesNotExist($conf['changelog'] . '.trimmed');
    }
}
