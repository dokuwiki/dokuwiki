<?php

use dokuwiki\ChangeLog\MediaChangeLog;
use dokuwiki\Extension\Event;
use dokuwiki\Search\Indexer;
use dokuwiki\test\mock\AuthRecordingPlugin;
use dokuwiki\test\mock\LocalHttpServer;
use dokuwiki\test\mock\MessageCollector;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Saving, checking and downloading media files in inc/media.php
 */
class MediaFileTest extends DokuWikiTest
{
    use MessageCollector;

    private const JPEG = 'wiki:exif-orient-6.jpg';
    private const PNG = 'wiki:dokuwiki-128.png';

    private static LocalHttpServer $server;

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
        global $auth, $conf, $AUTH_ACL, $USERINFO;

        $auth = new AuthRecordingPlugin();
        $conf['mediarevisions'] = 1;
        $AUTH_ACL = [
            "*\t@ALL\t1",
            "media:*\t@user\t16",
        ];
        $_SERVER['REMOTE_USER'] = 'jane';
        $USERINFO = $auth->getUserData('jane');
        $_REQUEST['sectok'] = getSecurityToken();
        $this->collectMessages();
    }

    /**
     * Copy a fixture to a media id or a temporary file
     */
    private function copyFixture(string $fixture, ?string $id = null): string
    {
        $target = $id === null ? io_mktmpdir() . '/' . noNS($fixture) : mediaFN($id);
        io_makeFileDir($target);
        copy(mediaFN($fixture), $target);
        return $target;
    }

    /**
     * @return list<array{date: int, type: string, sum: string, extra: string, sizechange: int}>
     */
    private function changes(string $id): array
    {
        $log = new MediaChangeLog($id);
        $changes = [];
        foreach (array_reverse($log->getRevisions(-1, 10)) as $rev) {
            /** @var array{date: int, type: string, sum: string, extra: string, sizechange: int} $info */
            $info = $log->getRevisionInfo($rev);
            $changes[] = $info;
        }
        return $changes;
    }

    public function testInuseListsReferencingPagesWhenRefcheckIsOn(): void
    {
        global $conf;
        saveWikiText('media:user', '{{media:used.png}}', 'created');
        (new Indexer())->addPage('media:user');

        $conf['refcheck'] = 1;
        $this->assertSame(['media:user'], media_inuse('media:used.png'));
        $this->assertFalse(media_inuse('media:unused.png'));

        $conf['refcheck'] = 0;
        $this->assertFalse(media_inuse('media:used.png'));
    }

    public function testMetasaveWritesJpegFieldsAndLogsTheChange(): void
    {
        $id = 'media:meta.jpg';
        $file = $this->copyFixture(self::JPEG, $id);
        touch($file, time() - 10);
        clearstatcache();

        // the bundled JpegMeta raises notices while writing
        $this->assertSame($id, @media_metasave($id, ['Iptc.Headline' => ' New title ', 'Iptc.Caption' => '']));

        $meta = new JpegMeta($file);
        $this->assertSame('New title', $meta->getField('Iptc.Headline'));
        $this->assertSame(['Metadata saved'], $this->messages);
        $changes = $this->changes($id);
        $this->assertSame([DOKU_CHANGE_TYPE_CREATE, DOKU_CHANGE_TYPE_EDIT], array_column($changes, 'type'));
        $this->assertSame('metadata edited', $changes[1]['sum']);
        $this->assertFileExists(mediaFN($id, $changes[0]['date']), 'the old version is kept in the attic');
    }

    public function testMetasaveNeedsTheSecurityToken(): void
    {
        $id = 'media:token.jpg';
        $this->copyFixture(self::JPEG, $id);
        $_REQUEST['sectok'] = 'wrong';

        $this->assertFalse(media_metasave($id, ['Iptc.Headline' => 'title']));
    }

    public function testUploadAddsTheOriginalExtension(): void
    {
        global $INPUT;
        $INPUT->post->set('mediaid', 'noext');
        $file = ['name' => 'image.png', 'tmp_name' => $this->copyFixture(self::PNG), 'error' => 0];

        // the file is no real upload, so the final move fails after all checks passed
        $this->assertFalse(media_upload('media', null, $file));
        $this->assertSame(['Upload failed. Maybe wrong permissions?'], $this->messages);

        $this->assertFalse(copy_uploaded_file($file['tmp_name'], mediaFN('media:noext.png')));
        $this->assertFileDoesNotExist(mediaFN('media:noext.png'));
    }

    public function testUploadWarnsAboutChangedExtensions(): void
    {
        global $INPUT;
        $INPUT->post->set('mediaid', 'renamed.jpg');
        $file = ['name' => 'image.png', 'tmp_name' => $this->copyFixture(self::PNG), 'error' => 0];

        $this->assertFalse(media_upload('media', null, $file));
        $this->assertSame(
            ['Filextension changed from .png to .jpg!', 'The uploaded content did not match the .jpg file extension.'],
            $this->messages
        );
    }

    public function testUploadUsesFilesAndStopsOnUploadErrors(): void
    {
        $_FILES['upload'] = ['name' => 'image.png', 'tmp_name' => '', 'error' => UPLOAD_ERR_PARTIAL];

        $this->assertFalse(media_upload('media'));
        $this->assertSame([], $this->messages, 'the media manager reports upload errors');
    }

    public function testUploadNeedsTheSecurityToken(): void
    {
        $_REQUEST['sectok'] = 'wrong';

        $this->assertFalse(media_upload('media', null, ['name' => 'x.png', 'tmp_name' => '', 'error' => 0]));
        $this->assertFalse(media_upload_xhr('media'));
    }

    public function testXhrUploadRejectsIncompleteBodies(): void
    {
        global $INPUT;
        $INPUT->get->set('qqfile', 'incomplete.vtt');
        $_SERVER['CONTENT_LENGTH'] = '100';

        $this->assertFalse(media_upload_xhr('media'));
        $this->assertFileDoesNotExist(mediaFN('media:incomplete.vtt'));
    }

    public function testXhrUploadSavesTheRequestBody(): void
    {
        global $INPUT;
        $INPUT->get->set('qqfile', 'xhr.vtt');
        unset($_SERVER['CONTENT_LENGTH']);

        // the CLI has an empty request body
        $this->assertSame('media:xhr.vtt', media_upload_xhr('media'));
        $this->assertStringEqualsFile(mediaFN('media:xhr.vtt'), '');
        $this->assertSame(['Upload successful'], $this->messages);
    }

    public function testXhrUploadReportsSaveErrors(): void
    {
        global $INPUT;
        $INPUT->get->set('qqfile', 'xhr.exe');

        $this->assertFalse(media_upload_xhr('media'));
        $this->assertSame(['Upload denied. This file extension is forbidden!'], $this->messages);
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function badContentProvider(): array
    {
        return [
            'html in an image' => ['<html><body>x', 'bad.png', 'uploadxss'],
            'gif with other content' => ['no gif', 'bad.gif', 'uploadbadcontent'],
            'jpeg with other content' => ['no jpeg', 'bad.jpg', 'uploadbadcontent'],
            'spam in a text file' => ['visit http://example.com/fetish', 'bad.vtt', 'uploadspam'],
        ];
    }

    #[DataProvider('badContentProvider')]
    public function testSaveRejectsBadContent(string $content, string $name, string $message): void
    {
        global $conf, $INFO, $USERINFO, $lang;
        $conf['usewordblock'] = 1;
        $tmp = io_mktmpdir() . '/' . $name;
        file_put_contents($tmp, $content);
        [$ext, $mime] = mimetype($name);

        $INFO['userinfo'] = $USERINFO;
        // a mismatching image makes media_contentcheck() warn about getimagesize() returning false
        $file = ['name' => $tmp, 'mime' => $mime, 'ext' => $ext];
        $result = @media_save($file, "media:$name", false, AUTH_UPLOAD, 'copy');

        $this->assertSame([sprintf($lang[$message], ".$ext"), -1], $result);
        $this->assertFileDoesNotExist(mediaFN("media:$name"));
    }

    public function testContentcheckAllowsMatchingContent(): void
    {
        global $conf;
        $conf['iexssprotect'] = 0;
        $html = io_mktmpdir() . '/page.vtt';
        file_put_contents($html, '<html>allowed without protection</html>');

        $this->assertSame(0, media_contentcheck(mediaFN(self::PNG), 'image/png'));
        $this->assertSame(0, media_contentcheck(mediaFN(self::JPEG), 'image/jpeg'));
        $this->assertSame(0, media_contentcheck($html, 'text/vtt'));
    }

    public function testSaveOverwritesOnlyWithPermission(): void
    {
        global $conf;
        $id = 'media:overwrite.png';
        $this->copyFixture(self::PNG, $id);
        $file = ['name' => $this->copyFixture(self::PNG), 'mime' => 'image/png', 'ext' => 'png'];

        $exists = ['File already exists. Nothing done.', 0];

        $this->assertSame($exists, media_save($file, $id, false, AUTH_DELETE, 'copy'));

        $conf['mediarevisions'] = 0;
        $this->assertSame($exists, media_save($file, $id, true, AUTH_UPLOAD, 'copy'));
        $this->assertSame($id, media_save($file, $id, true, AUTH_DELETE, 'copy'));
    }

    public function testSaveEventCanStopTheUpload(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('MEDIA_UPLOAD_FINISH', 'BEFORE', null, function (Event $event) {
            $event->preventDefault();
            $event->result = ['Stopped by plugin', -1];
        });
        $file = ['name' => $this->copyFixture(self::PNG), 'mime' => 'image/png', 'ext' => 'png'];

        $result = media_save($file, 'media:stopped.png', false, AUTH_UPLOAD, 'copy');

        $this->assertSame(['Stopped by plugin', -1], $result);
        $this->assertFalse(_media_upload_action(['incomplete']));
    }

    public function testUploadFinishLogsCreateEditAndRevert(): void
    {
        global $REV;
        $REV = '';
        $id = 'media:logged.vtt';
        $tmp = io_mktmpdir();
        file_put_contents("$tmp/one", 'one');
        file_put_contents("$tmp/two", 'second');
        file_put_contents("$tmp/three", 'third!!');

        $this->assertSame($id, media_upload_finish("$tmp/one", mediaFN($id), $id, 'text/vtt', false, 'copy'));
        $this->waitForTick();
        $this->assertSame($id, media_upload_finish("$tmp/two", mediaFN($id), $id, 'text/vtt', true, 'copy'));
        $this->waitForTick();
        $REV = 1_700_000_000;
        $this->assertSame($id, media_upload_finish("$tmp/three", mediaFN($id), $id, 'text/vtt', true, 'copy'));

        $changes = $this->changes($id);
        $this->assertSame(
            [DOKU_CHANGE_TYPE_CREATE, DOKU_CHANGE_TYPE_EDIT, DOKU_CHANGE_TYPE_REVERT],
            array_column($changes, 'type')
        );
        $this->assertSame([3, 3, 1], array_column($changes, 'sizechange'));
        $this->assertSame('1700000000', $changes[2]['extra']);
        $this->assertCount(2, glob(dirname(mediaFN($id, 1)) . '/logged.*.vtt') ?: [], 'both old versions in the attic');
        $this->assertStringEqualsFile(mediaFN($id), 'third!!');
    }

    public function testUploadFinishReportsAFailedMove(): void
    {
        $id = 'media:failed.vtt';
        $result = media_upload_finish('/nonexisting', mediaFN($id), $id, 'text/vtt', false, 'copy_uploaded_file');

        $this->assertSame(['Upload failed. Maybe wrong permissions?', -1], $result);
    }

    public function testSaveOldRevisionLogsExternalEdits(): void
    {
        $id = 'media:external.vtt';
        io_saveFile(mediaFN($id), 'created outside');
        touch(mediaFN($id), 1_700_000_000);
        clearstatcache();

        $this->assertSame(1_700_000_000, media_saveOldRevision($id));
        $this->assertStringEqualsFile(mediaFN($id, 1_700_000_000), 'created outside');
        $this->assertSame([['created - external edit', 15]], array_map(
            static fn($c) => [$c['sum'], $c['sizechange']],
            $this->changes($id)
        ));

        io_saveFile(mediaFN($id), 'changed outside again');
        touch(mediaFN($id), 1_700_000_100);
        clearstatcache();

        $this->assertSame(1_700_000_100, media_saveOldRevision($id));
        $changes = $this->changes($id);
        $this->assertSame(DOKU_CHANGE_TYPE_EDIT, $changes[1]['type']);
        $this->assertSame(6, $changes[1]['sizechange']);
    }

    public function testSaveOldRevisionWithoutRevisions(): void
    {
        global $conf;
        $conf['mediarevisions'] = 0;
        $id = 'media:norevs.vtt';
        io_saveFile(mediaFN($id), 'content');
        touch(mediaFN($id), 1_700_000_000);
        clearstatcache();

        $this->assertSame(1_700_000_000, media_saveOldRevision($id));
        $this->assertFileDoesNotExist(mediaFN($id, 1_700_000_000));
        $this->assertSame('', media_saveOldRevision('media:missing.vtt'));
    }

    public function testRestoreOfADeletedFile(): void
    {
        $id = 'media:deleted.vtt';
        io_saveFile(mediaFN($id), 'old content');
        touch(mediaFN($id), 1_700_000_000);
        clearstatcache();
        media_saveOldRevision($id);
        unlink(mediaFN($id));

        $this->assertSame($id, media_restore($id, 1_700_000_000));
        $this->assertStringEqualsFile(mediaFN($id), 'old content');

        $this->assertFalse(media_restore($id, 1_600_000_000), 'missing revision');
    }

    public function testCropImage(): void
    {
        $file = $this->copyFixture(self::PNG);

        $cropped = media_crop_image($file, 'png', 20, 10);

        $this->assertNotSame($file, $cropped);
        $this->assertSame([20, 10], array_slice((array)getimagesize($cropped), 0, 2));
    }

    public function testModImageReturnsTheOriginalOnErrors(): void
    {
        $file = io_mktmpdir() . '/broken.png';
        file_put_contents($file, 'no image');

        // the image library warns about the broken file
        $this->assertSame($file, @media_resize_image($file, 'png', 20, 10));
        $this->assertSame($file, media_resize_image($file, 'png', 2001), 'too large');
    }

    public function testTokenForExternalImages(): void
    {
        $this->assertSame('', media_get_token('wiki:image.png', 0, 0));
        $this->assertSame(6, strlen(media_get_token('https://example.com/image.png', 0, 0)));
        $this->assertNotSame(
            media_get_token('https://example.com/image.png', 0, 0),
            media_get_token('https://example.com/image.png', 10, 0)
        );
    }

    public function testGetFromUrlCachesTheDownload(): void
    {
        global $conf;
        $conf['fetchsize'] = 1024 * 1024;
        $url = self::$server->url . '/image.png';

        $local = media_get_from_URL($url, 'png', -1);

        $this->assertIsString($local);
        $this->assertFileEquals(mediaFN('wiki:kind_zu_katze.png'), $local);

        touch($local, 1_700_000_000);
        clearstatcache();
        $this->assertSame($local, media_get_from_URL($url, 'png', -1), 'cache without expiry');
        $this->assertSame(1_700_000_000, filemtime($local));

        $this->assertSame($local, media_get_from_URL($url, 'png', 60), 'expired cache is fetched again');
        clearstatcache();
        $this->assertGreaterThan(1_700_000_000, filemtime($local));
    }

    public function testGetFromUrlOnlyAcceptsImages(): void
    {
        global $conf;
        $conf['fetchsize'] = 1024 * 1024;
        $url = self::$server->url;

        $this->assertFalse(media_get_from_URL("$url/fake.png", 'png', -1), 'not an image');
        $this->assertFileDoesNotExist(getCacheName(strtolower("$url/fake.png"), '.media.png'));
        $this->assertFalse(media_get_from_URL("$url/page.png", 'png', -1), 'not an image type');
        $this->assertFalse(media_get_from_URL("$url/missing.png", 'png', -1));
        $this->assertFalse(media_image_download("$url/image.png", io_mktmpdir() . '/nodir/file.png'));

        $conf['fetchsize'] = 0;
        $this->assertFalse(media_get_from_URL("$url/image.png", 'png', -1), 'fetching disabled');
    }

    public function testTrackfilesFindsSubtitlesAndCaptions(): void
    {
        io_saveFile(mediaFN('media:video.sub.en.vtt'), 'WEBVTT');
        io_saveFile(mediaFN('media:video.cap.de.vtt'), 'WEBVTT');
        io_saveFile(mediaFN('media:video.xxx.de.vtt'), 'WEBVTT');

        $tracks = media_trackfiles('media:video.webm');
        ksort($tracks);

        $this->assertSame([
            'media:video.cap.de.vtt' => ['captions', 'de'],
            'media:video.sub.en.vtt' => ['subtitles', 'en'],
        ], $tracks);
    }
}
