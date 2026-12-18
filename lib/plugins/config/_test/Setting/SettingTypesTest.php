<?php

namespace dokuwiki\plugin\config\test\Setting;

use admin_plugin_config;
use dokuwiki\plugin\config\core\Setting\Setting;
use dokuwiki\plugin\config\core\Setting\SettingArray;
use dokuwiki\plugin\config\core\Setting\SettingAuthtype;
use dokuwiki\plugin\config\core\Setting\SettingCompression;
use dokuwiki\plugin\config\core\Setting\SettingDirchoice;
use dokuwiki\plugin\config\core\Setting\SettingDisableactions;
use dokuwiki\plugin\config\core\Setting\SettingEmail;
use dokuwiki\plugin\config\core\Setting\SettingFieldset;
use dokuwiki\plugin\config\core\Setting\SettingImConvert;
use dokuwiki\plugin\config\core\Setting\SettingLicense;
use dokuwiki\plugin\config\core\Setting\SettingMultichoice;
use dokuwiki\plugin\config\core\Setting\SettingNoDefault;
use dokuwiki\plugin\config\core\Setting\SettingNumeric;
use dokuwiki\plugin\config\core\Setting\SettingNumericopt;
use dokuwiki\plugin\config\core\Setting\SettingOnoff;
use dokuwiki\plugin\config\core\Setting\SettingPassword;
use dokuwiki\plugin\config\core\Setting\SettingRegex;
use dokuwiki\plugin\config\core\Setting\SettingRenderer;
use dokuwiki\plugin\config\core\Setting\SettingSavedir;
use dokuwiki\plugin\config\core\Setting\SettingSepchar;
use dokuwiki\plugin\config\core\Setting\SettingString;
use dokuwiki\plugin\config\core\Setting\SettingUndefined;
use dokuwiki\test\mock\MessageCollector;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * Validation and form fields of the individual setting types
 */
#[Group('plugin_config')]
#[Group('plugins')]
class SettingTypesTest extends DokuWikiTest
{
    use MessageCollector;

    protected admin_plugin_config $plugin;

    public function setUp(): void
    {
        parent::setUp();
        $this->plugin = new admin_plugin_config();
        $this->collectMessages();
    }

    /**
     * @param array<string, mixed> $params
     */
    protected function setting(string $class, mixed $default, array $params = [], mixed $local = null): Setting
    {
        /** @var Setting $setting */
        $setting = new $class('test', $params);
        $setting->initialize($default, $local);
        return $setting;
    }

