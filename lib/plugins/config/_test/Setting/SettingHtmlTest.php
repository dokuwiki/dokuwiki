<?php

namespace dokuwiki\plugin\config\test\Setting;

use dokuwiki\plugin\config\core\Setting\Setting;
use dokuwiki\plugin\config\core\Setting\SettingArray;
use dokuwiki\plugin\config\core\Setting\SettingMulticheckbox;
use dokuwiki\plugin\config\core\Setting\SettingMultichoice;
use dokuwiki\plugin\config\core\Setting\SettingOnoff;
use dokuwiki\plugin\config\core\Setting\SettingPassword;
use PHPUnit\Framework\Attributes\Group;

/**
 * The label and input HTML of the setting types.
 *
 * The keys are not translated, so the prompt is the key with spaces.
 */
#[Group('plugin_config')]
#[Group('plugins')]
class SettingHtmlTest extends \DokuWikiTest
{
    private \admin_plugin_config $plugin;

    public function setUp(): void
    {
        parent::setUp();
        $this->plugin = new \admin_plugin_config();
    }

    public function testTextarea(): void
    {
        $setting = new Setting('my_text');
        $setting->initialize("default\n<b>", null, null);
        $this->assertSame([
            '<label for="config___my_text">my text</label>',
            '<textarea rows="3" cols="40" id="config___my_text" name="config[my_text]" class="edit" >'
            . formText("default\n<b>") . '</textarea>',
        ], $setting->html($this->plugin));

        $setting->initialize('default', 'local', null);
        $this->assertStringContainsString('class="edit" >local</textarea>', $setting->html($this->plugin)[1]);

        $setting->initialize('default', 'local', 'protected');
        $this->assertStringContainsString(
            'class="edit" disabled="disabled">protected</textarea>',
            $setting->html($this->plugin)[1]
        );
    }

    public function testTextareaShowsTheInputAfterAnError(): void
    {
        $setting = new Setting('my_text', ['pattern' => '/^\d+$/']);
        $setting->initialize('1', '2', null);
        $this->assertFalse($setting->update('wrong'));
        $this->assertStringContainsString('>wrong</textarea>', $setting->html($this->plugin, true)[1]);
        $this->assertStringContainsString('>2</textarea>', $setting->html($this->plugin)[1]);
    }

    public function testArray(): void
    {
        $setting = new SettingArray('my_list');
        $setting->initialize(['a', 'b'], null, null);
        $this->assertSame([
            '<label for="config___my_list">my list</label>',
            '<input id="config___my_list" name="config[my_list]" type="text" class="edit" value="a, b" />',
        ], $setting->html($this->plugin));

        $setting->initialize(['a'], ['c', 'd'], ['e']);
        $this->assertSame(
            '<input id="config___my_list" name="config[my_list]" type="text" class="edit" value="e" '
                . 'disabled="disabled"/>',
            $setting->html($this->plugin)[1]
        );

        $setting = new SettingArray('my_list', ['pattern' => '/^[a-z]+$/']);
        $setting->initialize(['a'], null, null);
        $this->assertFalse($setting->update('ok, NOT OK'));
        $this->assertTrue($setting->hasError());
        $this->assertStringContainsString('value="ok, NOT OK" ', $setting->html($this->plugin, true)[1]);
        $this->assertTrue($setting->update('fine, words'));
        $this->assertStringContainsString('value="fine, words" ', $setting->html($this->plugin)[1]);
    }

    public function testOnoff(): void
    {
        $setting = new SettingOnoff('my_flag');
        $setting->initialize(1, null, null);
        $this->assertSame([
            '<label for="config___my_flag">my flag</label>',
            '<div class="input"><input id="config___my_flag" name="config[my_flag]" type="checkbox" class="checkbox" '
                . 'value="1"'
            . ' checked="checked"/></div>',
        ], $setting->html($this->plugin));

        $setting->initialize(1, 0, null);
        $this->assertStringContainsString('value="1"/></div>', $setting->html($this->plugin)[1]);
        $setting->initialize(0, 0, 'on');
        $this->assertStringContainsString(
            'value="1" checked="checked" disabled="disabled"/></div>',
            $setting->html($this->plugin)[1]
        );
    }

    public function testPassword(): void
    {
        $setting = new SettingPassword('my_pass');
        $setting->initialize('secret', 'local', null);
        $this->assertSame([
            '<label for="config___my_pass">my pass</label>',
            '<input id="config___my_pass" name="config[my_pass]" autocomplete="new-password" type="password" '
                . 'class="edit" value=""  />',
        ], $setting->html($this->plugin));

        $setting->initialize('secret', null, 'protected');
        $this->assertStringEndsWith('class="edit" value="" disabled="disabled" />', $setting->html($this->plugin)[1]);
    }

    public function testMultichoice(): void
    {
        $setting = new SettingMultichoice('my_choice', ['choices' => ['one', 'two', 'x<y']]);
        $setting->initialize('one', 'two', null);
        $this->assertSame([
            '<label for="config___my_choice">my choice</label>',
            "<div class=\"input\">\n"
            . '<select class="edit" id="config___my_choice" name="config[my_choice]">' . "\n"
            . '  <option value="one" >one</option>' . "\n"
            . '  <option value="two" selected="selected" >two</option>' . "\n"
            . '  <option value="x&lt;y" >x&lt;y</option>' . "\n"
            . "</select>  \n</div>\n",
        ], $setting->html($this->plugin));
    }

