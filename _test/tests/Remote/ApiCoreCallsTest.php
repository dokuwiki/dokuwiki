<?php

namespace dokuwiki\test\Remote;

use dokuwiki\ChangeLog\PageChangeLog;
use dokuwiki\Extension\Event;
use dokuwiki\Remote\AccessDeniedException;
use dokuwiki\Remote\Api;
use dokuwiki\Remote\RemoteException;
use dokuwiki\Remote\Response\Media;
use dokuwiki\Remote\Response\Page;
use dokuwiki\Remote\Response\PageChange;
use dokuwiki\Remote\Response\User;
use dokuwiki\Search\Indexer;
use dokuwiki\test\mock\AuthRecordingPlugin;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Core API calls with ACL enabled: error codes and less common paths
 *
 * jane (group user) is logged in by default, admin is a superuser.
 */
class ApiCoreCallsTest extends DokuWikiTest
{
    protected AuthRecordingPlugin $authPlugin;

    protected Api $api;

    public function setUp(): void
    {
        parent::setUp();
        global $auth, $AUTH_ACL, $conf;

        $this->authPlugin = new AuthRecordingPlugin();
        $this->authPlugin->users['admin'] = [
            'pass' => 'secret',
            'name' => 'Admin',
            'mail' => 'admin@example.com',
            'grps' => ['admin'],
        ];
        $auth = $this->authPlugin;

        $conf['useacl'] = 1;
        $conf['superuser'] = '@admin';
        $conf['remote'] = 1;
        $conf['remoteuser'] = '';
        $AUTH_ACL = [
            "*\t@ALL\t1",
            "*\t@user\t16",
            "private:*\t@ALL\t0",
            "readonly:*\t@user\t1",
        ];
        $this->login('jane');

        $this->api = new Api();
    }

    public function tearDown(): void
    {
        global $USERINFO, $INFO;
        unset($_SERVER['REMOTE_USER']);
        $USERINFO = null;
        $INFO = null;
        parent::tearDown();
    }

    private function login(string $user): void
    {
        global $USERINFO;
        $_SERVER['REMOTE_USER'] = $user;
        $USERINFO = $this->authPlugin->getUserData($user);
    }

    /**
     * @param array<string, mixed> $args
     */
    private function callError(string $method, array $args): RemoteException
    {
        try {
            $this->api->call($method, $args);
        } catch (RemoteException $e) {
            return $e;
        }
        $this->fail("$method did not fail");
    }