    /**
     * @return array<string, array{class-string<Setting>, array<string, mixed>, mixed, mixed, bool, mixed}>
     */
    public static function provideUpdates(): array
    {
        $placeholders = ['_placeholders' => true];
        $multiple = ['_multiple' => true];
        return [
            // class, params, default, input, accepted, local value afterwards
            'string unchanged' => [SettingString::class, [], 'foo', 'foo', false, null],
            'string changed' => [SettingString::class, [], 'foo', 'bar', true, 'bar'],
            'string missing' => [SettingString::class, [], 'foo', null, false, null],
            'string pattern ok' => [SettingString::class, ['_pattern' => '/^\d+$/'], '1', '23', true, '23'],
            'string pattern fails' => [SettingString::class, ['_pattern' => '/^\d+$/'], '1', 'x', false, null],
            'numeric' => [SettingNumeric::class, [], 5, '3*60', true, '3*60'],
            'numeric no code' => [SettingNumeric::class, [], 5, 'phpinfo()', false, null],
            'numeric below min' => [SettingNumeric::class, ['_min' => 2], 5, '1', false, null],
            'numeric above max' => [SettingNumeric::class, ['_max' => 10], 5, '5+6', false, null],
            'numeric within range' => [SettingNumeric::class, ['_min' => 2, '_max' => 10], 5, '2*5', true, '2*5'],
            'numericopt number' => [SettingNumericopt::class, [], 5, '-7', true, '-7'],
            'onoff on' => [SettingOnoff::class, [], 0, '1', true, 1],
            'onoff missing is off' => [SettingOnoff::class, [], 1, null, true, 0],
            'onoff unchanged' => [SettingOnoff::class, [], 1, 'on', false, null],
            'array' => [SettingArray::class, [], ['a'], ' b, c,,b ', true, ['b', 'c']],
            'array unchanged' => [SettingArray::class, [], ['a', 'b'], 'a, b', false, null],
            'array pattern fails' => [SettingArray::class, ['_pattern' => '/^[a-z]+$/'], ['a'], 'b, 9', false, null],
            'array missing' => [SettingArray::class, [], ['a'], null, false, null],
            'email' => [SettingEmail::class, [], '', 'joe@example.com', true, 'joe@example.com'],
            'email empty' => [SettingEmail::class, [], 'joe@example.com', '', true, ''],
            'email with name' => [SettingEmail::class, [], '', 'Joe <joe@example.com>', true, 'Joe <joe@example.com>'],
            'email invalid' => [SettingEmail::class, [], '', 'joe', false, null],
            'email list not allowed' => [SettingEmail::class, [], '', 'a@example.com, b@example.com', false, null],
            'email list' => [SettingEmail::class, $multiple, '', 'a@x.org, b@x.org', true, 'a@x.org, b@x.org'],
            'email list with invalid' => [SettingEmail::class, $multiple, '', 'a@example.com, b', false, null],
            'email placeholder' => [SettingEmail::class, $placeholders, '', '@USER@@x.org', true, '@USER@@x.org'],
            'email placeholder not allowed' => [SettingEmail::class, [], '', '@USER@@example.com', false, null],
            'email missing' => [SettingEmail::class, [], 'joe@example.com', null, false, null],
            'multichoice' => [SettingMultichoice::class, ['_choices' => ['a', 'b']], 'a', 'b', true, 'b'],
            'multichoice unknown' => [SettingMultichoice::class, ['_choices' => ['a', 'b']], 'a', 'c', false, null],
            'multichoice missing' => [SettingMultichoice::class, ['_choices' => ['a', 'b']], 'a', null, false, null],
            'sepchar' => [SettingSepchar::class, [], '_', '-', true, '-'],
            'sepchar unknown' => [SettingSepchar::class, [], '_', '/', false, null],
            'regex' => [SettingRegex::class, [], '', '^foo\d+$', true, '^foo\d+$'],
            'regex broken' => [SettingRegex::class, [], '', 'foo(', false, null],
            'regex pattern fails' => [SettingRegex::class, ['_pattern' => '/^[a-z]*$/'], '', 'a+', false, null],
            'imconvert empty' => [SettingImConvert::class, [], '/usr/bin/convert', '', true, ''],
            'imconvert missing binary' => [SettingImConvert::class, [], '', '/no/such/convert', false, null],
            'imconvert existing file' => [SettingImConvert::class, [], '', __FILE__, true, __FILE__],
            'password' => [SettingPassword::class, [], '', 'secret', true, 'secret'],
            'password empty keeps old' => [SettingPassword::class, [], 'old', '', false, null],
            'password pattern fails' => [SettingPassword::class, ['_pattern' => '/^\d+$/'], '', 'secret', false, null],
            'password encoded' => [SettingPassword::class, ['_code' => 'base64'], '', 'secret', true, '<b>c2VjcmV0'],
            'savedir' => [SettingSavedir::class, [], './data', DOKU_TMP_DATA, true, DOKU_TMP_DATA],
            'savedir invalid' => [SettingSavedir::class, [], './data', '/no/such/dir', false, null],
        ];
    }

    /**
     * @param class-string<Setting> $class
     * @param array<string, mixed> $params
     */
    #[DataProvider('provideUpdates')]
    public function testUpdate(
        string $class,
        array $params,
        mixed $default,
        mixed $input,
        bool $accepted,
        mixed $local
    ): void {
        $setting = $this->setting($class, $default, $params);

        $this->assertSame($accepted, $setting->update($input));
        $this->assertSame($local, self::getInaccessibleProperty($setting, 'local'));
        $this->assertSame($local !== null, $setting->shouldBeSaved());
    }

    /**
     * @return array<string, array{class-string<Setting>, array<string, mixed>, mixed, mixed}>
     */
    public static function provideErrors(): array
    {
        return [
            'string' => [SettingString::class, ['_pattern' => '/^\d+$/'], '1', 'x'],
            'numeric' => [SettingNumeric::class, ['_max' => 10], 5, '11'],
            'array' => [SettingArray::class, ['_pattern' => '/^[a-z]+$/'], ['a'], 'b, 9'],
            'email' => [SettingEmail::class, [], '', 'joe'],
            'regex' => [SettingRegex::class, [], '', 'foo('],
            'imconvert' => [SettingImConvert::class, [], '', '/no/such/convert'],
            'savedir' => [SettingSavedir::class, [], './data', '/no/such/dir'],
            'password' => [SettingPassword::class, ['_pattern' => '/^\d+$/'], '', 'secret'],
        ];
    }

