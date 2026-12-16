<?php

use dokuwiki\Extension\Event;
use dokuwiki\Search\Indexer;
use dokuwiki\test\mock\AuthRecordingPlugin;

/**
 * HTML output of the media manager parts in inc/media.php
 */
class MediaManagerTest extends DokuWikiTest
{
    private const JPEG = 'wiki:exif-orient-6.jpg';

    public function setUp(): void
    {
        parent::setUp();
        global $auth, $conf, $AUTH_ACL, $USERINFO, $ID;

        $auth = new AuthRecordingPlugin();
        $conf['mediarevisions'] = 1;
        $conf['userewrite'] = 0;
        $AUTH_ACL = [
            "*\t@ALL\t1",
            "private:*\t@ALL\t0",
            "mm:*\t@user\t16",
        ];
        $_SERVER['REMOTE_USER'] = 'jane';
        $USERINFO = $auth->getUserData('jane');
        $ID = 'start';
    }

    /**
     * Output of the given function call
     */
    private function capture(callable $call): string
    {
        ob_start();
        $call();
        return (string)ob_get_clean();
    }

    /**
     * Texts (or attribute values for queries ending in /@attr) of the nodes matching the XPath query
     *
     * @return string[]
     */
    private function query(string $html, string $xpath): array
    {
        $doc = new DOMDocument();
        @$doc->loadHTML('<?xml encoding="utf-8"?><body>' . $html . '</body>');
        $nodes = (new DOMXPath($doc))->query($xpath);
        $result = [];
        foreach ($nodes ?: [] as $node) {
            $result[] = trim((string)$node->nodeValue);
        }
        return $result;
    }

    private function copyJpeg(string $id): void
    {
        io_makeFileDir(mediaFN($id));
        copy(mediaFN(self::JPEG), mediaFN($id));
    }

    public function testFilesinuseHidesUnreadablePages(): void
    {
        global $conf;
        $conf['hidepages'] = '^:hidden:';

        $html = $this->capture(fn() => media_filesinuse(['mm:page', 'private:page', 'hidden:page'], 'mm:image.png'));

        $this->assertSame(['References for image.png'], $this->query($html, '//h1'));
        $this->assertSame(['mm:page'], $this->query($html, '//span[@class="mediaref_ref"]'));
        $this->assertCount(1, $this->query($html, '//div[@class="mediaref_hidden"]'), 'two hidden references');
    }

    public function testMetaformShowsTheEditableFields(): void
    {
        $id = 'mm:meta.jpg';
        $this->copyJpeg($id);

        $html = $this->capture(fn() => $this->assertTrue(@media_metaform($id, AUTH_UPLOAD)));

        $this->assertSame([$id], $this->query($html, '//input[@name="img"]/@value'));
        $this->assertSame(['save'], $this->query($html, '//input[@name="mediado"]/@value'));
        $this->assertContains('meta[Iptc.Headline]', $this->query($html, '//input[@type="text"]/@name'));
        $this->assertContains('meta[Iptc.Caption]', $this->query($html, '//textarea/@name'));
    }

    public function testMetaformNeedsUploadPermission(): void
    {
        $html = $this->capture(fn() => $this->assertFalse(media_metaform('mm:meta.jpg', AUTH_READ)));

        $this->assertSame(
            ['Sorry, you don\'t have enough rights to upload files.'],
            $this->query($html, '//div[@class="nothing"]')
        );
    }

    public function testFilelistShowsFilesWithUploadAndSearchForms(): void
    {
        $this->copyJpeg('mm:list:one.jpg');
        $this->copyJpeg('mm:list:two.jpg');

        $html = $this->capture(fn() => media_filelist('mm:list'));

        $this->assertSame([':mm:list'], $this->query($html, '//h1'));
        $this->assertCount(1, $this->query($html, '//form[@id="dw__upload"]'));
        $this->assertCount(1, $this->query($html, '//form[@id="dw__mediasearch"]'));
        $files = $this->query($html, '//a[contains(@class, "mediafile")]');
        sort($files); // without a sort order the files come in filesystem order
        $this->assertSame(['one.jpg', 'two.jpg'], $files);
    }