    /**
     * @return array<string, array{string, array<string, mixed>, class-string, int, string}>
     */
    public static function provideErrors(): array
    {
        $denied = AccessDeniedException::class;
        $failed = RemoteException::class;
        $badPage = 'Empty or invalid page ID given';
        $noPage = 'The requested page (revision) does not exist';
        $noRead = 'You are not allowed to read this page';
        $noEdit = 'You are not allowed to edit this page';
        $noMedia = 'The requested media file (revision) does not exist';
        $noMediaRead = 'You are not allowed to read this media file';
        $private = ['page' => 'private:secret'];
        $readonly = ['page' => 'readonly:page', 'text' => 'text'];
        $privateMedia = ['media' => 'private:img.png'];
        $missingMedia = ['media' => 'wiki:nope.png'];
        $emptyFile = ['media' => 'wiki:new.vtt', 'base64' => ''];
        return [
            'invalid page id' => ['core.getPage', ['page' => ':::'], $failed, 131, $badPage],
            'invalid page id for acl check' => ['core.aclCheck', ['page' => ''], $failed, 131, $badPage],
            'missing page' => ['core.getPageInfo', ['page' => 'nope'], $failed, 121, $noPage],
            'missing revision' => ['core.getPageHTML', ['page' => 'wiki:dokuwiki', 'rev' => 1], $failed, 121, $noPage],
            'missing page for links' => ['core.getPageLinks', ['page' => 'nope'], $failed, 121, $noPage],
            'unreadable page' => ['core.getPage', $private, $denied, 111, $noRead],
            'unreadable history' => ['core.getPageHistory', $private, $denied, 111, $noRead],
            'unreadable backlinks' => ['core.getPageBackLinks', $private, $denied, 111, $noRead],
            'read-only page' => ['core.savePage', $readonly, $denied, 111, $noEdit],
            'read-only page append' => ['core.appendPage', $readonly, $denied, 111, $noEdit],
            'empty new page' => [
                'core.savePage',
                ['page' => 'playground:new', 'text' => " \n"],
                $failed,
                132,
                'Refusing to write an empty new wiki page',
            ],
            'unreadable media' => ['core.getMedia', $privateMedia, $denied, 211, $noMediaRead],
            'missing media' => ['core.getMedia', $missingMedia, $failed, 221, $noMedia],
            'unreadable media info' => ['core.getMediaInfo', $privateMedia, $denied, 211, $noMediaRead],
            'unreadable media usage' => ['core.getMediaUsage', $privateMedia, $denied, 211, $noMediaRead],
            'missing media usage' => ['core.getMediaUsage', $missingMedia, $failed, 221, $noMedia],
            'unreadable media history' => ['core.getMediaHistory', $privateMedia, $denied, 211, $noMediaRead],
            'missing media history' => ['core.getMediaHistory', $missingMedia, $failed, 221, $noMedia],
            'invalid media id' => [
                'core.saveMedia',
                ['media' => ':::', 'base64' => 'eA=='],
                $failed,
                231,
                'Empty or invalid media ID given',
            ],
            'invalid base64' => [
                'core.saveMedia',
                ['media' => 'wiki:new.vtt', 'base64' => '!!!'],
                $failed,
                234,
                'Invalid base64 encoded data',
            ],
            'empty file' => ['core.saveMedia', $emptyFile, $failed, 235, 'Empty file given'],
            'not deletable media' => [
                'core.deleteMedia',
                ['media' => 'readonly:img.png'],
                $denied,
                212,
                'You are not allowed to delete this media file',
            ],
            'missing media delete' => ['core.deleteMedia', $missingMedia, $failed, 221, $noMedia],
            'acl check of another user' => [
                'core.aclCheck',
                ['page' => 'wiki:dokuwiki', 'user' => 'admin'],
                $denied,
                114,
                'Only admins are allowed to check ACL for other users',
            ],
        ];
    }

    /**
     * @param array<string, mixed> $args
     * @param class-string $class
     */
    #[DataProvider('provideErrors')]
    public function testErrors(string $method, array $args, string $class, int $code, string $message): void
    {
        $error = $this->callError($method, $args);

        $this->assertInstanceOf($class, $error);
        $this->assertSame($code, $error->getCode());
        $this->assertSame($message, $error->getMessage());
    }

    public function testSavePageLockedByAnotherUser(): void
    {
        $this->login('admin');
        lock('playground:locked');
        $this->login('jane');

        $error = $this->callError('core.savePage', ['page' => 'playground:locked', 'text' => 'mine']);

        $this->assertSame(133, $error->getCode());
        $this->assertSame('The page is currently locked', $error->getMessage());
        $this->assertFalse(page_exists('playground:locked'));
    }

    public function testSavePageBlockedBySpamFilter(): void
    {
        global $conf, $INFO;
        $conf['usewordblock'] = 1;
        $INFO = ['userinfo' => $this->authPlugin->getUserData('jane')];

        $error = $this->callError('core.savePage', ['page' => 'playground:spam', 'text' => 'buy zoosex here']);

        $this->assertSame(134, $error->getCode());
        $this->assertSame('The page content was blocked by the spam filter', $error->getMessage());
        $this->assertFalse(page_exists('playground:spam'));
    }