    /**
     * Rejected input is kept, so the form can show it again
     */
    /**
     * @param class-string<Setting> $class
     * @param array<string, mixed> $params
     */
    #[DataProvider('provideErrors')]
    public function testErrors(string $class, array $params, mixed $default, mixed $input): void
    {
        $setting = $this->setting($class, $default, $params);

        $this->assertFalse($setting->update($input));
        $this->assertTrue($setting->hasError());
        $this->assertFalse($setting->shouldBeSaved());
    }

    public function testRejectedInputIsShownAgain(): void
    {
        $setting = $this->setting(SettingString::class, '1', ['_pattern' => '/^\d+$/']);
        $setting->update('x<y');

        [$label, $input] = $setting->html($this->plugin, true);
        $this->assertSame('<label for="config___test">test</label>', $label);
        $this->assertStringContainsString('value="x&lt;y"', $input);

        [, $input] = $setting->html($this->plugin);
        $this->assertStringContainsString('value="1"', $input);
    }

    public function testProtectedSettingsCannotChange(): void
    {
        $classes = [
            SettingString::class => 'x',
            SettingArray::class => 'x',
            SettingOnoff::class => '0',
            SettingEmail::class => 'x@example.com',
            SettingMultichoice::class => 'b',
            SettingImConvert::class => '',
            SettingSavedir::class => DOKU_TMP_DATA,
            SettingPassword::class => 'x',
        ];
        foreach ($classes as $class => $input) {
            $setting = new $class('test', $class === SettingMultichoice::class ? ['_choices' => ['a', 'b']] : []);
            $setting->initialize('a', null, $class === SettingArray::class ? ['p'] : 'p');

            $this->assertFalse($setting->update($input), $class);
            $this->assertTrue($setting->isProtected(), $class);
            $this->assertFalse($setting->isDefault(), $class);
            $this->assertFalse($setting->shouldBeSaved(), $class);
            [, $html] = $setting->html($this->plugin);
            $this->assertStringContainsString('disabled="disabled"', $html, $class);
        }
    }

    public function testFormFields(): void
    {
        [$label, $html] = $this->setting(Setting::class, "a\nb")->html($this->plugin);
        $this->assertSame('<label for="config___test">test</label>', $label);
        $this->assertStringStartsWith(
            '<textarea rows="3" cols="40" id="config___test" name="config[test]" class="edit" >a',
            $html
        );

        [, $html] = $this->setting(SettingArray::class, ['a', 'b'])->html($this->plugin);
        $this->assertStringContainsString('name="config[test]" type="text" class="edit" value="a, b"', $html);

        [, $html] = $this->setting(SettingOnoff::class, 1)->html($this->plugin);
        $this->assertStringContainsString('type="checkbox" class="checkbox" value="1" checked="checked"', $html);

        [, $html] = $this->setting(SettingPassword::class, 'secret')->html($this->plugin);
        $this->assertStringContainsString('type="password" class="edit" value=""', $html);
        $this->assertStringNotContainsString('secret', $html);
    }

    public function testMultichoiceField(): void
    {
        $setting = new SettingMultichoice('test', ['_choices' => ['a', 'b']]);
        $setting->initialize('a', 'c');
        $setting->lang = ['test_o_b' => 'Option B'];

        [, $html] = $setting->html($this->plugin);

        // the current value is offered even when it isn't a valid choice
        $this->assertStringContainsString('<option value="a" >a</option>', $html);
        $this->assertStringContainsString('<option value="b" >Option B</option>', $html);
        $this->assertStringContainsString('<option value="c" selected="selected" >c</option>', $html);

        [, $html] = $this->setting(SettingMultichoice::class, 'a', ['_choices' => ['a']])->html($this->plugin);
        $this->assertStringContainsString('disabled="disabled"', $html);
        $this->assertStringContainsString($this->plugin->getLang('nochoice'), $html);
    }

    public function testChoicesFromTheSystem(): void
    {
        global $license;

        $this->assertSame(
            ['0', 'gz', 'bz2'],
            self::getInaccessibleProperty($this->setting(SettingCompression::class, '0'), 'choices')
        );

        $choices = (array)self::getInaccessibleProperty($this->setting(SettingAuthtype::class, 'authplain'), 'choices');
        $this->assertContains('authplain', $choices);
        $this->assertNotContains('acl', $choices);

        $setting = $this->setting(SettingLicense::class, 'cc-by');
        $this->assertSame(['', ...array_keys($license)], self::getInaccessibleProperty($setting, 'choices'));
        [, $html] = $setting->html($this->plugin);
        $this->assertStringContainsString('>' . hsc($license['cc-by']['name']) . '</option>', $html);

        $setting = $this->setting(SettingDirchoice::class, 'dokuwiki', ['_dir' => DOKU_INC . 'lib/tpl/']);
        $this->assertSame(['dokuwiki'], self::getInaccessibleProperty($setting, 'choices'));
        $params = ['_dir' => DOKU_INC . 'lib/', '_pattern' => '/^[ip]/'];
        $setting = $this->setting(SettingDirchoice::class, 'dokuwiki', $params);
        $this->assertSame(['images', 'plugins'], self::getInaccessibleProperty($setting, 'choices'));

        $setting = $this->setting(SettingRenderer::class, 'xhtml', ['_format' => 'xhtml', '_choices' => ['xhtml']]);
        [, $html] = $setting->html($this->plugin);
        $this->assertStringContainsString(
            '<option value="xhtml" selected="selected" >' .
            sprintf($this->plugin->getLang('renderer__core'), 'xhtml') . '</option>',
            $html
        );
    }

