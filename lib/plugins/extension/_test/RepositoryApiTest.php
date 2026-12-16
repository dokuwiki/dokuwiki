<?php

namespace dokuwiki\plugin\extension\test;

use dokuwiki\plugin\extension\Exception as ExtensionException;
use dokuwiki\plugin\extension\Extension;
use dokuwiki\plugin\extension\Repository;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * Talking to the plugin repository API and the data it returns
 */
#[Group('plugin_extension')]
#[Group('plugins')]
class RepositoryApiTest extends ExtensionTestCase
{
    protected function expectRepositoryError(string $langKey): void
    {
        $this->expectException(ExtensionException::class);
        $this->expectExceptionMessage($this->lang($langKey));
    }

    public function testAccessIsChecked(): void
    {
        $this->assertTrue(Repository::getInstance()->checkAccess());
        $this->assertTrue(Repository::getInstance()->checkAccess());

        $this->assertSame(['GET /api.php?cmd=ping'], $this->requests());
    }

    public function testUnexpectedPingAnswer(): void
    {
        $this->apiPath = '/badapi.php';
        $this->expectRepositoryError('repo_badresponse');
        Repository::getInstance()->checkAccess();
    }

    public function testUnreachableRepository(): void
    {
        $this->apiPath = '/missing';
        $this->expectRepositoryError('repo_error');
        Repository::getInstance()->checkAccess();
    }

    public function testInitExtensionsInOneRequest(): void
    {
        $extensions = Repository::getInstance()->initExtensions(['dwtestalpha', 'template:dwtesttpl', 'dwtestunknown']);

        $this->assertSame(['dwtestalpha', 'template:dwtesttpl', 'dwtestunknown'], array_keys($extensions));
        $this->assertInstanceOf(Extension::class, $extensions['dwtestalpha']);
        $this->assertSame('Alpha Test Plugin', $extensions['dwtestalpha']->getDisplayName());
        $this->assertInstanceOf(Extension::class, $extensions['template:dwtesttpl']);
        $this->assertTrue($extensions['template:dwtesttpl']->isTemplate());
        $this->assertNull($extensions['dwtestunknown']);
        $this->assertSame(['GET /api.php?cmd=ping', 'POST /api.php'], $this->requests());

        // everything is cached now, including the unknown extension
        $extensions = Repository::getInstance()->initExtensions(['dwtestalpha', 'dwtestunknown']);
        $this->assertInstanceOf(Extension::class, $extensions['dwtestalpha']);
        $this->assertNull($extensions['dwtestunknown']);
        $this->assertNotNull(Repository::getInstance()->initExtension('template:dwtesttpl'));
        $this->assertCount(2, $this->requests());
    }

    public function testGetExtensionData(): void
    {
        $repository = Repository::getInstance();

        $data = (array)$repository->getExtensionData('dwtestbeta');
        $this->assertSame('Beta Test Plugin', $data['name']);
        $this->assertSame([], $repository->getExtensionData('dwtestunknown'));
    }

    public function testFailingRequestIsReported(): void
    {
        Repository::getInstance()->checkAccess();
        $this->apiPath = '/missing';

        $this->expectRepositoryError('repo_error');
        Repository::getInstance()->initExtensions(['dwtestalpha']);
    }

    public function testInvalidJsonIsReported(): void
    {
        Repository::getInstance()->checkAccess();
        $this->apiPath = '/badapi.php';

        try {
            $this->expectRepositoryError('repo_badresponse');
            Repository::getInstance()->getExtensionData('dwtestalpha');
        } finally {
            // the next request checks the access again
            $this->apiPath = '/api.php';
            self::setInaccessibleProperty(Repository::getInstance(), 'instance', null);
            Repository::getInstance()->checkAccess();
            $this->assertSame('GET /api.php?cmd=ping', $this->requests()[2]);
        }
    }

    public function testSearch(): void
    {
        $results = Repository::getInstance()->searchExtensions('test plugin');

        $ids = array_map(static fn(Extension $extension) => $extension->getId(), $results);
        sort($ids);
        $this->assertSame(['dwtestalpha', 'dwtestbeta', 'dwtestinsecure'], $ids);

        // the results are cached
        $this->assertSame('The second test plugin', Extension::createFromId('dwtestbeta')->getDescription());
        $this->assertCount(2, $this->requests());

        $results = Repository::getInstance()->searchExtensions('tag:alpha test');
        $this->assertSame(['dwtestalpha'], array_map(static fn(Extension $extension) => $extension->getId(), $results));
    }

    public function testSearchErrors(): void
    {
        Repository::getInstance()->checkAccess();

        $this->apiPath = '/badapi.php';
        try {
            Repository::getInstance()->searchExtensions('alpha');
            $this->fail('the invalid response was not reported');
        } catch (ExtensionException $e) {
            $this->assertSame(
                $this->lang('repo_badresponse'),
                $e->getMessage()
            );
        }

        $this->apiPath = '/missing';
        $this->expectRepositoryError('repo_error');
        self::setInaccessibleProperty(Repository::getInstance(), 'hasAccess', true);
        Repository::getInstance()->searchExtensions('alpha');
    }