    public function testFilelistInFullscreenShowsTilesInTheChosenListType(): void
    {
        global $INPUT;
        $this->copyJpeg('mm:tiles:one.jpg');
        $INPUT->set('list', 'rows');

        $html = $this->capture(fn() => media_filelist('mm:tiles', AUTH_READ, 'mm:tiles:one.jpg', true));

        $this->assertSame([], $this->query($html, '//h1'));
        $this->assertSame(['rows'], $this->query($html, '//ul/@class'));
        $this->assertCount(1, $this->query($html, '//ul/li'));
    }

    public function testFilelistWithoutFilesOrPermission(): void
    {
        $empty = $this->capture(fn() => media_filelist('mm:empty'));
        $denied = $this->capture(fn() => media_filelist('private'));

        $this->assertSame(['Nothing was found.'], $this->query($empty, '//div[@class="nothing"]'));
        $this->assertSame(['Nothing was found.'], $this->query($denied, '//div[@class="nothing"]'));
        $this->assertSame([], $this->query($denied, '//form'));
    }

    public function testTabsForFilesAndDetails(): void
    {
        global $conf;
        $this->copyJpeg('mm:tab.jpg');

        $files = $this->capture(fn() => media_tabs_files('upload'));
        $this->assertSame(['Media Files', 'Upload', 'Search'], $this->query($files, '//li'));
        $this->assertSame(['Upload'], $this->query($files, '//li/strong'));

        $details = $this->capture(fn() => media_tabs_details('mm:tab.jpg', 'view'));
        $this->assertSame(['View', 'Edit', 'History'], $this->query($details, '//li'));

        $conf['mediarevisions'] = 0;
        $png = $this->capture(fn() => media_tabs_details('mm:tab.png'));
        $this->assertSame(['View'], $this->query($png, '//li'));
    }

    public function testFileOptionsKeepTheMediaManagerParameters(): void
    {
        global $INPUT;
        $INPUT->set('ns', 'mm');
        $INPUT->set('q', 'search');
        $INPUT->set('sort', 'date');

        $html = $this->capture(fn() => media_tab_files_options());

        $this->assertSame(['media'], $this->query($html, '//input[@name="do"]/@value'));
        $this->assertSame(['mm'], $this->query($html, '//input[@name="ns"]/@value'));
        $this->assertSame(['search'], $this->query($html, '//input[@name="q"]/@value'));
        $this->assertSame(['thumbs', 'date'], $this->query($html, '//input[@checked]/@value'));
    }

    public function testDisplayParametersFallBackToCookieAndDefault(): void
    {
        global $INPUT;
        $_COOKIE['DOKU_PREFS'] = 'list#rows#sort#invalid';

        $this->assertSame('rows', _media_get_list_type());
        $this->assertSame('name', _media_get_sort_type());

        $INPUT->set('sort', 'date');
        $this->assertSame('date', _media_get_sort_type());
    }

    public function testTabFilesAndUpload(): void
    {
        $this->copyJpeg('mm:tab:file.jpg');

        $files = $this->capture(fn() => media_tab_files('mm:tab'));
        $this->assertCount(1, $this->query($files, '//ul[@class="thumbs"]/li'));
        $denied = $this->capture(fn() => media_tab_files('private'));
        $this->assertSame(['Sorry, you don\'t have enough rights to read files.'], $this->query($denied, '//div'));

        $upload = $this->capture(fn() => media_tab_upload('mm:tab'));
        $this->assertCount(1, $this->query($upload, '//div[@class="upload"]/p[1]'));
        $this->assertCount(1, $this->query($upload, '//form[@id="dw__upload"]'));
        $readonly = $this->capture(fn() => media_tab_upload('other'));
        $this->assertSame([], $this->query($readonly, '//form'));
    }

    public function testUploadformForUpdatesChecksOverwrite(): void
    {
        global $INPUT;
        $INPUT->set('mediado', 'update');
        $INPUT->set('image', 'mm:update.jpg');

        $html = $this->capture(fn() => media_uploadform('mm', AUTH_UPLOAD, true));

        $this->assertSame(['update.jpg'], $this->query($html, '//input[@name="mediaid"]/@value'));
        $this->assertSame(['checked'], $this->query($html, '//input[@name="ow"]/@checked'));
    }

