<?php

namespace dokuwiki\plugin\logviewer\test;

use dokuwiki\Input\Input;
use dokuwiki\Logger;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\Group;

/**
 * Showing the log files of the different facilities
 */
#[Group('plugin_logviewer')]
#[Group('plugins')]
class AdminTest extends DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        // the tests write their own log files
        self::setupDataDir();
    }

    /**
     * @param array<string, string> $request
     */
    private function html(array $request): string
    {
        global $INPUT;
        $_REQUEST = $request;
        $INPUT = new Input();

        $plugin = new \admin_plugin_logviewer();
        $plugin->handle();
        ob_start();
        $plugin->html();
        return (string)ob_get_clean();
    }

    private function writeLog(string $facility, string $date, string $content): void
    {
        io_saveFile(Logger::getInstance($facility)->getLogfile($date), $content);
    }

    public function testForAdminsOnly(): void
    {
        $this->assertTrue((new \admin_plugin_logviewer())->forAdminOnly());
    }

    public function testShowsLogLines(): void
    {
        $this->writeLog(
            Logger::LOG_DEBUG,
            '2026-01-02',
            "2026-01-02 10:00:00\tinc/x.php(1)\tfirst <message>\n  detail one\n  detail two\n" .
            "2026-01-02 11:00:00\tinc/y.php(2)\tsecond\n"
        );

        $html = $this->html(['facility' => Logger::LOG_DEBUG, 'date' => '2026-01-02']);

        $this->assertStringContainsString(
            '<dt><span class="datetime">2026-01-02 10:00:00</span><span class="log">' .
            '<span class="msg">first &lt;message&gt;</span><span class="file">inc/x.php(1)</span></span></dt>' .
            '<dd>detail one<br />detail two<br /></dd>' .
            '<dt><span class="datetime">2026-01-02 11:00:00</span>',
            $html
        );
        $this->assertStringContainsString('<strong>' . Logger::LOG_DEBUG . '</strong>', $html);
        $this->assertStringContainsString(
            '<a href="/doku.php?do=admin&amp;page=logviewer&amp;date=2026-01-02&amp;facility=error">error</a>',
            $html
        );
        $this->assertStringContainsString('value="2026-01-02"', $html);
    }

    public function testInvalidRequestFallsBackToErrorsOfToday(): void
    {
        $this->writeLog(Logger::LOG_ERROR, date('Y-m-d'), "now\tfile\ttoday's error\n");

        $html = $this->html(['facility' => 'nonsense', 'date' => '2026-1-2']);

        $this->assertStringContainsString('<strong>' . Logger::LOG_ERROR . '</strong>', $html);
        $this->assertStringContainsString('today&#039;s error', $html);
    }

    public function testCustomFacilitiesAreListed(): void
    {
        $this->writeLog('custom', '2026-01-02', "now\tfile\tcustom entry\n");

        $html = $this->html(['facility' => 'custom', 'date' => '2026-01-02']);

        $this->assertStringContainsString('<strong>custom</strong>', $html);
        $this->assertStringContainsString('custom entry', $html);
        $this->assertSame(1, substr_count($html, '>' . Logger::LOG_DEBUG . '</a>'));
    }

    public function testMissingLog(): void
    {
        $html = $this->html(['facility' => Logger::LOG_ERROR, 'date' => '2001-01-01']);

        $this->assertStringContainsString('There are no log entries', $html);
        $this->assertStringNotContainsString('<dl>', $html);
    }

    public function testLargeLogShowsOnlyTheEnd(): void
    {
        global $lang;
        $old = str_repeat("old\tfile\told entry\n", 70000);
        $this->writeLog(Logger::LOG_DEBUG, '2026-01-02', $old . "new\tfile\tnewest entry\n");

        $html = $this->html(['facility' => Logger::LOG_DEBUG, 'date' => '2026-01-02']);

        $this->assertStringContainsString('<span class="msg">[' . $lang['log_file_too_large'] . ']</span>', $html);
        $this->assertStringContainsString('newest entry', $html);
        $this->assertLessThan(70000, substr_count($html, 'old entry'));
    }
}