    public function testAuthtype(): void
    {
        global $conf;
        $setting = $this->setting(SettingAuthtype::class, 'authplain');

        $this->assertFalse($setting->update('nosuchauth'));
        $this->assertFalse($setting->update('authplain'));
        $this->assertSame([], $this->messages);

        // a backend that isn't available
        $choices = (array)self::getInaccessibleProperty($setting, 'choices');
        self::setInaccessibleProperty($setting, 'choices', [...$choices, 'dwtestauth']);
        $this->assertFalse($setting->update('dwtestauth'));
        $this->assertTrue($setting->hasError());
        $this->assertSame(['Cannot load Auth Plugin "dwtestauth"'], $this->messages);

        $conf['authtype'] = 'authad';
        $this->messages = [];
        $setting = $this->setting(SettingAuthtype::class, 'authad');
        $this->assertTrue($setting->update('authplain'));
        $this->assertSame(['Authentication system changed. Please re-login.'], $this->messages);
    }

    public function testDisableactionsUsesButtonLabels(): void
    {
        global $lang;
        $setting = $this->setting(SettingDisableactions::class, '', ['_choices' => ['edit', 'revisions']]);

        [, $html] = $setting->html($this->plugin);

        $this->assertStringContainsString('<label for="config___test_edit">' . $lang['btn_edit'] . '</label>', $html);
        $this->assertStringContainsString(
            '<label for="config___test_revisions">' . $lang['btn_revs'] . '</label>',
            $html
        );
    }

    public function testNumericOutput(): void
    {
        $numeric = $this->setting(SettingNumeric::class, 5, [], '3*60');
        $this->assertSame("\$conf['test'] = 3*60;\n", $numeric->out('conf'));
        $optional = $this->setting(SettingNumericopt::class, 5, [], '7');
        $this->assertTrue($optional->update(''));
        $this->assertSame("\$conf['test'] = '';\n", $optional->out('conf'));
        $this->assertSame('', $this->setting(SettingNumeric::class, 5, [], '3')->out('conf', 'json'));
    }

    public function testSpecialSettings(): void
    {
        $this->assertFalse((new SettingFieldset('test'))->shouldHaveDefault());

        $undefined = new SettingUndefined('plugin____foo____bar');
        $this->assertFalse($undefined->shouldHaveDefault());
        [$label, $html] = $undefined->html($this->plugin);
        $this->assertSame('<span title="$meta[\'bar\']">$conf[\'plugin\'][\'foo\'][\'bar\']</span>', $label);
        $this->assertSame($this->plugin->getLang('_msg_setting_undefined'), $html);

        [$label, $html] = (new SettingNoDefault('title'))->html($this->plugin);
        $this->assertSame('<span title="$meta[\'title\']">$conf[\'title\']</span>', $label);
        $this->assertSame($this->plugin->getLang('_msg_setting_no_default'), $html);
    }

    public function testPrompt(): void
    {
        $this->plugin->addLang('test', 'Test prompt');
        $this->assertSame('Test prompt', (new Setting('test'))->prompt($this->plugin));
        $this->assertSame('plugin foo some key', (new Setting('plugin____foo____some_key'))->prompt($this->plugin));
    }

    public function testOutputEscapesBackslashesAndQuotes(): void
    {
        $setting = $this->setting(SettingString::class, '', [], "C:\\it's");

        $this->assertSame("\$conf['test'] = 'C:\\\\it\\'s';\n", $setting->out('conf'));
    }

    public function testEmailPlaceholdersAndLists(): void
    {
        $setting = $this->setting(SettingEmail::class, '', ['placeholders' => true]);
        $this->assertTrue($setting->update('@NAME@ <@MAIL@>'));

        $multiple = $this->setting(SettingEmail::class, '', ['multiple' => true]);
        $this->assertTrue($multiple->update('a@example.com, ,b@example.com'));
    }
}