    public function testTabSearchListsMatchesWhenAsked(): void
    {
        global $INPUT;
        $this->copyJpeg('mm:found:match.jpg');

        $form = $this->capture(fn() => media_tab_search('mm:found'));
        $this->assertCount(1, $this->query($form, '//form'));
        $this->assertSame([], $this->query($form, '//ul'));

        $INPUT->set('q', 'match');
        $html = $this->capture(fn() => media_tab_search('mm:found'));
        $this->assertCount(1, $this->query($html, '//ul[@class="thumbs"]/li'));
    }

    public function testSearchEventCanProvideTheResults(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('MEDIA_SEARCH', 'BEFORE', null, function (Event $event) {
            $event->preventDefault();
        });
        $this->copyJpeg('mm:found:match.jpg');

        $html = $this->capture(fn() => media_searchlist('match', 'mm:found'));

        $this->assertSame(['Search in mm:found:*'], $this->query($html, '//h1'));
        $this->assertSame(['Nothing was found.'], $this->query($html, '//div[@class="nothing"]'));
    }

    public function testTabViewShowsDetailsButtonsAndReferences(): void
    {
        $this->copyJpeg('mm:view.jpg');
        saveWikiText('mm:user', '{{mm:view.jpg}}', 'created');
        (new Indexer())->addPage('mm:user');

        $html = $this->capture(fn() => media_tab_view('mm:view.jpg', 'mm'));

        $this->assertSame(
            ['mediamanager__btn_delete', 'mediamanager__btn_update'],
            $this->query($html, '//ul[@class="actions"]//form/@id')
        );
        $this->assertContains('References for:', $this->query($html, '//dt'));
        $this->assertContains('mm:user', $this->query($html, '//dd/a/@title'));

        $denied = $this->capture(fn() => media_tab_view('private:view.jpg', 'private'));
        $this->assertSame(['Sorry, you don\'t have enough rights to read files.'], $this->query($denied, '//div'));
    }

    public function testPreviewButtonsForRevisions(): void
    {
        global $conf;
        $this->copyJpeg('mm:rev.jpg');
        io_makeFileDir(mediaFN('mm:rev.jpg', 1_700_000_000));
        copy(mediaFN('mm:rev.jpg'), mediaFN('mm:rev.jpg', 1_700_000_000));

        $restore = $this->capture(fn() => media_preview_buttons('mm:rev.jpg', AUTH_UPLOAD, 1_700_000_000));
        $this->assertSame(['mediamanager__btn_restore'], $this->query($restore, '//form/@id'));
        $this->assertSame(['1700000000'], $this->query($restore, '//input[@name="rev"]/@value'));

        $conf['mediarevisions'] = 0;
        $none = $this->capture(fn() => media_preview_buttons('mm:rev.jpg', AUTH_UPLOAD));
        $this->assertSame([], $this->query($none, '//form'), 'overwriting needs delete permission without revisions');
    }

    public function testDetailsListTheImageTags(): void
    {
        $this->copyJpeg('mm:tags.jpg');

        $html = $this->capture(fn() => media_details('mm:tags.jpg', AUTH_READ));

        $this->assertContains('Filename:', $this->query($html, '//dt'));
        $this->assertContains('tags.jpg', $this->query($html, '//dd'));
        $this->assertContains('Nothing was found.', $this->query($html, '//dd'));
    }

    public function testFileTagsAndGetTag(): void
    {
        $this->copyJpeg('mm:tags.jpg');
        $meta = new JpegMeta(mediaFN('mm:tags.jpg'));

        $tags = media_file_tags($meta);

        $this->assertSame('img_fname', $tags[2]['tag'][1]);
        $this->assertSame('tags.jpg', $tags[2]['value']);
        $this->assertSame('alt', media_getTag(['Iptc.Headline'], $meta, 'alt'));
        // @phpstan-ignore argument.type (false is the documented default)
        $this->assertSame('alt', media_getTag(['File.Name'], false, 'alt'));
        $this->assertSame('tags.jpg', media_getTag(['File.Name'], $meta));
    }

