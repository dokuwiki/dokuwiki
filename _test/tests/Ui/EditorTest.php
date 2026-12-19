<?php

namespace dokuwiki\test\Ui;

use dokuwiki\Draft;
use dokuwiki\Extension\Event;
use dokuwiki\Form\Form;
use dokuwiki\test\mock\MessageCollector;
use dokuwiki\Ui\Editor;

/**
 * The edit form, dokuwiki\Ui\Editor.
 */
class EditorTest extends \DokuWikiTest
{
    use MessageCollector;

    public function setUp(): void
    {
        parent::setUp();
        global $ID, $REV, $DATE, $PRE, $SUF, $INFO, $SUM, $TEXT, $conf;
        $ID = 'ns:page';
        $REV = '';
        $DATE = 1000000000;
        $PRE = 'pre';
        $SUF = 'suf';
        $SUM = 'my sum';
        $TEXT = 'the text';
        $conf['license'] = 'cc-by-sa';
        $INFO = ['exists' => true, 'writable' => true, 'locked' => false, 'namespace' => 'ns', 'client' => 'jane'];
        $this->collectMessages();
    }

    public function tearDown(): void
    {
        global $INPUT;
        foreach (['changecheck', 'target', 'hid', 'codeblockOffset'] as $key) $INPUT->remove($key);
        parent::tearDown();
    }

    private function render(): string
    {
        ob_start();
        (new Editor())->show();
        return (string)ob_get_clean();
    }

    /**
     * The hidden fields at the start of the form.
     */
    private function hiddenFields(string $rev = '', string $check = '', string $target = 'section'): string
    {
        $check = $check ?: md5('the text');
        return '<input type="hidden" name="id" value="ns:page" />'
            . '<input type="hidden" name="rev" value="' . $rev . '" />'
            . '<input type="hidden" name="date" value="1000000000" />'
            . '<input type="hidden" name="prefix" value="pre." />'
            . '<input type="hidden" name="suffix" value="suf" />'
            . '<input type="hidden" name="changecheck" value="' . $check . '" />'
            . '<input type="hidden" name="target" value="' . $target . '" />';
    }

    public function testWritablePageForLoggedInUser(): void
    {
        global $conf, $INPUT, $lang, $license;
        $conf['useacl'] = 1;
        $INPUT->server->set('REMOTE_USER', 'jane');
        $html = $this->render();

        $this->assertStringStartsWith('<script>textChanged = false;</script>' . p_locale_xhtml('edit'), $html);
        $this->assertStringContainsString(
            '<div class="editBox" role="application"><div class="toolbar group"><div id="tool__bar" class="tool__bar">'
            . '<a href="' . DOKU_BASE . 'lib/exe/mediamanager.php?ns=ns" target="_blank">' . $lang['mediaselect']
            . '</a>'
            . '</div></div><div id="draft__status" class="draft__status"></div>'
            . '<form id="dw__editform" action="' . wl('ns:page')
            . '" method="post" accept-charset="utf-8" class="doku_form">',
            $html
        );
        $this->assertStringContainsString(
            $this->hiddenFields()
            . '<textarea name="wikitext" type="textarea" dir="auto" cols="80" rows="10" id="wiki__text" class="edit">'
            . NL . 'the text</textarea>'
            . '<div id="wiki__editbar" class="editBar"><div id="size__ctl"></div><div class="editButtons">'
            . '<button name="do[save]" value="1" type="submit" accesskey="s" id="edbtn__save">' . $lang['btn_save']
            . '</button>'
            . '<button name="do[preview]" value="1" type="submit" accesskey="p" id="edbtn__preview">'
            . $lang['btn_preview'] . '</button>'
            . '<button name="do[cancel]" value="1" type="submit">' . $lang['btn_cancel'] . '</button></div>'
            . '<div class="summary"><label for="edit__summary" class="nowrap">' . NL
            . '<span>' . $lang['summary'] . '</span>' . NL
            . '<input name="summary" type="text" size="50" id="edit__summary" class="edit" value="my sum" />' . NL
            . '</label> <label for="edit__minoredit" class="nowrap">' . NL
            . '<input name="minor" type="checkbox" value="1" id="edit__minoredit" class="nowrap" />' . NL
            . '<span>' . $lang['minoredit'] . '</span>' . NL
            . '</label></div></div>'
            . '<div class="license">' . $lang['licenseok'] . ' <a href="' . $license['cc-by-sa']['url']
            . '" rel="license" class="urlextern">'
            . $license['cc-by-sa']['name'] . '</a></div></form></div>',
            $html
        );
    }

    public function testNoMinorEditCheckboxForAnonymousUsersAndNoLicense(): void
    {
        global $conf;
        $conf['license'] = '';
        $html = $this->render();

        $this->assertStringContainsString('value="my sum" />' . NL . '</label></div></div></form></div>', $html);
        $this->assertStringNotContainsString('class="license"', $html);
    }