    public function testSavePageDefaultSummaries(): void
    {
        global $lang;
        $id = 'playground:summaries';

        $this->assertTrue($this->api->call('core.savePage', ['page' => $id, 'text' => 'first']));
        $created = (new PageChangeLog($id))->getRevisionInfo((int)filemtime(wikiFN($id)));
        $this->assertIsArray($created);
        $this->assertSame($lang['created'], $created['sum']);
        $this->assertSame('jane', $created['user']);

        $this->waitForTick();
        $this->assertTrue($this->api->call('core.savePage', ['page' => $id, 'text' => '']));
        $this->assertFalse(page_exists($id));
        $changelog = new PageChangeLog($id);
        $deleted = $changelog->getRevisionInfo((int)$changelog->lastRevision());
        $this->assertIsArray($deleted);
        $this->assertSame($lang['deleted'], $deleted['sum']);
    }

    public function testMissingPageReturnsTemplate(): void
    {
        io_saveFile(dirname(wikiFN('tpl:new')) . '/_template.txt', 'Template for @PAGE@');

        $this->assertSame('Template for new', $this->api->call('core.getPage', ['page' => 'tpl:new']));
        // no template for older revisions
        $this->assertSame('', $this->api->call('core.getPage', ['page' => 'tpl:new', 'rev' => 1234]));
    }

    public function testAppendToMissingPageAppendsToTemplate(): void
    {
        io_saveFile(dirname(wikiFN('tpl:fresh')) . '/_template.txt', 'Template for @PAGE@');

        $this->assertTrue($this->api->call('core.appendPage', ['page' => 'tpl:fresh', 'text' => "\nappended"]));

        $this->assertSame("Template for fresh\nappended", rawWiki('tpl:fresh'));
    }

    public function testAclCheckOfUnknownUserAsAdmin(): void
    {
        $this->login('admin');

        // unknown users get no groups, not even @user
        $this->assertSame(AUTH_READ, $this->api->call('core.aclCheck', ['page' => 'wiki:dokuwiki', 'user' => 'ghost']));
        $this->assertSame(
            AUTH_DELETE,
            $this->api->call('core.aclCheck', ['page' => 'wiki:dokuwiki', 'user' => 'jane'])
        );
        $this->assertSame(
            AUTH_NONE,
            $this->api->call('core.aclCheck', ['page' => 'private:x', 'user' => 'jane', 'groups' => ['user']])
        );
    }

    public function testLogoff(): void
    {
        global $conf, $auth;

        $loggedOff = $this->api->call('core.logoff');
        $this->assertArrayNotHasKey('REMOTE_USER', $_SERVER);
        $this->assertTrue($this->authPlugin->loggedOff);

        $conf['useacl'] = 0;
        $withoutAcl = $this->api->call('core.logoff');

        $conf['useacl'] = 1;
        $auth = null;
        $withoutBackend = $this->api->call('core.logoff');

        $this->assertSame([1, 0, 0], [$loggedOff, $withoutAcl, $withoutBackend]);
    }

    public function testLoginWithExternalAuth(): void
    {
        global $auth;
        $auth = new class (['external' => true]) extends AuthRecordingPlugin {
            /** @var list<array{string, string}> */
            public array $external = [];

            public function trustExternal($user, $pass, $sticky = false)
            {
                $this->external[] = [$user, $pass];
                return $user === 'jane';
            }
        };

        $this->assertTrue($this->api->call('core.login', ['user' => 'jane', 'pass' => "se\x01cret"]));
        $this->assertFalse($this->api->call('core.login', ['user' => 'joe', 'pass' => 'x']));
        // control characters are stripped before the backend sees the credentials
        $this->assertSame([['jane', 'secret'], ['joe', 'x']], $auth->external);
    }