    public function testMultichoiceAddsTheCurrentValueAndUsesOptionLabels(): void
    {
        $setting = new SettingMultichoice('my_choice', ['choices' => ['one']]);
        $setting->lang = ['my_choice_o_one' => 'The <first>'];
        $setting->initialize('one', 'other', null);

        $html = $setting->html($this->plugin)[1];
        $this->assertStringContainsString('  <option value="one" >The &lt;first&gt;</option>' . "\n", $html);
        $this->assertStringContainsString('  <option value="other" selected="selected" >other</option>' . "\n", $html);
        $this->assertStringContainsString(
            '<select class="edit" id="config___my_choice" name="config[my_choice]">',
            $html
        );
    }

    public function testMultichoiceWithoutChoices(): void
    {
        $setting = new SettingMultichoice('my_choice', ['choices' => ['one']]);
        $setting->initialize('one', null, null);
        $html = $setting->html($this->plugin)[1];
        $this->assertStringContainsString('name="config[my_choice]" disabled="disabled">', $html);
        $this->assertStringContainsString('</select> ' . $this->plugin->getLang('nochoice') . " \n", $html);

        $setting->initialize('one', null, 'one');
        $html = $setting->html($this->plugin)[1];
        $this->assertStringContainsString('name="config[my_choice]" disabled="disabled">', $html);
        $this->assertStringContainsString("</select>  \n", $html);
    }

    /**
     * One checkbox as SettingMulticheckbox::html() prints it.
     */
    private function checkbox(string $choice, bool $checked, bool $default, string $disable = ''): string
    {
        return '<div class="selection' . ($default ? ' selectiondefault' : '') . '">' . "\n"
            . '<label for="config___my_checks_' . $choice . '">' . $choice . "</label>\n"
            . '<input id="config___my_checks_' . $choice
            . '" name="config[my_checks][]" type="checkbox" class="checkbox"'
            . ' value="' . $choice . '" ' . $disable . ' ' . ($checked ? 'checked="checked"' : '') . "/>\n"
            . "</div>\n";
    }

    private function other(string $value, bool $default, string $disable = ''): string
    {
        return '<div class="other' . ($default ? ' selectiondefault' : '') . '">' . "\n"
            . '<label for="config___my_checks_other">' . $this->plugin->getLang('my_checks_other') . "</label>\n"
            . '<input id="config___my_checks_other" name="config[my_checks][other]" type="text" class="edit" value="'
            . $value . '" ' . $disable . " />\n"
            . "</div>\n";
    }

    public function testMulticheckbox(): void
    {
        $setting = new SettingMulticheckbox('my_checks', ['choices' => ['a', 'b', 'c']]);
        $setting->initialize('a,b', 'b,c,x<y', null);

        $this->assertSame([
            '<label>my checks</label>',
            $this->checkbox('a', false, false) . $this->checkbox('b', true, true) . $this->checkbox('c', true, false)
            . $this->other('x&lt;y', false),
        ], $setting->html($this->plugin));
    }

    public function testMulticheckboxDefaultsAndProtection(): void
    {
        $setting = new SettingMulticheckbox('my_checks', ['choices' => ['a', 'b'], 'other' => 'always']);
        $setting->initialize('a', null, null);
        $this->assertSame(
            $this->checkbox('a', true, true) . $this->checkbox('b', false, true) . $this->other('', true),
            $setting->html($this->plugin)[1]
        );

        $setting->initialize('a', null, 'b');
        $disable = 'disabled="disabled"';
        $this->assertSame(
            $this->checkbox('a', false, false, $disable) . $this->checkbox('b', true, false, $disable)
            . $this->other('', true, $disable),
            $setting->html($this->plugin)[1]
        );
    }

    public function testMulticheckboxOtherField(): void
    {
        $setting = new SettingMulticheckbox('my_checks', ['choices' => ['a'], 'other' => 'never']);
        $setting->initialize('a', 'a,z', null);
        $this->assertStringNotContainsString('other', $setting->html($this->plugin)[1]);

        $setting = new SettingMulticheckbox('my_checks', ['choices' => ['a'], 'other' => 'exists']);
        $setting->initialize('a', 'a', null);
        $this->assertStringNotContainsString('class="other', $setting->html($this->plugin)[1]);
        $setting->initialize('a', 'a,z', null);
        $this->assertStringContainsString($this->other('z', false), $setting->html($this->plugin)[1]);
    }

    public function testMulticheckboxCombinesComplementaryValues(): void
    {
        $setting = new SettingMulticheckbox(
            'my_checks',
            ['choices' => ['both', 'c'], 'combine' => ['both' => ['a', 'b']]]
        );
        $setting->initialize('a,b', 'a,b,c', null);
        $this->assertSame(
            $this->checkbox('both', true, true) . $this->checkbox('c', true, false) . $this->other('', true),
            $setting->html($this->plugin)[1]
        );

        // only one of the combined values stays as it is
        $setting->initialize('a', null, null);
        $this->assertSame(
            $this->checkbox('both', false, true) . $this->checkbox('c', false, true) . $this->other('a', true),
            $setting->html($this->plugin)[1]
        );
    }
}
