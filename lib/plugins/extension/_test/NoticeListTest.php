<?php

namespace dokuwiki\plugin\extension\test;

use dokuwiki\plugin\extension\Extension;
use dokuwiki\plugin\extension\Notice;
use PHPUnit\Framework\Attributes\Group;

/**
 * The notices shown for an extension
 */
#[Group('plugin_extension')]
#[Group('plugins')]
class NoticeListTest extends ExtensionTestCase
{
    /**
     * Put a test plugin into lib/plugins
     *
     * @param array<string, string> $files additional files
     */
    protected function createPlugin(string $dir, string $base, array $files = []): void
    {
        io_saveFile(DOKU_PLUGIN . "$dir/plugin.info.txt", self::info($base, '2026-01-01'));
        foreach ($files as $file => $content) {
            io_saveFile(DOKU_PLUGIN . "$dir/$file", $content);
        }
    }

    public function testNoNoticesForAGoodExtension(): void
    {
        $this->assertSame(
            [Notice::INFO => [], Notice::WARNING => [], Notice::ERROR => [], Notice::SECURITY => []],
            Notice::list(Extension::createFromId('dwtestbeta'))
        );
    }

    public function testProblemsOfAnInstalledExtension(): void
    {
        $this->createPlugin('dwtestinsecure', 'dwtestinsecure');
        $this->createPlugin('dwtestalpha', 'dwtestalpha');

        $notices = Notice::list(Extension::createFromId('dwtestinsecure'));

        $this->assertSame(
            [
                sprintf($this->lang('security_issue'), 'XSS in the toolbar'),
                sprintf($this->lang('security_warning'), 'Stores passwords in plain text'),
            ],
            $notices[Notice::SECURITY]
        );
        $this->assertSame(
            [
                sprintf($this->lang('error_minphp'), 'dwtestinsecure', '99.0', PHP_VERSION),
                sprintf($this->lang('missing_dependency'), '`dwtestmissing`'),
            ],
            $notices[Notice::ERROR]
        );
        $this->assertSame(
            [
                sprintf($this->lang('found_conflict'), '`dwtestalpha`'),
                sprintf($this->lang('update_message'), 'Read the changelog'),
            ],
            $notices[Notice::WARNING]
        );
    }

    public function testInstalledOnlyNoticesAreLeftOutForRepositoryResults(): void
    {
        $notices = Notice::list(Extension::createFromId('dwtestinsecure'));

        $this->assertCount(1, $notices[Notice::ERROR]); // just the PHP version
        $this->assertSame([], $notices[Notice::WARNING]);
    }

    public function testWrongFolder(): void
    {
        $this->createPlugin('dwtestright', 'dwtestright');
        $this->createPlugin('dwtestwrong', 'dwtestright');

        $notices = Notice::list(Extension::createFromDirectory(DOKU_PLUGIN . 'dwtestwrong'));

        $this->assertSame(
            [sprintf($this->lang('wrong_folder'), 'dwtestwrong', 'dwtestright')],
            $notices[Notice::ERROR]
        );
    }

    public function testChangedDownloadUrl(): void
    {
        $this->createPlugin(
            'dwtestbeta',
            'dwtestbeta',
            ['manager.dat' => "downloadurl=https://old.example.com/beta.zip\n"]
        );

        $notices = Notice::list(Extension::createFromId('dwtestbeta'));

        $this->assertSame(
            [sprintf(
                $this->lang('url_change'),
                'https://example.com/download/dwtestbeta.zip',
                'https://old.example.com/beta.zip'
            )],
            $notices[Notice::WARNING]
        );
    }

    public function testHints(): void
    {
        global $conf;
        $this->createPlugin('dwtestbeta', 'dwtestbeta', ['.git/HEAD' => "ref: refs/heads/main\n"]);
        $this->assertSame([$this->lang('git')], Notice::list(Extension::createFromId('dwtestbeta'))[Notice::INFO]);

        $this->assertSame([], Notice::list(Extension::createFromId('authplain'))[Notice::INFO]);
        $conf['authtype'] = 'authad';
        $this->assertSame([$this->lang('auth')], Notice::list(Extension::createFromId('authplain'))[Notice::INFO]);
    }

    public function testIconsAndSymbols(): void
    {
        $this->assertSame('S', Notice::symbol(Notice::SECURITY));
        $this->assertSame('I', Notice::symbol(Notice::INFO));
        $this->assertFileExists(Notice::icon(Notice::WARNING));
        $this->assertFileExists(Notice::icon(Notice::ERROR));

        $this->expectException(\RuntimeException::class);
        Notice::icon('nonsense');
    }

    public function testUnknownSymbol(): void
    {
        $this->expectException(\RuntimeException::class);
        Notice::symbol('nonsense');
    }
}