    public function testListAllPagesWithHash(): void
    {
        (new Indexer())->addPage('wiki:dokuwiki');
        (new Indexer())->addPage('private:secret');
        saveWikiText('private:secret', 'hidden', 'create');

        $pages = json_decode(
            (string)json_encode($this->api->call('core.listPages', ['namespace' => '', 'depth' => 0, 'hash' => true])),
            true
        );

        $hashes = array_column((array)$pages, 'hash', 'id');
        $this->assertSame(md5(trim(rawWiki('wiki:dokuwiki'))), $hashes['wiki:dokuwiki']);
        // unreadable pages are left out
        $this->assertArrayNotHasKey('private:secret', $hashes);
    }

    public function testCurrentMediaRevisionCanBeRequestedByTimestamp(): void
    {
        $id = 'wiki:dokuwiki-128.png';
        $mtime = (int)filemtime(mediaFN($id));

        $this->assertSame(
            base64_encode((string)file_get_contents(mediaFN($id))),
            $this->api->call('core.getMedia', ['media' => $id, 'rev' => $mtime])
        );
        $info = json_decode(
            (string)json_encode($this->api->call('core.getMediaInfo', ['media' => $id, 'rev' => $mtime])),
            true
        );
        $this->assertIsArray($info);
        $this->assertSame($mtime, $info['revision']);
    }

    public function testSaveMediaAcceptsWrappedBase64Url(): void
    {
        $data = "WEBVTT\n\n00:00.000 --> 00:01.000\n\xc3\xbf\xef\xbb\xbf?>";
        $base64url = chunk_split(strtr(base64_encode($data), '+/', '-_'), 8, "\r\n");
        $this->assertMatchesRegularExpression('/[-_]/', $base64url);

        $this->assertTrue($this->api->call('core.saveMedia', ['media' => 'wiki:sub.vtt', 'base64' => $base64url]));
        $this->assertSame($data, file_get_contents(mediaFN('wiki:sub.vtt')));

        $info = json_decode(
            (string)json_encode($this->api->call('core.getMediaInfo', ['media' => 'wiki:sub.vtt', 'author' => true])),
            true
        );
        $this->assertIsArray($info);
        $this->assertSame('jane', $info['author']);
    }

    public function testSaveMediaDoesNotOverwriteByDefault(): void
    {
        global $lang;
        $base64 = base64_encode("WEBVTT\n");
        $this->assertTrue($this->api->call('core.saveMedia', ['media' => 'wiki:twice.vtt', 'base64' => $base64]));

        $error = $this->callError(
            'core.saveMedia',
            ['media' => 'wiki:twice.vtt', 'base64' => base64_encode("WEBVTT\n\nNOTE new\n")]
        );

        $this->assertSame(236, $error->getCode());
        $this->assertSame('Failed to save media: ' . $lang['uploadexist'], $error->getMessage());
        $this->assertSame("WEBVTT\n", file_get_contents(mediaFN('wiki:twice.vtt')));
    }

    public function testMediaUsageAndDeletingUsedMedia(): void
    {
        $id = 'wiki:dokuwiki-128.png';
        saveWikiText('playground:uses', "{{{$id}}}", 'uses the logo');
        saveWikiText('private:uses', "{{{$id}}}", 'uses the logo too');
        (new Indexer())->addPage('playground:uses');
        (new Indexer())->addPage('private:uses');

        $usage = $this->api->call('core.getMediaUsage', ['media' => $id]);
        $this->assertIsArray($usage);
        $this->assertContains('playground:uses', $usage);
        // pages the user can't read are left out
        $this->assertNotContains('private:uses', $usage);

        $error = $this->callError('core.deleteMedia', ['media' => $id]);
        $this->assertSame(232, $error->getCode());
        $this->assertSame('Media file is still referenced', $error->getMessage());
        $this->assertFileExists(mediaFN($id));
    }