    public function testTabEditOnlyForJpegs(): void
    {
        $this->copyJpeg('mm:edit.jpg');

        $jpeg = $this->capture(fn() => @media_tab_edit('mm:edit.jpg', 'mm'));
        $png = $this->capture(fn() => media_tab_edit('mm:edit.png', 'mm'));

        $this->assertCount(1, $this->query($jpeg, '//form[contains(@class, "meta")]'));
        $this->assertSame('', $png);
    }

    public function testTabHistoryShowsRevisionsOrDiff(): void
    {
        global $INPUT;
        $this->copyJpeg('mm:hist.jpg');
        media_saveOldRevision('mm:hist.jpg');

        $revisions = $this->capture(fn() => media_tab_history('mm:hist.jpg', 'mm'));
        $this->assertCount(1, $this->query($revisions, '//form[@id="page__revisions"]'));

        $INPUT->set('mediado', 'diff');
        $diff = $this->capture(fn() => media_tab_history('mm:hist.jpg', 'mm'));
        $this->assertNotSame($revisions, $diff);

        $denied = $this->capture(fn() => media_tab_history('private:hist.jpg', 'private'));
        $this->assertSame(['Sorry, you don\'t have enough rights to read files.'], $this->query($denied, '//div'));
    }

    public function testPrinticon(): void
    {
        $this->assertSame(
            '<img src="' . DOKU_BASE . 'lib/images/fileicons/32x32/png.png" alt="mm:image.png" class="icon" />',
            media_printicon('mm:image.png', '32x32')
        );
        $this->assertStringContainsString('fileicons//file.png', media_printicon('mm:file.unknownext'));
    }

    public function testManagerUrlForDeletesDropsTheImage(): void
    {
        global $INPUT;
        $INPUT->set('image', 'mm:old.jpg');
        $INPUT->set('tab_details', 'view');
        $INPUT->set('ns', 'mm');

        $this->assertSame(
            ['delete' => 'mm:old.jpg', 'do' => 'media', 'ns' => 'mm'],
            media_managerURL(['delete' => 'mm:old.jpg', 'id' => 'ignored'], '&', false, true)
        );
        $this->assertSame(
            DOKU_BASE . DOKU_SCRIPT . '?id=start&ns=0&do=media&tab_details=view&image=mm%3Aold.jpg',
            media_managerURL(['ns' => 0], '&')
        );
    }

    public function testNstreeInsertsTheCurrentNamespace(): void
    {
        global $INPUT;
        $this->copyJpeg('mm:tree:a:file.jpg');
        $this->copyJpeg('mm:tree:c:file.jpg');
        $INPUT->set('do', 'media');

        $html = $this->capture(fn() => media_nstree('mm:tree:b:deep'));

        $this->assertSame('[root]', $this->query($html, '//li[contains(@class, "level0")]/div/a')[0]);
        $labels = $this->query($html, '//a[@class="idx_dir"]');
        $this->assertSame(['[root]', 'mm', 'tree', 'a', 'b', 'deep', 'c'], array_values(array_intersect(
            $labels,
            ['[root]', 'mm', 'tree', 'a', 'b', 'deep', 'c']
        )));
        $this->assertStringContainsString('tab_files=files', $html);
    }

    public function testNstreeItemsOutsideTheMediaManager(): void
    {
        $this->assertSame(
            '<a href="' . DOKU_BASE . 'lib/exe/mediamanager.php?ns=mm:sub" class="idx_dir">sub</a>',
            media_nstree_item(['id' => 'mm:sub', 'level' => 2, 'open' => false])
        );
        $this->assertSame(
            '<li class="media level2 closed"><img src="' . DOKU_BASE . 'lib/images/plus.gif" alt="+" />',
            media_nstree_li(['id' => 'mm:sub', 'level' => 2, 'open' => false])
        );
        $this->assertStringContainsString('open', media_nstree_li(['id' => 'mm', 'level' => 1, 'open' => true]));
    }
}
