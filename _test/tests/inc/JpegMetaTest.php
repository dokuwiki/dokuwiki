<?php

namespace dokuwiki\test;

use dokuwiki\test\Ui\JpegMetaTrait;
use DokuWikiTest;
use JpegMeta;

/**
 * Reading the file, date and text fields of JpegMeta
 */
class JpegMetaTest extends DokuWikiTest
{
    use JpegMetaTrait;

    private string $dir;

    public function setUp(): void
    {
        parent::setUp();
        $this->dir = TMP_DIR . '/jpegmeta/';
        io_mkdir_p($this->dir);
    }

    public function tearDown(): void
    {
        io_rmdir($this->dir, true);
        parent::tearDown();
    }

    /**
     * Copy a test image, optionally with metadata
     *
     * @param array<string, string> $fields
     */
    private function jpeg(array $fields = [], int $mtime = 1_500_000_000): string
    {
        global $conf;
        $file = $this->dir . 'image.jpg';
        copy($conf['mediadir'] . '/wiki/exif-orient-6.jpg', $file);
        if ($fields !== []) $this->writeJpegMeta($file, $fields);
        touch($file, $mtime);
        clearstatcache();
        return $file;
    }

    public function testOtherFilesOnlyHaveFileDates(): void
    {
        global $conf;
        $file = $this->dir . 'image.png';
        copy($conf['mediadir'] . '/wiki/dokuwiki-128.png', $file);
        touch($file, 1_000_000_000);
        clearstatcache();
        $meta = new JpegMeta($file);

        $this->assertFalse($meta->getExifField('Make'));
        $this->assertFalse($meta->getXmpField('dc:title'));
        $this->assertFalse($meta->getIPTCField('Headline'));
        $this->assertSame('', $meta->getField('Exif.Make'));

        $dates = $meta->getDates();
        $this->assertIsArray($dates);
        $this->assertSame(1_000_000_000, $dates['FileModified']);
        $this->assertSame(1_000_000_000, $dates['Time']);
        $this->assertSame('FileModified', $dates['TimeSource']);
        $this->assertSame(date('Y-m-d H:i:s', 1_000_000_000), $dates['EarliestTimeStr']);
        $this->assertSame(1_000_000_000, $meta->getDateField('LatestTime'));
        $this->assertFalse($meta->getDateField('ExifDateTime'));
        $this->assertSame('image/png', $meta->getFileField('Mime'));
    }

    public function testMissingFilesHaveNoDates(): void
    {
        $meta = new JpegMeta($this->dir . 'missing.jpg');

        $this->assertFalse($meta->getDates());
        $this->assertSame($this->dir . 'missing.jpg', $meta->getFileField('Url'));
        $this->assertSame('missing.jpg', $meta->getField('File.Name'));
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function provideSizes(): array
    {
        return [
            'bytes' => [1023, '1023B'],
            'one kilobyte' => [1024, '1KB'],
            'kilobytes rounded' => [2560, '3KB'],
            'kilobytes rounded down' => [2100, '2KB'],
            'just below a megabyte' => [1024 * 1024 - 1, '1024KB'],
            'one megabyte' => [1024 * 1024, '1MB'],
            'megabytes rounded down' => [(int)(1024 * 1024 * 2.4), '2MB'],
            'megabytes rounded up' => [(int)(1024 * 1024 * 2.6), '3MB'],
        ];
    }

    #[\PHPUnit\Framework\Attributes\DataProvider('provideSizes')]
    public function testNiceSize(int $size, string $nice): void
    {
        $file = $this->dir . 'data.bin';
        file_put_contents($file, str_repeat('x', $size));
        $meta = new JpegMeta($file);

        $this->assertSame($size, $meta->getFileField('Size'));
        $this->assertSame($nice, $meta->getFileField('NiceSize'));
    }

    public function testFieldPrefixesIgnoreTheCase(): void
    {
        $meta = new JpegMeta($this->jpeg(['Iptc.Headline' => 'The headline', 'Make' => 'Maker ', 'Model' => 'Cam']));

        $this->assertSame('The headline', $meta->getField('IPTC.Headline'));
        $this->assertSame('The headline', $meta->getField(['Iptc.Nothing', 'iptc.Headline']));
        $this->assertSame('Maker', $meta->getField('EXIF.Make'));
        $this->assertSame('Maker Cam', $meta->getCamera());
        $this->assertSame('Maker Cam', $meta->getField('Simple.Camera'));
        $this->assertSame('image.jpg', $meta->getField('FILE.Name'));
        $this->assertSame((string)1_500_000_000, $meta->getField('DATE.FileModified'));
    }

    public function testNoCamera(): void
    {
        $this->assertFalse((new JpegMeta($this->jpeg()))->getCamera());
    }

    public function testTitleIsShortenedAtWords(): void
    {
        $meta = new JpegMeta($this->jpeg(['Iptc.Headline' => 'one two three four']));

        $this->assertSame('one two...', $meta->getTitle(10));
        $this->assertSame('one two three four', $meta->getTitle(18));
        $this->assertSame('one two three four', $meta->getTitle(0));
        $this->assertSame('one two three four', $meta->getField('Simple.Title'));
    }

    public function testTitleFallsBackToTheFileName(): void
    {
        $this->assertSame('image.jpg', (new JpegMeta($this->jpeg()))->getTitle());
    }

    public function testDatesComeFromAllSources(): void
    {
        $meta = new JpegMeta($this->jpeg(['Iptc.DateCreated' => '19991231', 'DateTime' => '2001:02:03 04:05:06']));

        $dates = $meta->getDates();
        $this->assertIsArray($dates);
        $this->assertSame('19991231', $dates['IPTCDateCreated']);
        $this->assertSame(strtotime('1999-12-31'), $dates['EarliestTime']);
        $this->assertSame('IPTCDateCreated', $dates['EarliestTimeSource']);
        $this->assertSame(1_500_000_000, $dates['LatestTime']);
        $this->assertSame('FileModified', $dates['LatestTimeSource']);
        // the written EXIF text keeps its NUL terminator, getField() trims it
        $this->assertSame('2001:02:03 04:05:06', $meta->getField('Date.ExifDateTime'));
    }

    public function testExifDatesCountWhenTheyAreTheOnlyOnes(): void
    {
        $meta = new JpegMeta($this->jpeg(['DateTime' => '2001:02:03 04:05:06']));

        $dates = $meta->getDates();
        $this->assertIsArray($dates);
        $this->assertSame(strtotime('2001-02-03 04:05:06'), $dates['EarliestTime']);
        $this->assertSame('ExifDateTime', $dates['EarliestTimeSource']);
    }
}
