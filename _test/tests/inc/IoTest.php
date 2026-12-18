<?php

use dokuwiki\Extension\Event;
use dokuwiki\test\mock\LocalHttpServer;
use dokuwiki\test\mock\MessageCollector;

/**
 * File and directory helpers in inc/io.php not covered by the older io_* tests
 */
class IoTest extends DokuWikiTest
{
    use MessageCollector;

    private static LocalHttpServer $server;

    private string $dir;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        self::$server = new LocalHttpServer(__DIR__ . '/httpserver/router.php');
    }

    public static function tearDownAfterClass(): void
    {
        self::$server->stop();
        parent::tearDownAfterClass();
    }

    public function setUp(): void
    {
        parent::setUp();
        $this->collectMessages();
        $this->dir = (string)io_mktmpdir();
    }

    protected function tearDown(): void
    {
        io_rmdir($this->dir, true);
        parent::tearDown();
    }

    private static function onWindows(): bool
    {
        return strtoupper(substr(PHP_OS, 0, 3)) === 'WIN';
    }

    /**
     * Record the data of all events with the given name
     *
     * @return ArrayObject<int, mixed>
     */
    private function recordEvents(string $name): ArrayObject
    {
        global $EVENT_HANDLER;
        $events = new ArrayObject();
        $EVENT_HANDLER->register_hook($name, 'BEFORE', null, function (Event $event) use ($events) {
            $events[] = $event->data;
        });
        return $events;
    }

    public function testWikiPageEventsCanChangeTheContent(): void
    {
        global $EVENT_HANDLER;
        $file = wikiFN('io:page');
        $EVENT_HANDLER->register_hook('IO_WIKIPAGE_WRITE', 'BEFORE', null, function (Event $event) {
            /** @var array{array{string, string, bool}} $data */
            $data = &$event->data;
            $data[0][1] = strtoupper($data[0][1]);
        });
        $EVENT_HANDLER->register_hook('IO_WIKIPAGE_READ', 'AFTER', null, function (Event $event) {
            $event->result = (is_string($event->result) ? $event->result : '') . ' (read)';
        });

        $this->assertTrue(io_writeWikiPage($file, 'text', 'io:page'));
        $this->assertSame('TEXT', io_readFile($file));
        $this->assertSame('TEXT (read)', io_readWikiPage($file, 'io:page'));
    }

    public function testWikiPageEventDataNamesThePage(): void
    {
        $writes = $this->recordEvents('IO_WIKIPAGE_WRITE');
        $reads = $this->recordEvents('IO_WIKIPAGE_READ');
        $file = wikiFN('io:sub:page', 1234);

        io_writeWikiPage($file, 'old', 'io:sub:page', 1234);
        io_readWikiPage($file, 'io:sub:page', 1234);

        $this->assertSame([[$file, 'old', false], 'io:sub', 'page', 1234], $writes[0]);
        $this->assertSame([[$file, true], 'io:sub', 'page', 1234], $reads[0]);
        $this->assertSame(1234, filemtime($file), 'attic files get the revision as mtime');
    }

    public function testWikiPageActionsRejectBrokenEventData(): void
    {
        $this->assertSame('', _io_readWikiPage_action([['only one argument']]));
        $this->assertFalse(_io_writeWikiPage_action([['file', 'content']]));
    }

    public function testSaveFileReportsFailure(): void
    {
        mkdir($this->dir . '/target');

        $this->assertFalse(io_saveFile($this->dir . '/target', 'content'));
        $this->assertSame(['Writing ' . $this->dir . '/target failed'], $this->messages);
    }

    public function testSaveFileAppendsToCompressedFiles(): void
    {
        foreach (['gz', 'bz2'] as $ext) {
            $file = $this->dir . "/file.txt.$ext";
            io_saveFile($file, "one\n");
            io_saveFile($file, "two\n", true);

            $this->assertSame("one\ntwo\n", io_readFile($file), $ext);
        }
    }

    public function testReplaceInFileTreatsMissingFilesAsDone(): void
    {
        $this->assertTrue(io_replaceInFile($this->dir . '/missing.txt', 'old', 'new'));
        $this->assertFileDoesNotExist($this->dir . '/missing.txt');
    }

    public function testReplaceInFileRemovesTheFileWhenNothingIsLeft(): void
    {
        $file = $this->dir . '/lines.txt';
        io_saveFile($file, "only\n");

        $this->assertTrue(io_replaceInFile($file, "only\n", ''));
        $this->assertFileDoesNotExist($file);
    }

    public function testCreateNamespaceSendsEventsForEachNewNamespace(): void
    {
        $events = $this->recordEvents('IO_NAMESPACE_CREATED');

        io_createNamespace('newmedia:a:b:file.png', 'media');

        $this->assertDirectoryExists(dirname(mediaFN('newmedia:a:b:file.png')));
        $this->assertSame(
            [['newmedia', 'media'], ['newmedia:a', 'media'], ['newmedia:a:b', 'media']],
            $events->getArrayCopy()
        );
    }

    public function testCreateNamespaceRejectsUnknownTypes(): void
    {
        $this->expectException(RuntimeException::class);
        io_createNamespace('ns:page', 'attic');
    }

    public function testSweepNsDeletesEmptyNamespacesAndSendsEvents(): void
    {
        io_createNamespace('sweep:a:b:page');
        $events = $this->recordEvents('IO_NAMESPACE_DELETED');
        io_saveFile(wikiFN('sweep:keep'), 'stays');

        $this->assertTrue(io_sweepNS('sweep:a:b:page'));
        $this->assertSame([['sweep:a:b', 'pages'], ['sweep:a', 'pages']], $events->getArrayCopy());
        $this->assertDirectoryExists(dirname(wikiFN('sweep:keep')));
        $this->assertFalse(io_sweepNS('sweep:keep'));
    }

    public function testMakeFileDirReportsFailure(): void
    {
        touch($this->dir . '/file');

        io_makeFileDir($this->dir . '/file/sub/name.txt');

        $this->assertSame(['Creating directory ' . $this->dir . '/file/sub failed'], $this->messages);
    }

    public function testMkdirPCreatesHierarchyWithPermissions(): void
    {
        global $conf;
        $conf['dperm'] = 0750;
        $target = $this->dir . '/a/b/c';

        $this->assertTrue(io_mkdir_p($target));
        $this->assertDirectoryExists($target);
        if (!self::onWindows()) $this->assertSame(0750, fileperms($target) & 0777);
        $this->assertTrue(io_mkdir_p($target), 'existing directory');
        $this->assertTrue(io_mkdir_p(''));

        touch($this->dir . '/file');
        $this->assertFalse(io_mkdir_p($this->dir . '/file'));
        $this->assertFalse(io_mkdir_p($this->dir . '/file/sub'));
    }

    public function testRmdirOnFilesAndLinks(): void
    {
        if (self::onWindows()) {
            $this->markTestSkipped('Symlinks need extra privileges on Windows');
        }
        $file = $this->dir . '/file';
        touch($file);
        mkdir($this->dir . '/target');
        symlink($this->dir . '/target', $this->dir . '/link');

        $this->assertFalse(io_rmdir($file), 'files are only removed with $removefiles');
        $this->assertTrue(io_rmdir($file, true));
        $this->assertFileDoesNotExist($file);

        $this->assertTrue(io_rmdir($this->dir . '/link', true), 'a link is removed, not followed');
        $this->assertDirectoryExists($this->dir . '/target');
    }

    public function testMktmpdirCreatesUniqueDirectoriesInTmpdir(): void
    {
        global $conf;
        $other = io_mktmpdir();

        $this->assertIsString($other);
        $this->assertNotSame($this->dir, $other);
        $this->assertSame($conf['tmpdir'], dirname($other));
        $this->assertDirectoryExists($other);
        rmdir($other);
    }

    public function testMktmpdirFailsWhenTmpdirIsAFile(): void
    {
        global $conf;
        touch($this->dir . '/file');
        $conf['tmpdir'] = $this->dir . '/file';

        $this->assertFalse(io_mktmpdir());
    }

    public function testRenameMovesAndOverwrites(): void
    {
        file_put_contents($this->dir . '/from', 'new');
        file_put_contents($this->dir . '/to', 'old');

        $this->assertTrue(io_rename($this->dir . '/from', $this->dir . '/to'));
        $this->assertFileDoesNotExist($this->dir . '/from');
        $this->assertStringEqualsFile($this->dir . '/to', 'new');

        $this->assertFalse(io_rename($this->dir . '/missing', $this->dir . '/to'));
    }

    public function testRenameFailsWhenTheTargetIsADirectory(): void
    {
        file_put_contents($this->dir . '/from', 'content');
        mkdir($this->dir . '/to');

        $this->assertFalse(io_rename($this->dir . '/from', $this->dir . '/to'));
        $this->assertFileExists($this->dir . '/from', 'source is kept when nothing worked');
    }

    public function testExecPipesInputAndOutput(): void
    {
        $output = '';
        // no double quotes in the code, escapeshellarg() replaces them on Windows
        $command = escapeshellarg(PHP_BINARY) . ' -r ' .
            escapeshellarg('echo strtoupper(stream_get_contents(STDIN)); fwrite(STDERR, PHP_EOL); exit(3);');

        $this->assertSame(3, io_exec($command, 'piped', $output));
        $this->assertSame('PIPED', $output);
    }

    public function testGrepReturnsMatchingLinesOrBackreferences(): void
    {
        $file = $this->dir . '/grep.txt';
        file_put_contents($file, "apple 1\nbanana 2\navocado 3\n" . str_repeat('x', 5000) . " a\n");

        $this->assertSame(["apple 1\n", "avocado 3\n"], io_grep($file, '/^a/'));
        $this->assertSame(["apple 1\n"], io_grep($file, '/^a/', 1));
        $this->assertSame([['avocado 3', '3']], io_grep($file, '/^avocado (\d)/', 0, true));
        $this->assertCount(1, (array)io_grep($file, '/^x+ a$/'), 'lines longer than the read buffer');
        $this->assertFalse(io_grep($this->dir . '/missing.txt', '/x/'));
    }

    public function testDownloadToFile(): void
    {
        global $conf;
        $conf['fperm'] = 0640;
        $file = $this->dir . '/download.txt';

        $this->assertTrue(io_download(self::$server->url . '/text', $file));
        $this->assertStringEqualsFile($file, 'downloaded text');
        if (!self::onWindows()) $this->assertSame(0640, fileperms($file) & 0777);
    }

    public function testDownloadUsesTheAttachmentName(): void
    {
        $url = self::$server->url;

        $this->assertSame('report.txt', io_download("$url/attachment", $this->dir . '/', true));
        $this->assertStringEqualsFile($this->dir . '/report.txt', 'attached text');

        $this->assertSame('default.txt', io_download("$url/text", $this->dir . '/', true, 'default.txt'));
        $this->assertStringEqualsFile($this->dir . '/default.txt', 'downloaded text');

        $this->assertFalse(io_download("$url/text", $this->dir . '/', true), 'no name at all');
    }

    public function testDownloadFailures(): void
    {
        $url = self::$server->url;

        $this->assertFalse(io_download("$url/missing", $this->dir . '/missing.txt'));
        $this->assertFileDoesNotExist($this->dir . '/missing.txt');
        $this->assertFalse(io_download("$url/text", $this->dir . '/text', false, '', 5), 'too large');
        $this->assertFalse(io_download("$url/text", $this->dir . '/nodir/file.txt'), 'not writable');
    }
}
