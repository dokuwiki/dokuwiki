<?php

use dokuwiki\Cache\CacheRenderer;
use dokuwiki\Extension\Event;
use dokuwiki\Search\Indexer;
use dokuwiki\test\mock\AuthRecordingPlugin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\RunInSeparateProcess;

/**
 * Helpers in inc/common.php not covered by the older common_* tests
 */
class CommonTest extends DokuWikiTest
{
    private AuthRecordingPlugin $authPlugin;

    public function setUp(): void
    {
        parent::setUp();
        global $auth;
        $this->authPlugin = new AuthRecordingPlugin();
        $auth = $this->authPlugin;
        unset($_SERVER['REMOTE_USER']);
    }

    /**
     * Log in the given user of the auth backend
     */
    private function login(string $user): void
    {
        global $USERINFO, $INFO;
        $_SERVER['REMOTE_USER'] = $user;
        $USERINFO = $this->authPlugin->getUserData($user);
        $INFO['userinfo'] = $USERINFO;
    }

    public function testFormSecurityTokenPrintsOrReturnsTheHiddenField(): void
    {
        $field = '<div class="no"><input type="hidden" name="sectok" value="' . getSecurityToken() . '" /></div>'
            . "\n";

        $this->assertSame($field, formSecurityToken(false));

        ob_start();
        $returned = formSecurityToken();
        $this->assertSame($field, ob_get_clean());
        $this->assertSame($field, $returned);
    }

    public function testBasicinfoForManagers(): void
    {
        global $conf, $AUTH_ACL;
        $conf['manager'] = '@managers';
        $AUTH_ACL = ["*\t@ALL\t8"];
        $this->authPlugin->users['basicmanager'] = [
            'pass' => 'x', 'name' => '', 'mail' => 'm@example.com', 'grps' => ['managers'],
        ];
        $this->login('basicmanager');

        $info = basicinfo('page');

        $this->assertTrue($info['ismanager']);
        $this->assertFalse($info['isadmin']);
        $this->assertSame(AUTH_UPLOAD, $info['perm']);
        $this->assertSame('basicmanager', $info['client']);
        $this->assertSame('basicmanager', $info['userinfo']['name'], 'name falls back to the login');
    }

    /**
     * Prepare a request that shows the given page, breadcrumbs() keeps its result in a static variable
     *
     * @param array<string, string> $crumbs
     */
    private function showPage(string $id, array $crumbs = [], string $act = 'show'): void
    {
        global $ID, $ACT, $INFO;
        saveWikiText($id, "====== Title of $id ======\n", 'created');
        $ID = $id;
        $ACT = $act;
        $INFO['perm'] = AUTH_READ;
        $_SESSION[DOKU_COOKIE] = ['bc' => $crumbs];
    }

    #[RunInSeparateProcess]
    public function testBreadcrumbsAreKeptButNotChangedOutsideShow(): void
    {
        $this->showPage('crumbs:edited', ['start' => 'start'], 'edit');

        $this->assertSame(['start' => 'start'], breadcrumbs());
    }

    #[RunInSeparateProcess]
    public function testBreadcrumbsMoveTheCurrentPageToTheEndAndAreLimited(): void
    {
        global $conf;
        $conf['breadcrumbs'] = 3;
        $this->showPage('crumbs:current', ['a' => 'a', 'crumbs:current' => 'current', 'b' => 'b', 'c' => 'c']);

        $expected = ['b' => 'b', 'c' => 'c', 'crumbs:current' => 'current'];
        $this->assertSame($expected, breadcrumbs());
        /** @var array{bc: array<string, string>} $session */
        $session = $_SESSION[DOKU_COOKIE];
        $this->assertSame($expected, $session['bc']);
    }

    #[RunInSeparateProcess]
    public function testBreadcrumbsUseTheHeadingWhenConfigured(): void
    {
        global $conf;
        $conf['useheading'] = 'navigation';
        $this->showPage('crumbs:titled');

        $this->assertSame(['crumbs:titled' => 'Title of crumbs:titled'], breadcrumbs());
    }

