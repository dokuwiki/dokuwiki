<?php

namespace dokuwiki\test\Ui;

use dokuwiki\Ui\PageDiff;
use dokuwiki\Ui\PageRevisions;

class PageRevisionsTest extends \DokuWikiTest
{
    public function testLinksToRevisionBeforeRename()
    {
        global $INPUT;

        saveWikiText('before', 'First version', 'create');
        $rev = filemtime(wikiFN('before'));

        // The archive and changelog move, but the original log entry still names the old page.
        rename(wikiFN('before'), wikiFN('after'));
        rename(wikiFN('before', $rev), wikiFN('after', $rev));
        rename(metaFN('before', '.changes'), metaFN('after', '.changes'));
        $this->waitForTick(true);
        saveWikiText('after', 'Second version', 'edit');

        ob_start();
        (new PageRevisions('after'))->show();
        $html = ob_get_clean();

        $revision = wl('after', ['rev' => $rev], false, '&');
        $diff = wl('after', ['rev' => $rev, 'do' => 'diff'], false, '&');
        $this->assertStringContainsString('href="' . $revision . '"', $html);
        $this->assertStringContainsString('href="' . $diff . '"', $html);
        $this->assertStringContainsString('>before</a>', $html);

        $INPUT->set('rev', $rev);
        ob_start();
        (new PageDiff('after'))->show();
        $html = ob_get_clean();
        $this->assertStringContainsString('href="' . $revision . '">before [', $html);
    }
}
