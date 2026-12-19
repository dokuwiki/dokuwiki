<?php

use dokuwiki\Extension\Event;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * ID handling and file name helpers in inc/pageutils.php not covered by the older tests
 */
class PageUtilsTest extends DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        $this->resetIdCaches();
    }

    /**
     * cleanID() and wikiFN() memoize their results in globals, config changes need a fresh cache
     */
    private function resetIdCaches(): void
    {
        global $cache_cleanid, $cache_wikifn;
        $cache_cleanid = [];
        $cache_wikifn = [];
    }

    private function savePage(string $id, string $text = 'content'): void
    {
        io_saveFile(wikiFN($id), $text);
    }

    /**
     * Request an ID through the path part of the URL (userewrite = 2)
     *
     * @param array<string, string> $server
     */
    private function rewriteRequest(array $server, string $basedir = ''): void
    {
        global $conf;
        $conf['userewrite'] = 2;
        $conf['basedir'] = $basedir;
        unset(
            $_SERVER['PATH_INFO'],
            $_SERVER['SCRIPT_NAME'],
            $_SERVER['DOCUMENT_ROOT'],
            $_SERVER['SCRIPT_FILENAME']
        );
        foreach ($server as $key => $value) {
            $_SERVER[$key] = $value;
        }
    }

    public function testGetIdReadsTheRequestParameter(): void
    {
        global $INPUT;
        $INPUT->set('id', 'Wiki:Some Page');

        $this->assertSame('wiki:some_page', getID());
        $this->assertSame('Wiki:Some Page', getID('id', false));
    }

    public function testGetIdFallsBackToStartPageOnlyForId(): void
    {
        global $conf;

        $this->assertSame($conf['start'], getID());
        $this->assertSame('', getID('media'));
    }

    public function testGetIdFromScriptNameInRequestUri(): void
    {
        $this->rewriteRequest([
            'SCRIPT_NAME' => '/wiki/doku.php',
            'REQUEST_URI' => '/wiki/doku.php/ns:page?do=edit',
        ]);

        $this->assertSame('ns:page', getID());
    }

    public function testGetIdFromDocumentRootAndScriptFilename(): void
    {
        $this->rewriteRequest([
            'DOCUMENT_ROOT' => '/var/www',
            'SCRIPT_FILENAME' => '/var/www/wiki/doku.php',
            'REQUEST_URI' => '/wiki/doku.php/ns%3Aother%20page',
        ]);

        $this->assertSame('ns:other_page', getID());
    }

    public function testGetIdFromBasedirUsesLibExeForOtherParameters(): void
    {
        global $conf;
        $this->rewriteRequest([
            'SCRIPT_FILENAME' => '/srv/dokuwiki/lib/exe/fetch.php',
            'REQUEST_URI' => '/dw/lib/exe/fetch.php/ns/image.png',
        ], '/dw/');
        $conf['useslash'] = 1;

        $this->assertSame('ns:image.png', getID('media'));
        $this->assertSame('ns/image.png', getID('media', false));
    }

    public function testGetIdCollapsesDuplicateSlashes(): void
    {
        $this->rewriteRequest([
            'SCRIPT_NAME' => '/wiki//doku.php',
            'REQUEST_URI' => '//wiki/doku.php//ns:page',
        ]);

        $this->assertSame('ns:page', getID());
    }

    public function testGetIdWithoutRewriteIgnoresThePath(): void
    {
        global $conf;
        $conf['userewrite'] = 1;
        $_SERVER['PATH_INFO'] = '/ns:page';

        $this->assertSame($conf['start'], getID());
    }

    /**
     * @return array<string, array{string[], string}>
     */
    public static function namespaceLinkProvider(): array
    {
        return [
            'start page inside the namespace' => [['nslink:start', 'nslink:nslink', 'nslink'], 'nslink:start'],
            'page named like the namespace' => [['nslink:nslink', 'nslink'], 'nslink:nslink'],
            'page named like the namespace beside it' => [['nslink'], 'nslink'],
            'nothing exists' => [[], 'nslink:start'],
        ];
    }

    /**
     * @param string[] $pages
     */
    #[DataProvider('namespaceLinkProvider')]
    public function testGetIdResolvesNamespaceLinks(array $pages, string $expected): void
    {
        global $INPUT;
        foreach ($pages as $page) {
            $this->savePage($page);
        }
        $INPUT->set('id', 'nslink:');

        try {
            $this->assertSame($expected, getID());
        } finally {
            foreach ($pages as $page) {
                @unlink(wikiFN($page));
            }
        }
    }

    public function testGetIdResolvesTrailingSlashWithUseslash(): void
    {
        global $INPUT, $conf;
        $conf['useslash'] = 1;
        $this->savePage('slashns:start');
        $INPUT->set('id', 'slashns/');

        $this->assertSame('slashns:start', getID());
    }

    public function testGetIdRedirectsNamespaceLinksOnShow(): void
    {
        global $INPUT, $ACT;
        $ACT = 'show';
        $INPUT->set('id', 'redirns:');

        // send_redirect() does not exit during unit tests, the resolved ID is still returned
        $this->assertSame('redirns:start', getID());
    }

    /**
     * @return array<string, array{string, bool, string}>
     */
    public static function cleanIdProvider(): array
    {
        return [
            'lowercase, spaces become sepchar' => ['  Foo  Bar ', false, 'foo_bar'],
            'semicolon is a namespace separator' => ['a;b', false, 'a:b'],
            'slash is a word separator' => ['a/b', false, 'a_b'],
            'specials and duplicate separators' => ['a__b::c?d', false, 'a_b:c_d'],
            'separators around namespaces' => ['_a_:._b', false, 'a:b'],
            'deaccent' => ['Čeština', false, 'cestina'],
            'ascii strips the rest' => ['日本', true, ''],
        ];
    }

    #[DataProvider('cleanIdProvider')]
    public function testCleanId(string $raw, bool $ascii, string $expected): void
    {
        $this->assertSame($expected, cleanID($raw, $ascii));
    }

    public function testCleanIdWithUseslashKeepsSlashAsNamespace(): void
    {
        global $conf;
        $conf['useslash'] = 1;

        $this->assertSame('a:b:c', cleanID('a/b;c'));
    }

    public function testCleanIdRomanizes(): void
    {
        global $conf;
        $conf['deaccent'] = 2;

        $this->assertSame('privet', cleanID('привет'));
    }

    public function testCleanIdWithoutDeaccentKeepsAccents(): void
    {
        global $conf;
        $conf['deaccent'] = 0;

        $this->assertSame('čeština', cleanID('Čeština'));
    }

    public function testCleanIdCachesOnlyNonAsciiCalls(): void
    {
        global $cache_cleanid;

        cleanID('Cached Page', true);
        $this->assertArrayNotHasKey('Cached Page', $cache_cleanid);

        cleanID('Cached Page');
        $this->assertSame('cached_page', $cache_cleanid['Cached Page']);
    }

    /**
     * @return array<string, array{string, string|false, string, string|false, string}>
     */
    public static function namespacePartsProvider(): array
    {
        // id, getNS, noNS, curNS, noNSorNS
        return [
            'root page' => ['page', false, 'page', false, 'page'],
            'namespaced page' => ['a:b:page', 'a:b', 'page', 'b', 'page'],
            'namespace start page' => ['a:b:start', 'a:b', 'start', 'b', 'b'],
            'root start page' => ['start', false, 'start', false, 'start'],
            'namespace only' => ['a:b:', 'a:b', '', 'b', 'b'],
        ];
    }

    #[DataProvider('namespacePartsProvider')]
    public function testNamespaceParts(
        string $id,
        string|false $ns,
        string $noNs,
        string|false $curNs,
        string $noNsOrNs
    ): void {
        $this->assertSame($ns, getNS($id));
        $this->assertSame($noNs, noNS($id));
        $this->assertSame($curNs, curNS($id));
        $this->assertSame($noNsOrNs, noNSorNS($id));
    }

    public function testPageExistsIgnoresTheAnchor(): void
    {
        $this->savePage('anchored');

        $this->assertTrue(page_exists('anchored#section'));
        $this->assertFalse(page_exists('missing#section'));
    }

    public function testPageExistsAtDateUsesTheRevisionValidThen(): void
    {
        $first = time() - 100;
        $second = time() - 50;
        io_saveFile(wikiFN('dated', $first), 'first');
        io_saveFile(wikiFN('dated'), 'second');
        touch(wikiFN('dated'), $second);
        io_saveFile(
            metaFN('dated', '.changes'),
            "$first\t127.0.0.1\tC\tdated\t\tcreated\t\t5\n$second\t127.0.0.1\tE\tdated\t\tchanged\t\t1\n"
        );

        // a time between the revisions is not a revision itself, only date_at maps it to the first one
        $this->assertFalse(page_exists('dated', $first + 1));
        $this->assertTrue(page_exists('dated', $first + 1, true, true));
        $this->assertFalse(page_exists('dated', $first - 1, true, true));
    }

    public function testMediaExistsAtDateUsesTheRevisionValidThen(): void
    {
        global $conf;
        // a known extension: for others mediaFN() names revisions "file.tx.<rev>.", which Windows cannot store
        $id = 'dated:file.png';
        $now = time();
        $rev = $now - 100;
        io_saveFile(mediaFN($id), 'current');
        io_saveFile(mediaFN($id, $rev), 'old');
        // the current file must match the last log entry, or it counts as an external edit
        touch(mediaFN($id), $now);
        touch(mediaFN($id, $rev), $rev);
        clearstatcache();
        $conf['mediarevisions'] = 1;
        addMediaLogEntry($rev, $id, DOKU_CHANGE_TYPE_CREATE, 'created');
        addMediaLogEntry($now, $id, DOKU_CHANGE_TYPE_EDIT, 'changed');

        $this->assertTrue(media_exists($id));
        $this->assertFalse(media_exists($id, $rev + 1));
        $this->assertTrue(media_exists($id, $rev + 1, true, true));
        $this->assertFalse(media_exists('dated:missing.png'));
    }

    public function testWikiFnForRevisionsPrefersExistingCompression(): void
    {
        global $conf;
        $conf['compression'] = 'gz';
        $base = $conf['olddir'] . '/comp/page.1234.txt';

        $this->assertSame($base . '.gz', wikiFN('comp:page', 1234));

        io_saveFile($base . '.bz2', 'bz2 revision');
        $this->resetIdCaches();
        $this->assertSame($base . '.bz2', wikiFN('comp:page', 1234));

        io_saveFile($base . '.gz', 'gz revision');
        $this->resetIdCaches();
        $this->assertSame($base . '.gz', wikiFN('comp:page', 1234));
    }

    public function testWikiFnWithoutCompression(): void
    {
        global $conf;
        $conf['compression'] = 0;

        $this->assertSame($conf['olddir'] . '/plain.99.txt', wikiFN('plain', 99));
        $this->assertSame($conf['datadir'] . '/plain.txt', wikiFN('plain', ''));
    }

    public function testFileNamesForAnId(): void
    {
        global $conf;

        $this->assertSame($conf['lockdir'] . '/' . md5('a:b') . '.lock', wikiLockFN('A:B'));
        $this->assertSame($conf['metadir'] . '/a/b.meta', metaFN('A:B', '.meta'));
        $this->assertSame($conf['mediametadir'] . '/a/b.png.changes', mediaMetaFN('A:B.png', '.changes'));
        $this->assertSame($conf['mediadir'] . '/a/b.png', mediaFN('A:B.png'));
        $this->assertSame($conf['mediaolddir'] . '/a/b.42.png', mediaFN('a:b.png', 42));
        $this->assertSame($conf['mediadir'] . '/A/B.png', mediaFN('A:B.png', '', false));
    }

    public function testMetaFilesListsOnlyTheIdsOwnFiles(): void
    {
        io_saveFile(metaFN('metaf', '.meta'), 'x');
        io_saveFile(metaFN('metaf', '.changes'), 'x');
        io_saveFile(metaFN('metaf.other', '.meta'), 'x');
        io_saveFile(metaFN('metafoo', '.meta'), 'x');

        $files = array_values(metaFiles('metaf'));
        sort($files);

        $this->assertSame([metaFN('metaf', '.changes'), metaFN('metaf', '.meta')], $files);
        $this->assertSame([], metaFiles('nometa'));
    }

    public function testLocaleFnPrefersLocalOverrideThenLanguageThenEnglish(): void
    {
        global $conf;
        $conf['lang'] = 'de';

        $this->assertSame(DOKU_INC . 'inc/lang/de/edit.txt', localeFN('edit'));
        $this->assertSame(DOKU_INC . 'inc/lang/en/nonexisting.txt', localeFN('nonexisting'));

        $override = DOKU_CONF . 'lang/de/edit.txt';
        io_saveFile($override, 'local text');
        try {
            $this->assertSame($override, localeFN('edit'));
        } finally {
            unlink($override);
        }
    }

    public function testGetCacheNameCreatesTheDirectory(): void
    {
        global $conf;
        $md5 = md5('some data');

        $file = getCacheName('some data', '.ext');

        $this->assertSame($conf['cachedir'] . '/' . $md5[0] . '/' . $md5 . '.ext', $file);
        $this->assertDirectoryExists(dirname($file));
    }

    public function testIsVisiblePageIsTheReverseOfIsHiddenPage(): void
    {
        global $conf;
        $conf['hidepages'] = '^:secret';

        $this->assertFalse(isVisiblePage('secret:page'));
        $this->assertTrue(isVisiblePage('public:page'));
    }

    public function testHiddenPageEventCanHideAnyPage(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('PAGEUTILS_ID_HIDEPAGE', 'BEFORE', null, function (Event $event) {
            /** @var array{id: string, hidden: bool} $data */
            $data = &$event->data;
            $data['hidden'] = $data['id'] === 'byplugin';
        });

        $this->assertTrue(isHiddenPage('byplugin'));
        $this->assertFalse(isHiddenPage('other'));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function prettyprintProvider(): array
    {
        return [
            'empty is root' => ['', '*'],
            'colon is root' => [':', '*'],
            'namespace' => ['ns:', 'ns:*'],
            'page' => ['ns:page', 'ns:page'],
            'escaped' => ['<b>', '&lt;b&gt;'],
        ];
    }

    #[DataProvider('prettyprintProvider')]
    public function testPrettyprintId(string $id, string $expected): void
    {
        $this->assertSame($expected, prettyprint_id($id));
    }

    /**
     * @return array<string, array{string, string, bool, string}>
     */
    public static function encodeFnProvider(): array
    {
        return [
            'url, ascii untouched' => ['url', 'a/b-c_d.txt', true, 'a/b-c_d.txt'],
            'url, unicode' => ['url', 'ns/čaj', true, 'ns/%C4%8Daj'],
            'url, unsafe mode encodes ascii' => ['url', 'a b%', false, 'a+b%25'],
            'safe' => ['safe', 'ns/čaj', true, 'ns/%6l]aj'],
            'utf-8' => ['utf-8', 'ns/čaj', true, 'ns/čaj'],
        ];
    }

    #[DataProvider('encodeFnProvider')]
    public function testFileNameEncoding(string $encoding, string $name, bool $safe, string $encoded): void
    {
        global $conf;
        $conf['fnencode'] = $encoding;

        $this->assertSame($encoded, utf8_encodeFN($name, $safe));
        $this->assertSame($name, utf8_decodeFN($encoded));
    }
}
