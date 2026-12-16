<?php

namespace dokuwiki\test\Remote;

use dokuwiki\Remote\AccessDeniedException;
use dokuwiki\Remote\Response\Link;
use dokuwiki\Remote\Response\Media;
use dokuwiki\Remote\Response\MediaChange;
use dokuwiki\Remote\Response\PageChange;
use dokuwiki\Remote\Response\User;
use dokuwiki\test\mock\AuthRecordingPlugin;
use DokuWikiTest;

class ResponseTest extends DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        global $auth, $conf, $USERINFO;

        $authPlugin = new AuthRecordingPlugin();
        $authPlugin->users['admin'] = [
            'pass' => 'secret',
            'name' => 'Admin',
            'mail' => 'admin@example.com',
            'grps' => ['admin'],
        ];
        $auth = $authPlugin;
        $conf['superuser'] = '@admin';
        // auth_ismanager() caches by user and groups, a group of our own keeps other tests' results out
        $conf['manager'] = '@remotemanagers';
        $_SERVER['REMOTE_USER'] = 'jane';
        $USERINFO = ['name' => 'Jane Session', 'mail' => 'session@example.com', 'grps' => ['user', 'remotemanagers']];
    }

    public function tearDown(): void
    {
        global $USERINFO;
        unset($_SERVER['REMOTE_USER']);
        $USERINFO = null;
        parent::tearDown();
    }

    public function testCurrentUserComesFromSession(): void
    {
        $user = new User();

        $this->assertSame(
            [
                'login' => 'jane',
                'name' => 'Jane Session',
                'mail' => 'session@example.com',
                'groups' => ['user', 'remotemanagers'],
                'isadmin' => false,
                'ismanager' => true,
            ],
            get_object_vars($user)
        );
        $this->assertSame('jane', (string)$user);
    }

    public function testOtherUserComesFromBackend(): void
    {
        $user = new User('admin');

        $this->assertSame(
            [
                'login' => 'admin',
                'name' => 'Admin',
                'mail' => 'admin@example.com',
                'groups' => ['admin'],
                'isadmin' => true,
                'ismanager' => true,
            ],
            get_object_vars($user)
        );
    }

    public function testGivenDataWins(): void
    {
        $user = new User('admin', 'Boss', 'boss@example.com', ['remoteguests']);

        $this->assertSame(
            ['Boss', 'boss@example.com', ['remoteguests'], false],
            [$user->name, $user->mail, $user->groups, $user->isadmin]
        );
    }

    public function testNoUserWithoutLogin(): void
    {
        unset($_SERVER['REMOTE_USER']);

        $this->expectException(AccessDeniedException::class);
        $this->expectExceptionCode(-32604);
        $this->expectExceptionMessage('No user available');
        new User();
    }

    public function testStringRepresentations(): void
    {
        $this->assertSame('https://example.com/', (string)new Link('external', 'x', 'https://example.com/'));
        $this->assertSame('wiki:start@123', (string)new PageChange('wiki:start', 123, 'jane', '::1', 'sum', 'E', 4));
        $this->assertSame('wiki:a.png@123', (string)new MediaChange('wiki:a.png', 123, 'jane', '::1', 'sum', 'C', 4));
        $this->assertSame('wiki:a.png@123', (string)new Media('wiki:a.png', 123, 0, 1, 1, false));
    }

    public function testMediaAuthorOfUnknownRevision(): void
    {
        $media = new Media('wiki:dokuwiki-128.png', 1, 0, 0);
        $media->retrieveAuthor();

        $this->assertSame('', $media->author);
    }
}
