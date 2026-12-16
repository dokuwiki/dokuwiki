<?php

namespace dokuwiki\plugin\usermanager\test;

use auth_plugin_authplain;
use dokuwiki\Input\Input;
use dokuwiki\test\mock\MessageCollector;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;

/**
 * Rejected lines of a CSV import, their report and upload errors
 *
 * The password mails are not sent.
 */
#[IgnoreDeprecations('^htmlspecialchars\(\): Passing null to parameter #1')]
#[Group('plugin_usermanager')]
#[Group('plugins')]
class ImportTest extends DokuWikiTest
{
    use MessageCollector;

    protected string $importFile;

    public function setUp(): void
    {
        parent::setUp();
        global $auth, $config_cascade, $INPUT;

        copy(DOKU_INC . '_test/conf/users.auth.php', $config_cascade['plainauth.users']['default']);
        $auth = new auth_plugin_authplain();

        $this->importFile = (string)tempnam(TMP_DIR, 'csv');
        $this->upload($this->importFile);
        $_REQUEST = [];
        $INPUT = new Input();
        $this->collectMessages();
    }

    protected function upload(string $file, int $size = 1, int $error = UPLOAD_ERR_OK): void
    {
        $_FILES = ['import' => ['name' => 'import.csv', 'tmp_name' => $file, 'size' => $size, 'error' => $error]];
    }

    protected function tearDown(): void
    {
        @unlink($this->importFile);
        parent::tearDown();
    }

    protected function import(string $csv): QuietUsermanager
    {
        file_put_contents($this->importFile, $csv);
        $usermanager = new QuietUsermanager();
        $usermanager->import();
        return $usermanager;
    }

    public function testRejectedLinesAreReported(): void
    {
        $lines = [
            'ford,"Ford Prefect",ford@example.com,user',
            'short,"Too Few"',
            ',"No Login",nologin@example.com,user',
            'noname,,noname@example.com,user',
            'badmail,"Bad Mail",not-a-mail,user',
            'testuser,"Arthur Dent",arthur@example.com,user',
        ];
        $usermanager = $this->import(implode("\n", $lines) . "\n");

        $this->assertSame(
            [
                sprintf($usermanager->getLang('import_success_count'), 6, 1),
                sprintf($usermanager->getLang('import_failure_count'), 5),
            ],
            array_values(array_diff($this->messages, [(string)(new auth_plugin_authplain())->getLang('userexists')]))
        );
        $this->assertSame(['ford'], $usermanager->notified);
        $this->assertNotFalse((new auth_plugin_authplain())->getUserData('ford'));

        $failures = $usermanager->getImportFailures();
        $this->assertSame([2, 3, 4, 5, 6], array_keys($failures));
        $this->assertSame(
            [
                2 => sprintf($usermanager->getLang('import_error_fields'), 2),
                3 => $usermanager->getLang('import_error_baduserid'),
                4 => $usermanager->getLang('import_error_badname'),
                5 => $usermanager->getLang('import_error_badmail'),
                6 => $usermanager->getLang('import_error_create'),
            ],
            array_map(static fn($failure) => $failure['error'], $failures)
        );
        // the generated password is removed again from the reported line
        $this->assertSame(['badmail', 'Bad Mail', 'not-a-mail', 'user'], $failures[5]['user']);
        $this->assertSame($lines[4] . "\n", $failures[5]['orig']);
    }

    public function testFailuresAreListedWithTheImportForm(): void
    {
        $usermanager = $this->import("User,\"Real Name\",Email,Groups\nbadmail,\"Bad Mail\",not-a-mail,user,extra\n");
        $usermanager->handle();

        ob_start();
        $usermanager->html();
        $html = (string)ob_get_clean();

        $this->assertStringContainsString('<h3>' . $usermanager->getLang('import_header') . '</h3>', $html);
        $this->assertStringContainsString('<td class="lineno"> 2 </td>', $html);
        $this->assertStringContainsString(
            '<td class="error">' . $usermanager->getLang('import_error_badmail') . ' </td>',
            $html
        );
        $this->assertStringContainsString('<td class="field userid"> badmail </td>', $html);
        $this->assertStringContainsString('fn%5Bimportfails%5D=1', $html);
    }

    public function testFailuresAreRestoredFromTheSession(): void
    {
        $failures = [
            3 => ['error' => 'Bad name', 'user' => ['x', '', 'x@example.com', ''], 'orig' => "x,,x@example.com,\n"],
        ];
        $_SESSION['import_failures'] = $failures;

        try {
            $this->assertSame($failures, (new QuietUsermanager())->getImportFailures());
        } finally {
            unset($_SESSION['import_failures']);
        }
    }

    public function testEmptyOrFailedUploadIsRejected(): void
    {
        $this->upload($this->importFile, 0);
        $usermanager = $this->import('');
        $this->assertSame([$usermanager->getLang('import_error_upload')], $this->messages);

        $this->messages = [];
        $this->upload($this->importFile, 1, UPLOAD_ERR_PARTIAL);
        $this->import("ford,\"Ford Prefect\",ford@example.com,user\n");
        $this->assertSame([$usermanager->getLang('import_error_upload')], $this->messages);
        $this->assertFalse((new auth_plugin_authplain())->getUserData('ford'));
    }

    public function testUnreadableUploadIsReported(): void
    {
        $usermanager = new QuietUsermanager();
        $this->upload(TMP_DIR . '/missing.csv');

        $this->assertTrue(@$usermanager->import());
        $this->assertSame([$usermanager->getLang('import_error_readfail')], $this->messages);
    }

    public function testImportNeedsSecurityToken(): void
    {
        global $INPUT;
        $_SERVER['REMOTE_USER'] = 'admin';
        $INPUT->set('sectok', 'wrong');

        file_put_contents($this->importFile, "ford,\"Ford Prefect\",ford@example.com,user\n");
        $this->assertFalse((new QuietUsermanager())->import());
        $this->assertFalse((new auth_plugin_authplain())->getUserData('ford'));
    }
}