    /**
     * @return array<string, array{string, array<string, mixed>}>
     */
    public static function provideQueries(): array
    {
        $empty = ['tag' => [], 'mail' => [], 'type' => 0, 'ext' => []];
        return [
            'plain' => ['  some words ', ['q' => 'some words'] + $empty],
            'tags' => ['tag:media editor tag:images', ['tag' => ['media', 'images'], 'q' => 'editor'] + $empty],
            'author' => ['authorid:abc123', ['mail' => ['abc123'], 'q' => ''] + $empty],
            'extensions' => ['ext:foo ext:template:bar', ['ext' => ['foo', 'template:bar'], 'q' => ''] + $empty],
            'types' => ['type:syntax type:Action type:nonsense x', ['type' => 5, 'q' => 'x'] + $empty],
            'not at word start' => ['mytag:foo', ['q' => 'mytag:foo'] + $empty],
        ];
    }

    /**
     * @param array<string, mixed> $expected
     */
    #[DataProvider('provideQueries')]
    public function testParseQuery(string $query, array $expected): void
    {
        $parsed = self::callInaccessibleMethod(Repository::getInstance(), 'parseQuery', [$query]);
        $this->assertEquals($expected, $parsed);
    }

    public function testRemoteData(): void
    {
        $alpha = Repository::getInstance()->initExtension('dwtestalpha');
        $this->assertInstanceOf(Extension::class, $alpha);

        $this->assertFalse($alpha->isInstalled());
        $this->assertFalse($alpha->isBundled());
        $this->assertSame('Alice Example', $alpha->getAuthor());
        $this->assertSame('', $alpha->getEmail());
        $this->assertSame('b4c8d0e2f1a3', $alpha->getEmailID());
        $this->assertSame('2026-12-01', $alpha->getLastUpdate());
        $this->assertSame('', $alpha->getInstalledVersion());
        $this->assertSame(['test', 'alpha'], $alpha->getTags());
        $this->assertSame(0.3, $alpha->getPopularity());
        $this->assertSame(['Syntax', 'Action'], $alpha->getComponentTypes());
        $this->assertSame(['dwtestbeta'], $alpha->getDependencyList());
        $this->assertSame(['dwtestbeta'], $alpha->getSimilarList());
        $this->assertSame([], $alpha->getConflictList());
        $this->assertSame(
            ['2025-05-14' => ['label' => 'Librarian', 'implicit' => false]],
            $alpha->getCompatibleVersions()
        );
        $this->assertSame('https://example.com/download/dwtestalpha.tgz', $alpha->getDownloadURL());
        $this->assertSame('https://example.com/alpha/issues', $alpha->getBugtrackerURL());
        $this->assertSame('https://git.example.com/alpha', $alpha->getSourcerepoURL());
        $this->assertSame('https://example.com/donate', $alpha->getDonationURL());
        $this->assertSame('https://example.com/alpha.png', $alpha->getScreenshotURL());
        $this->assertSame('https://example.com/alpha_thumb.png', $alpha->getThumbnailURL());
        $this->assertSame('https://www.dokuwiki.org/plugin:dwtestalpha', $alpha->getURL());
        $this->assertSame('', $alpha->getUpdateMessage());
        $this->assertSame('', $alpha->getSecurityIssue());
        $this->assertSame('', $alpha->getSecurityWarning());
        $this->assertSame('dwtestalpha', (string)$alpha);

        $insecure = Extension::createFromId('dwtestinsecure');
        $this->assertSame('XSS in the toolbar', $insecure->getSecurityIssue());
        $this->assertSame('Stores passwords in plain text', $insecure->getSecurityWarning());
        $this->assertSame('Read the changelog', $insecure->getUpdateMessage());
        $this->assertSame('99.0', $insecure->getMinimumPHPVersion());
        $this->assertSame('', $insecure->getMaximumPHPVersion());
    }

    public function testRemoteDataNeedsAnId(): void
    {
        $this->expectException(\RuntimeException::class);
        Extension::createFromRemoteData(['name' => 'nameless']);
    }

    public function testInvalidId(): void
    {
        $this->expectException(\RuntimeException::class);
        Extension::createFromId('plugin:foo');
    }

    public function testUnavailableRepositoryDataIsEmpty(): void
    {
        $this->apiPath = '/missing';
        $extension = Extension::createFromId('dwtestalpha');

        $this->assertSame('Dwtestalpha Plugin', $extension->getDisplayName());
        $this->assertSame('', $extension->getDownloadURL());
        $this->assertSame([], $extension->getComponentTypes());
    }
}