    public function testDeleteMediaPreventedByPlugin(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('MEDIA_DELETE_FILE', 'BEFORE', null, static function (Event $event) {
            $event->preventDefault();
        });

        $base64 = base64_encode("WEBVTT\n");
        $this->assertTrue($this->api->call('core.saveMedia', ['media' => 'wiki:keep.vtt', 'base64' => $base64]));

        $error = $this->callError('core.deleteMedia', ['media' => 'wiki:keep.vtt']);

        $this->assertSame(233, $error->getCode());
        $this->assertSame('Failed to delete media file', $error->getMessage());
        $this->assertFileExists(mediaFN('wiki:keep.vtt'));
    }

    /**
     * @param mixed $items list of Page or Media responses
     * @return string[]
     */
    private function ids(mixed $items): array
    {
        $this->assertIsArray($items);
        /** @var array<Page|Media> $items */
        return array_map(static fn(Page|Media $item) => $item->id, $items);
    }

    public function testListPagesDefaultDepth(): void
    {
        saveWikiText('apitoplevel', 'text', 'create');
        saveWikiText('apins:sub:page', 'text', 'create');

        $ids = $this->ids($this->api->call('core.listPages', []));

        // in the root namespace depth 1 also lists the pages of the first level namespaces
        $this->assertContains('apitoplevel', $ids);
        $this->assertContains('wiki:syntax', $ids);
        $this->assertNotContains('apins:sub:page', $ids);
    }

    public function testListPagesInNestedNamespace(): void
    {
        saveWikiText('apins:sub:page', 'text', 'create');
        saveWikiText('apins:sub:deep:page', 'text', 'create');

        $pages = $this->api->call('core.listPages', ['namespace' => 'apins:sub']);

        $this->assertSame(['apins:sub:page'], $this->ids($pages));
        $this->assertIsArray($pages);
        $this->assertInstanceOf(Page::class, $pages[0]);
        $this->assertSame('', $pages[0]->hash);
        $this->assertSame(
            ['apins:sub:deep:page', 'apins:sub:page'],
            $this->ids($this->api->call('core.listPages', ['namespace' => 'apins:sub', 'depth' => 2]))
        );
    }

    public function testListAllPagesFromIndex(): void
    {
        global $conf, $AUTH_ACL;
        $conf['hidepages'] = '^:hidden:';
        $AUTH_ACL[] = "zread:*\t@user\t1";
        foreach (['zread:page', 'apiall:b', 'apiall:a', 'hidden:page', 'private:page'] as $id) {
            saveWikiText($id, 'text', 'create');
            (new Indexer())->addPage($id);
        }

        $ids = $this->ids($this->api->call('core.listPages', ['depth' => 0]));

        $listed = array_values(array_intersect($ids, [
            'apiall:a', 'apiall:b', 'hidden:page', 'private:page', 'zread:page',
        ]));
        sort($listed);
        $this->assertSame(['apiall:a', 'apiall:b', 'zread:page'], $listed);
    }

    public function testPageHistorySkipsMissingRevisions(): void
    {
        $id = 'apihistory';
        $revs = [];
        foreach (['one', 'two', 'three', 'four'] as $text) {
            $this->waitForTick(true);
            saveWikiText($id, $text, $text);
            $revs[] = (int)filemtime(wikiFN($id));
        }
        unlink(wikiFN($id, $revs[1]));

        $history = $this->api->call('core.getPageHistory', ['page' => $id]);
        $this->assertIsArray($history);
        /** @var PageChange[] $history */
        $this->assertSame(
            [$revs[3], $revs[2], $revs[0]],
            array_map(static fn($change) => $change->revision, $history)
        );
    }

    public function testLockAndUnlockPages(): void
    {
        global $AUTH_ACL;
        $AUTH_ACL[] = "editonly:*\t@user\t2";
        $pages = ['', 'readonly:page', 'editonly:page', 'apilock'];

        $this->assertSame(['editonly:page', 'apilock'], $this->api->call('core.lockPages', ['pages' => $pages]));
        $this->assertSame(['editonly:page', 'apilock'], $this->api->call('core.unlockPages', ['pages' => $pages]));
    }