    public function testWlFormatsTheAtParameter(): void
    {
        global $conf;
        $conf['date_at_format'] = 'Y-m-d';
        $conf['userewrite'] = 0;

        $this->assertSame(
            DOKU_BASE . DOKU_SCRIPT . '?id=page&at=' . date('Y-m-d', 1_700_000_000),
            wl('page', ['at' => 1_700_000_000, 'rev' => 0], false, '&')
        );
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function exportlinkProvider(): array
    {
        return [
            'no rewrite' => [0, DOKU_SCRIPT . '?do=export_raw&id=ns:page&a=b'],
            '.htaccess rewrite' => [1, '_export/raw/{id}?a=b'],
            'internal rewrite' => [2, DOKU_SCRIPT . '/{id}?do=export_raw&a=b'],
        ];
    }

    #[DataProvider('exportlinkProvider')]
    public function testExportlink(int $rewrite, string $expected): void
    {
        global $conf;
        $conf['userewrite'] = $rewrite;
        // with URL rewriting on Windows, idfilter() uses ; instead of :
        $expected = str_replace('{id}', idfilter('ns:page'), $expected);

        $this->assertSame(DOKU_BASE . $expected, exportlink('ns:page', 'raw', ['a' => 'b'], false, '&'));
        $this->assertSame(constant('DOKU_URL') . $expected, exportlink('ns:page', 'raw', 'a=b', true, '&'));
    }

    /**
     * @return array<string, array{int, bool, string, string}>
     */
    public static function mlProvider(): array
    {
        return [
            'direct, .htaccess rewrite' => [1, true, '', '_media/{id}'],
            'direct, internal rewrite' => [2, true, 'cache=nocache', 'lib/exe/fetch.php/{id}?cache=nocache'],
            'detail, .htaccess rewrite' => [1, false, 'cache=nocache', '_detail/{id}?cache=nocache'],
            'detail, no rewrite' => [0, false, 'cache=nocache', 'lib/exe/detail.php?cache=nocache&media=ns:img.png'],
            'detail, no rewrite, no params' => [0, false, '', 'lib/exe/detail.php?media=ns:img.png'],
        ];
    }

    #[DataProvider('mlProvider')]
    public function testMlRewriteModes(int $rewrite, bool $direct, string $more, string $expected): void
    {
        global $conf;
        $conf['userewrite'] = $rewrite;
        $expected = str_replace('{id}', idfilter('ns:img.png'), $expected);

        $this->assertSame(DOKU_BASE . $expected, ml('ns:img.png', $more, $direct, '&'));
    }

    public function testCheckwordblockFindsBlockedWordsAndReportsTheUser(): void
    {
        global $conf, $EVENT_HANDLER;
        $conf['usewordblock'] = 1;
        $_SERVER['REMOTE_ADDR'] = '192.0.2.1';
        $this->login('jane');
        $blocked = [];
        $EVENT_HANDLER->register_hook(
            'COMMON_WORDBLOCK_BLOCKED',
            'BEFORE',
            null,
            function (Event $event) use (&$blocked) {
                /** @var array{matches: string[], userinfo: array<string, string>} $data */
                $data = $event->data;
                $blocked[] = $data;
            }
        );

        $this->assertFalse(checkwordblock('harmless text'));
        $this->assertTrue(checkwordblock('see www.example.com/fetish.html for more'));

        $this->assertCount(1, $blocked);
        $this->assertSame(
            ['ip' => '192.0.2.1', 'user' => 'jane', 'name' => 'Jane Doe', 'mail' => 'jane@example.com'],
            $blocked[0]['userinfo']
        );
        $this->assertStringContainsString('fetish', $blocked[0]['matches'][0]);
    }

    public function testCheckwordblockUsesTheEditGlobals(): void
    {
        global $conf, $TEXT, $SUM;
        $conf['usewordblock'] = 1;
        $TEXT = 'harmless';
        $SUM = 'http://example.com/fetish';

        $this->assertTrue(checkwordblock());

        $conf['usewordblock'] = 0;
        $this->assertFalse(checkwordblock());
    }

    public function testCheckwordblockEventCanAllowTheText(): void
    {
        global $conf, $EVENT_HANDLER;
        $conf['usewordblock'] = 1;
        $EVENT_HANDLER->register_hook('COMMON_WORDBLOCK_BLOCKED', 'BEFORE', null, function (Event $event) {
            $event->preventDefault();
        });

        // the event result is lost when the default is prevented
        // @phpstan-ignore method.impossibleType (documented to return bool)
        $this->assertNull(checkwordblock('http://example.com/fetish'));
    }

    public function testGethostsbyaddrsOnlyLooksUpWhenEnabled(): void
    {
        global $conf;
        $conf['dnslookups'] = 0;
        $this->assertSame('127.0.0.1, 192.0.2.1', gethostsbyaddrs('127.0.0.1, 192.0.2.1'));

        $conf['dnslookups'] = 1;
        $this->assertSame(
            gethostbyaddr('127.0.0.1') . ',' . gethostbyaddr('192.0.2.1'),
            gethostsbyaddrs('127.0.0.1, 192.0.2.1')
        );
    }

    public function testLockAndChecklock(): void
    {
        $this->assertFalse(checklock('locked'));

        $_SERVER['REMOTE_USER'] = 'jane';
        lock('locked');
        $this->assertStringEqualsFile(wikiLockFN('locked'), 'jane');
        $this->assertFalse(checklock('locked'), 'own lock');

        $_SERVER['REMOTE_USER'] = 'john';
        $this->assertSame('jane', checklock('locked'));
        unlock('locked');
        $this->assertFileExists(wikiLockFN('locked'), 'only the owner can unlock');

        $_SERVER['REMOTE_USER'] = 'jane';
        unlock('locked');
        $this->assertFileDoesNotExist(wikiLockFN('locked'));
    }

    public function testAnonymousLocksBelongToTheSession(): void
    {
        $_SERVER['REMOTE_ADDR'] = '192.0.2.1';

        lock('anonymous');
        $this->assertStringEqualsFile(wikiLockFN('anonymous'), "192.0.2.1\n" . session_id());

        io_saveFile(wikiLockFN('anonymous'), "192.0.2.2\nothersession");
        $this->assertSame('192.0.2.2', checklock('anonymous'));
    }

    public function testChecklockRemovesExpiredLocks(): void
    {
        global $conf;
        $_SERVER['REMOTE_USER'] = 'jane';
        lock('expired');
        touch(wikiLockFN('expired'), time() - $conf['locktime'] - 1);
        unset($_SERVER['REMOTE_USER']);

        $this->assertFalse(checklock('expired'));
        $this->assertFileDoesNotExist(wikiLockFN('expired'));
    }

    public function testLockIsDisabledWithoutLocktime(): void
    {
        global $conf;
        $conf['locktime'] = 0;

        lock('nolock');

        $this->assertFileDoesNotExist(wikiLockFN('nolock'));
    }

    public function testPageTemplateFromTheNamespace(): void
    {
        global $conf;
        io_saveFile($conf['datadir'] . '/tplns/_template.txt', '====== @!PAGE@ in @NS@ ======');
        io_saveFile($conf['datadir'] . '/tplns/sub/__template.txt', 'deep template');

        $this->assertSame('====== New page in tplns ======', pageTemplate('tplns:new_page'));
        // @phpstan-ignore argument.type (an array with the ID is accepted as well)
        $this->assertSame('deep template', pageTemplate(['tplns:sub:deeper:page']));
        $this->assertSame('', pageTemplate('notemplate:page'));
    }

    public function testPageTemplateFromAnUpperNamespace(): void
    {
        global $conf;
        io_saveFile($conf['datadir'] . '/__template.txt', 'root template for @ID@');

        $this->assertSame('root template for any:ns:page', pageTemplate('any:ns:page'));
        // it would apply to every page of the other tests
        unlink($conf['datadir'] . '/__template.txt');
    }

    public function testPageTemplateEventCanProvideTheTemplate(): void
    {
        global $conf, $EVENT_HANDLER;
        io_saveFile($conf['datadir'] . '/tplevent/other.txt', 'from @ID@');
        $EVENT_HANDLER->register_hook('COMMON_PAGETPL_LOAD', 'BEFORE', null, function (Event $event) use ($conf) {
            /** @var array{id: string, tpl: string, tplfile: string, doreplace: bool} $data */
            $data = &$event->data;
            if ($data['id'] === 'tplevent:text') {
                $data['tpl'] = 'given @ID@';
                $data['doreplace'] = false;
            } elseif ($data['id'] === 'tplevent:file') {
                $data['tplfile'] = $conf['datadir'] . '/tplevent/other.txt';
            } else {
                $event->preventDefault();
            }
        });

        $this->assertSame('given @ID@', pageTemplate('tplevent:text'));
        $this->assertSame('from tplevent:file', pageTemplate('tplevent:file'));
        $this->assertSame('', pageTemplate('tplevent:prevented'));
    }

    public function testSaveWikiTextPurgesTheCacheOfLinkingPagesWithUseheading(): void
    {
        global $conf;
        $conf['useheading'] = 'content';
        saveWikiText('purge:linking', '[[purge:target]]', 'created');
        (new Indexer())->addPage('purge:linking');
        $cache = new CacheRenderer('purge:linking', wikiFN('purge:linking'), 'xhtml');
        $cache->storeCache('cached html');
        $this->assertFileExists($cache->cache);

        saveWikiText('purge:target', '====== New title ======', 'created');

        $this->assertFileDoesNotExist($cache->cache);
    }

    /**
     * @return array<string, array{string, string[]|string}>
     */
    public static function googleQueryProvider(): array
    {
        return [
            'q parameter' => ['https://www.google.com/search?q=dokuwiki+syntax', ['dokuwiki', 'syntax']],
            'p parameter' => ['https://search.yahoo.com/search?p=wiki%20page', ['wiki', 'page']],
            'query parameter' => ['https://www.ask.com/web?query=foo.bar', ['foo', 'bar']],
            'other parameter' => ['https://www.bing.com/search?x=foo', ''],
            'full URL is ignored' => ['https://www.bing.com/search?q=http://example.com', ''],
            'unknown engine' => ['https://example.com/search?q=foo', ''],
        ];
    }

    /**
     * @param string[]|string $expected
     */
    #[DataProvider('googleQueryProvider')]
    public function testGetGoogleQuery(string $referer, array|string $expected): void
    {
        $_SERVER['HTTP_REFERER'] = $referer;

        $this->assertSame($expected, getGoogleQuery());
    }

    /**
     * @return array<string, array{int, string}>
     */
    public static function fuzzyAgeProvider(): array
    {
        $day = 24 * 60 * 60;
        return [
            'seconds' => [30, '30 seconds ago'],
            'minutes' => [10 * 60, '10 minutes ago'],
            'hours' => [5 * 60 * 60, '5 hours ago'],
            'days' => [3 * $day, '3 days ago'],
            'weeks' => [21 * $day, '3 weeks ago'],
            'months' => [90 * $day, '3 months ago'],
            'years' => [3 * 360 * $day, '3 years ago'],
        ];
    }

    #[DataProvider('fuzzyAgeProvider')]
    public function testDatetimeH(int $ago, string $expected): void
    {
        $this->assertSame($expected, datetime_h(time() - $ago));
    }

    public function testDformatSupportsFuzzyAge(): void
    {
        $this->assertSame('2023-11-14 (' . datetime_h(1_700_000_000) . ')', dformat(1_700_000_000, '%Y-%m-%d (%f)'));
    }

    public function testDateIso8601(): void
    {
        $date = date_iso8601(1_700_000_000);

        $this->assertMatchesRegularExpression('/^\d{4}-\d\d-\d\dT\d\d:\d\d:\d\d[+-]\d\d:\d\d$/', $date);
        $this->assertSame(1_700_000_000, strtotime($date));
    }

    /**
     * @return array<string, array{string, string, int, string}>
     */
    public static function shortenProvider(): array
    {
        return [
            'fits' => ['ns:', 'page', 20, 'ns:page'],
            'shortened in the middle' => ['ns:', 'abcdefghijklmnopqrstuvwxyz', 13, 'ns:abcd…vwxyz'],
            'too little room left' => ['namespace:', 'abcdefghijklmnop', 14, 'namespace:'],
            'multibyte' => ['', 'ččččččččččřřřřřřřřřř', 10, 'čččč…řřřřř'],
        ];
    }

    #[DataProvider('shortenProvider')]
    public function testShorten(string $keep, string $short, int $max, string $expected): void
    {
        $this->assertSame($expected, shorten($keep, $short, $max, 5));
    }

    /**
     * @return array<string, array{string, bool, string}>
     */
    public static function userlinkProvider(): array
    {
        return [
            'login name' => ['loginname', false, 'jane'],
            'real name' => ['username', false, 'Jane Doe'],
            'real name as text' => ['username', true, 'Jane Doe'],
            'mail' => ['email', true, 'jane [at] example [dot] com'],
            'mail link' => [
                'email_link',
                false,
                '<a href="mailto:jane%20%5Bat%5D%20example%20%5Bdot%5D%20com">jane [at] example [dot] com</a>',
            ],
        ];
    }

    #[DataProvider('userlinkProvider')]
    public function testUserlink(string $showuseras, bool $textonly, string $expected): void
    {
        global $conf;
        $conf['showuseras'] = $showuseras;
        $conf['mailguard'] = 'visible';

        $this->assertSame($expected, userlink('jane', $textonly));
        $this->assertSame($expected, editorinfo('jane', $textonly));
    }

    public function testUserlinkToTheUserPage(): void
    {
        global $conf;
        $conf['showuseras'] = 'username_link';

        $link = userlink('jane');

        $this->assertStringContainsString('interwiki iw_user wikilink2', $link);
        $this->assertStringContainsString('rel="nofollow"', $link);
        $this->assertStringContainsString('user:jane', $link);
        $this->assertStringContainsString('>Jane Doe</a>', $link);
    }

    public function testUserlinkForUnknownUsersIsEscapedText(): void
    {
        global $conf;
        $conf['showuseras'] = 'username_link';

        $this->assertSame('&lt;ghost&gt;', userlink('<ghost>'));
        $this->assertSame('<ghost>', userlink('<ghost>', true));
    }

    public function testUserlinkForTheCurrentUser(): void
    {
        global $conf;
        $conf['showuseras'] = 'username';
        $this->login('jane');

        $this->assertSame('Jane Doe (jane)', userlink(null, true));
        $this->assertSame('<bdi>Jane Doe</bdi> (<bdi>jane</bdi>)', userlink());
    }

    public function testUserlinkEventCanSetTheLink(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('COMMON_USER_LINK', 'BEFORE', null, function (Event $event) {
            /** @var array{name: string, link: array<string, string>} $data */
            $data = &$event->data;
            $data['name'] = 'Custom';
            $data['link']['url'] = 'https://example.com/jane';
        });

        $link = userlink('jane');

        $this->assertStringContainsString('href="https://example.com/jane"', $link);
        $this->assertStringContainsString('>Custom</a>', $link);
    }

    public function testLicenseImg(): void
    {
        global $conf, $license;

        $conf['license'] = 'cc-by-sa';
        $this->assertSame('lib/images/license/button/cc-by-sa.png', license_img('button'));

        $license['cc-custom'] = ['name' => 'Custom CC', 'url' => 'https://example.com'];
        $conf['license'] = 'cc-custom';
        $this->assertSame('lib/images/license/button/cc.png', license_img('button'), 'generic cc image');

        $license['own'] = ['name' => 'Own', 'url' => 'https://example.com'];
        $conf['license'] = 'own';
        $this->assertSame('', license_img('button'));

        $conf['license'] = '';
        $this->assertSame('', license_img('badge'));
    }

    public function testIsMemAvailable(): void
    {
        $limit = (string)ini_get('memory_limit');
        try {
            ini_set('memory_limit', '-1');
            $this->assertTrue(is_mem_available(PHP_INT_MAX));

            ini_set('memory_limit', (string)(memory_get_usage(true) + 64 * 1024 * 1024));
            $this->assertTrue(is_mem_available(1024));
            $this->assertFalse(is_mem_available(1024 * 1024 * 1024));
        } finally {
            ini_set('memory_limit', $limit);
        }
    }

    /**
     * Separate process, because other tests load lib/exe scripts that define NOSESSION
     */
    #[RunInSeparateProcess]
    public function testSendRedirectKeepsMessagesInTheSession(): void
    {
        global $MSG;
        $MSG = [['lvl' => 'info', 'msg' => 'kept']];

        send_redirect("https://example.com/\r\nX-Injected: 1");

        /** @var array{msg: mixed} $session */
        $session = $_SESSION[DOKU_COOKIE];
        $this->assertSame($MSG, $session['msg']);
    }
}
