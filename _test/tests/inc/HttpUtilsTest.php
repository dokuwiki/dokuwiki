<?php

use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Response helpers in inc/httputils.php
 *
 * Header values can't be read in the CLI SAPI, so the tests check the status code and the output.
 * Paths that exit (304, 416, X-Sendfile, cache hits) are not testable in-process.
 */
class HttpUtilsTest extends DokuWikiTest
{
    private const CONTENT = '0123456789abcdefghij';

    public function setUp(): void
    {
        parent::setUp();
        http_response_code(200);
    }

    protected function tearDown(): void
    {
        http_response_code(200);
        parent::tearDown();
    }

    /**
     * @return resource
     */
    private function memoryFile(string $content)
    {
        $fh = fopen('php://memory', 'w+');
        $this->assertIsResource($fh);
        fwrite($fh, $content);
        return $fh;
    }

    /**
     * Output of http_rangeRequest() for self::CONTENT
     */
    private function rangeRequest(?string $range): string
    {
        if ($range !== null) $_SERVER['HTTP_RANGE'] = $range;
        $fh = $this->memoryFile(self::CONTENT);

        ob_start();
        // @phpstan-ignore argument.type (the MIME type is documented as int)
        http_rangeRequest($fh, strlen(self::CONTENT), 'text/plain');
        $output = (string)ob_get_clean();
        fclose($fh);
        return $output;
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function statusProvider(): array
    {
        return [
            'known code' => [404, ''],
            'custom text' => [418, 'Teapot'],
            'unknown code' => [599, ''],
        ];
    }

    #[DataProvider('statusProvider')]
    public function testStatusSetsTheResponseCode(int $code, string $text): void
    {
        http_status($code, $text);

        $this->assertSame($code, http_response_code());
    }

    public function testWholeFileWithoutRange(): void
    {
        unset($_SERVER['HTTP_RANGE']);

        $this->assertSame(self::CONTENT, $this->rangeRequest(null));
        $this->assertSame(200, http_response_code());
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function singleRangeProvider(): array
    {
        return [
            'start and end' => ['bytes=2-5', '2345'],
            'open end' => ['bytes=15-', 'fghij'],
            'whole file' => ['bytes=0-19', self::CONTENT],
        ];
    }

    #[DataProvider('singleRangeProvider')]
    public function testSingleRange(string $range, string $expected): void
    {
        $this->assertSame($expected, $this->rangeRequest($range));
        $this->assertSame(206, http_response_code());
    }

    public function testMultipleRangesAreSentAsMultipart(): void
    {
        $lf = "\r\n";
        $boundary = '--' . HTTP_MULTIPART_BOUNDARY;
        $expected = $lf . $boundary . $lf .
            'Content-Type: text/plain' . $lf .
            'Content-Range: bytes 0-1/20' . $lf . $lf .
            '01' .
            $lf . $boundary . $lf .
            'Content-Type: text/plain' . $lf .
            'Content-Range: bytes 10-12/20' . $lf . $lf .
            'abc' .
            $lf . $boundary . '--' . $lf;

        $this->assertSame($expected, $this->rangeRequest('bytes=0-1,10-12'));
        $this->assertSame(206, http_response_code());
    }

    public function testLargeFilesAreSentInChunks(): void
    {
        $size = HTTP_CHUNK_SIZE * 2 + 10;
        $content = str_repeat('x', $size);
        $fh = $this->memoryFile($content);
        unset($_SERVER['HTTP_RANGE']);

        ob_start();
        // @phpstan-ignore argument.type (the MIME type is documented as int)
        http_rangeRequest($fh, $size, 'text/plain');
        $output = (string)ob_get_clean();
        fclose($fh);

        $this->assertSame($content, $output);
    }

    public function testConditionalRequestWithoutMatchingHeadersContinues(): void
    {
        $time = 1_700_000_000;
        $lastModified = substr(gmdate('r', $time), 0, -5) . 'GMT';
        $cases = [
            [null, null],
            ['"other etag"', null],
            [null, 'Mon, 01 Jan 2001 00:00:00 GMT'],
            ['"' . md5($lastModified) . '"', 'Mon, 01 Jan 2001 00:00:00 GMT'],
        ];

        foreach ($cases as [$etag, $since]) {
            unset($_SERVER['HTTP_IF_NONE_MATCH'], $_SERVER['HTTP_IF_MODIFIED_SINCE']);
            if ($etag !== null) $_SERVER['HTTP_IF_NONE_MATCH'] = $etag;
            if ($since !== null) $_SERVER['HTTP_IF_MODIFIED_SINCE'] = $since;

            http_conditionalRequest($time);

            $this->assertSame(200, http_response_code(), 'no 304 for ' . json_encode([$etag, $since]));
        }
    }

    public function testSendfileDisabledDoesNothing(): void
    {
        global $conf;
        $conf['xsendfile'] = 0;

        ob_start();
        http_sendfile(DOKU_INC . 'README');
        $this->assertSame('', ob_get_clean());
    }

    public function testCachedWithoutUsableCacheContinues(): void
    {
        ob_start();
        http_cached('/nonexisting/cache/file', false);
        $this->assertSame('', ob_get_clean());
        $this->assertSame(200, http_response_code());
    }

    public function testGzipValidRefreshesAnOutdatedCompressedCopy(): void
    {
        $file = io_mktmpdir() . '/resource.css';
        // a missing .gz is created as well, but filemtime() warns about it
        file_put_contents("$file.gz", gzencode('outdated'));
        touch("$file.gz", time() - 20);
        file_put_contents($file, 'p {}');
        touch($file, time() + 10);
        clearstatcache();
        $this->assertTrue(http_gzip_valid($file));
        $this->assertSame('p {}', gzdecode((string)file_get_contents("$file.gz")));

        file_put_contents($file, 'ignored');
        touch($file, time() - 10);
        clearstatcache();
        $this->assertTrue(http_gzip_valid($file));
        $this->assertSame('p {}', gzdecode((string)file_get_contents("$file.gz")), 'fresh copy is kept');
    }

    public function testCachedFinishStoresAndPrintsTheContent(): void
    {
        global $conf;
        $conf['gzip_output'] = 0;
        $file = io_mktmpdir() . '/cache.js';

        ob_start();
        http_cached_finish($file, 'alert(1);');
        $this->assertSame('alert(1);', ob_get_clean());
        $this->assertStringEqualsFile($file, 'alert(1);');
        $this->assertSame('alert(1);', gzdecode((string)file_get_contents("$file.gz")));
    }

    public function testCachedFinishPrintsGzipWhenEnabled(): void
    {
        global $conf;
        $conf['gzip_output'] = 1;
        $file = io_mktmpdir() . '/cache.js';

        ob_start();
        http_cached_finish($file, 'alert(1);');
        $this->assertSame('alert(1);', gzdecode((string)ob_get_clean()));
    }

    public function testRawPostDataIsEmptyOnTheCommandLine(): void
    {
        $this->assertSame('', http_get_raw_post_data());
    }
}