    public function testSavePageSummaries(): void
    {
        global $lang;
        $id = 'apisummary';

        $this->api->call('core.savePage', ['page' => $id, 'text' => 'first']);
        $this->waitForTick(true);
        $this->api->call('core.savePage', ['page' => $id, 'text' => 'second']);
        $this->waitForTick(true);
        $this->api->call('core.savePage', ['page' => $id, 'text' => '']);

        $changelog = new PageChangeLog($id);
        $sums = array_map(
            static fn($rev) => ($changelog->getRevisionInfo($rev) ?: [])['sum'] ?? null,
            $changelog->getRevisions(-1, 3)
        );
        $this->assertSame([$lang['deleted'], '', $lang['created']], $sums);
    }

    public function testSavePageUnlocksAndIndexes(): void
    {
        $this->api->call('core.savePage', ['page' => 'apiindexed', 'text' => 'text']);

        $this->assertFileDoesNotExist(wikiLockFN('apiindexed'));
        $this->assertContains('apiindexed', (new Indexer())->getAllPages());
    }

    public function testListMediaDefaults(): void
    {
        io_saveFile(mediaFN('apiroot.png'), 'png');
        io_saveFile(mediaFN('apimedia:sub:img.png'), 'png');
        io_saveFile(mediaFN('apimedia:sub:deep:img.png'), 'png');

        $root = $this->ids($this->api->call('core.listMedia', []));
        $this->assertContains('apiroot.png', $root);
        $this->assertNotContains('wiki:dokuwiki-128.png', $root);

        $media = $this->api->call('core.listMedia', ['namespace' => 'apimedia:sub']);
        $this->assertSame(['apimedia:sub:img.png'], $this->ids($media));
        $this->assertIsArray($media);
        $this->assertInstanceOf(Media::class, $media[0]);
        $this->assertSame('', $media[0]->hash);
    }

    public function testMediaNeedsOnlyReadPermission(): void
    {
        global $AUTH_ACL;
        $this->login('admin');
        $this->api->call('core.saveMedia', ['media' => 'readonly:file.vtt', 'base64' => base64_encode("WEBVTT\n")]);
        $this->login('jane');
        $AUTH_ACL[] = "readonly:*\t@user\t1";

        $this->assertSame(
            base64_encode("WEBVTT\n"),
            $this->api->call('core.getMedia', ['media' => 'readonly:file.vtt'])
        );
        $this->assertIsObject($this->api->call('core.getMediaInfo', ['media' => 'readonly:file.vtt']));
        $this->assertSame([], $this->api->call('core.getMediaUsage', ['media' => 'readonly:file.vtt']));
        $this->assertIsArray($this->api->call('core.getMediaHistory', ['media' => 'readonly:file.vtt']));
    }

    public function testLoginWithoutAcl(): void
    {
        global $conf, $auth;
        $conf['useacl'] = 0;
        $this->assertFalse((bool)$this->api->call('core.login', ['user' => 'jane', 'pass' => 'secret']));

        $conf['useacl'] = 1;
        $auth = null;
        $this->assertFalse((bool)$this->api->call('core.login', ['user' => 'jane', 'pass' => 'secret']));
    }

    public function testWhoAmI(): void
    {
        $user = $this->api->call('core.whoAmI', []);

        $this->assertInstanceOf(User::class, $user);
        $this->assertSame('jane', $user->login);
    }

    public function testAclCheckForOwnNameIgnoresCase(): void
    {
        global $auth;
        $auth = new class extends AuthRecordingPlugin {
            public function isCaseSensitive()
            {
                return false;
            }
        };

        // allowed without admin rights, the groups are not looked up
        $this->assertSame(AUTH_READ, $this->api->call('core.aclCheck', ['page' => 'wiki:syntax', 'user' => 'JANE']));
    }
}