    public function testLicenseLinkTarget(): void
    {
        global $conf;
        $conf['target']['extern'] = '_blank';
        $this->assertStringContainsString('rel="license" class="urlextern" target="_blank">', $this->render());
    }

    public function testOldRevisionAndChangedText(): void
    {
        global $REV, $INPUT;
        $REV = 1000000000;
        $INPUT->set('changecheck', md5('other text'));
        $INPUT->set('hid', 'section_1');
        $INPUT->set('codeblockOffset', '2');
        $html = $this->render();

        $this->assertStringStartsWith('<script>textChanged = true;</script>' . p_locale_xhtml('editrev'), $html);
        $this->assertStringContainsString(
            $this->hiddenFields('1000000000', md5('other text'))
            . '<input type="hidden" name="hid" value="section_1" />'
            . '<input type="hidden" name="codeblockOffset" value="2" />'
            . '<textarea',
            $html
        );
    }

    public function testNewPageComparesWithEmptyText(): void
    {
        global $INFO;
        $INFO['exists'] = false;
        $html = $this->render();

        // the template text counts as a change
        $this->assertStringStartsWith('<script>textChanged = true;</script>', $html);
        $this->assertStringContainsString('name="changecheck" value="' . md5('') . '"', $html);
    }

    /**
     * @return array<string, array{array<string, bool>}>
     */
    public static function provideReadOnly(): array
    {
        return [
            'not writable' => [['writable' => false]],
            'locked' => [['locked' => true]],
        ];
    }

    /**
     * @param array<string, bool> $info
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('provideReadOnly')]
    public function testReadOnlyPage(array $info): void
    {
        global $INFO, $INPUT;
        $INFO = array_merge($INFO, $info);
        $INPUT->set('target', 'table');
        $html = $this->render();

        // the target is only taken for writable pages
        $this->assertStringStartsWith(p_locale_xhtml('read') . '<div class="editBox" role="application">', $html);
        $this->assertStringContainsString(
            '<div id="tool__bar" class="tool__bar"></div></div><div id="draft__status" class="draft__status"></div>',
            $html
        );
        $this->assertStringContainsString(
            $this->hiddenFields()
            . '<textarea name="wikitext" type="textarea" dir="auto" readonly="readonly" cols="80" rows="10"'
            . ' id="wiki__text" class="edit">' . NL . 'the text</textarea>'
            . '<div id="wiki__editbar" class="editBar"><div id="size__ctl"></div></div></form></div>',
            $html
        );
    }

    public function testReadOnlyNeedsTheSourceAction(): void
    {
        global $INFO, $conf;
        $INFO['writable'] = false;
        $conf['disableactions'] = 'source';

        $this->assertSame('', $this->render());
        $this->assertSame(['Command disabled: source'], $this->messages);
    }

    public function testDraftMessage(): void
    {
        global $INFO;
        $draft = new Draft('ns:page', 'jane');
        io_saveFile($draft->getDraftFilename(), serialize(['id' => 'ns:page', 'text' => 'draft', 'date' => 1000000000,
            'client' => 'jane']));
        touch($draft->getDraftFilename(), time() + 10);
        clearstatcache();

        $message = $draft->getDraftMessage();
        try {
            $html = $this->render();
        } finally {
            $draft->deleteDraft();
        }
        $this->assertStringContainsString(
            '<div id="draft__status" class="draft__status">' . $message . '</div>',
            $html
        );
    }

    public function testOtherTargetsGoThroughTheEvent(): void
    {
        global $INPUT, $EVENT_HANDLER;
        $INPUT->set('target', 'table');
        $seen = [];
        $EVENT_HANDLER->register_hook(
            'EDIT_FORM_ADDTEXTAREA',
            'BEFORE',
            null,
            static function (Event $event) use (&$seen) {
                /** @var array{target: string, wr: bool, media_manager: bool, intro_locale: string, form: Form} $data */
                $data = &$event->data;
                $seen = [$data['target'], $data['wr'], $data['media_manager'], $data['intro_locale']];
                $data['media_manager'] = false;
                $data['intro_locale'] = 'preview';
                $data['form']->addHTML('<div>custom editor</div>');
                $event->preventDefault();
            }
        );
        $html = $this->render();

        $this->assertSame(['table', true, true, 'edit'], $seen);
        $this->assertStringContainsString(p_locale_xhtml('preview') . '<div class="editBox"', $html);
        $this->assertStringContainsString('<div id="tool__bar" class="tool__bar"></div>', $html);
        $this->assertStringContainsString(
            '<input type="hidden" name="changecheck" value="' . md5('the text') . '" />'
            . '<input type="hidden" name="target" value="table" /><div>custom editor</div><div id="wiki__editbar"',
            $html
        );
        $this->assertSame([], $this->messages);
    }

    public function testDefaultEditorWarnsAboutUnknownTargets(): void
    {
        global $INPUT;
        $INPUT->set('target', 'table');
        $html = $this->render();

        $this->assertSame(['No editor for edit target table found.'], $this->messages);
        $this->assertStringContainsString('<textarea name="wikitext"', $html);
    }
}
