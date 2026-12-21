<?php

namespace dokuwiki\test;

/**
 * Tests for http_rangeRequest()
 */
class HttpRangeRequestTest extends \DokuWikiTest
{
    /**
     * Output that is still buffered (e.g. a UTF-8 BOM in a config file) must not end up in front of the file
     */
    public function testBufferedOutputIsDropped()
    {
        $file = mediaFN('wiki:test.svg');
        $fh = fopen($file, 'rb');

        ob_start();
        echo "\xEF\xBB\xBF";
        http_rangeRequest($fh, filesize($file), 'image/svg+xml');
        $out = ob_get_clean();
        fclose($fh);

        $this->assertSame(file_get_contents($file), $out);
    }
}
