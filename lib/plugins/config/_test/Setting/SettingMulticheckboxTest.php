<?php

namespace dokuwiki\plugin\config\test\Setting;

use admin_plugin_config;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\DataProvider;
use dokuwiki\plugin\config\core\Setting\SettingMulticheckbox;

#[Group('plugin_config')]
#[Group('admin_plugins')]
#[Group('plugins')]
#[Group('bundled_plugins')]
class SettingMulticheckboxTest extends SettingTest {

    /**
     * DataProvider for testUpdate()
     *
     * @return array
     */
    public static function dataUpdate() {
        return [
            'checkboxes only' => [['foo', 'bar'], 'foo,bar'],
            'with other' => [['foo', 'other' => ' baz , bang '], 'foo,baz,bang'],
            'empty other' => [['foo', 'other' => ''], 'foo'],
            'other with empty items' => [['foo', 'other' => ',baz,, bang ,'], 'foo,baz,bang'],
            'other with inner space' => [['other' => 'baz bang'], 'baz bang'],
            'nothing' => [[], ''],
        ];
    }

    /**
     * Check that the submitted checkboxes and the other field are combined, also when no other field is sent
     *
     * @param array $input The submitted form values
     * @param string $expect The expected local value
     */
    #[DataProvider('dataUpdate')]
    public function testUpdate($input, $expect) {
        /** @var SettingMulticheckbox $setting */
        $setting = new $this->class('test', ['_choices' => ['foo', 'bar'], '_other' => 'never']);
        $setting->initialize('default');

        $this->assertTrue($setting->update($input));
        $this->assertSame("\$conf['test'] = '$expect';\n", $setting->out('conf'));
    }

    private function configPlugin(): admin_plugin_config
    {
        return new admin_plugin_config();
    }

    /**
     * @param array<string, mixed> $params
     */
    private function multicheckbox(
        array $params = [],
        string $default = 'a,b',
        ?string $local = null,
        ?string $protected = null
    ): SettingMulticheckbox {
        $setting = new SettingMulticheckbox('test', $params + [
            'choices' => ['a', 'b', 'c', 'both'],
            'combine' => ['both' => ['x', 'y']],
        ]);
        $setting->initialize($default, $local, $protected);
        return $setting;
    }

    /**
     * The HTML of the choice or other field
     */
    private function field(SettingMulticheckbox $setting, string $name, bool $echo = false): string
    {
        [, $html] = $setting->html($this->configPlugin(), $echo);
        $this->assertSame(
            1,
            preg_match('/<div class="[^"]*">\n<label for="config___test_' . $name . '">.*?<\/div>/s', $html, $match),
            $name
        );
        return $match[0];
    }

    public function testUpdateJoinsChoicesAndOther(): void
    {
        $setting = $this->multicheckbox();

        $this->assertTrue($setting->update(['c', 'a', 'other' => ' d, ,a ']));
        $this->assertSame("\$conf['test'] = 'c,a,d';\n", $setting->out('conf'));
    }

    public function testUpdateSplitsCombinedValues(): void
    {
        $setting = $this->multicheckbox();

        $this->assertTrue($setting->update(['a', 'both', 'other' => 'x']));
        $this->assertSame("\$conf['test'] = 'a,x,y';\n", $setting->out('conf'));
    }

    public function testUpdateWithoutChange(): void
    {
        $this->assertFalse($this->multicheckbox()->update(['a', 'b']));
    }

    public function testUpdateChecksPattern(): void
    {
        $setting = $this->multicheckbox(['pattern' => '/^[a-c,]*$/']);

        $this->assertTrue($setting->update(['c']));
        $this->assertFalse($setting->update(['c', 'other' => 'z']));
        $this->assertTrue($setting->hasError());
        // the rejected input is shown again
        $this->assertStringContainsString('value="z"', $this->field($setting, 'other', true));
        $this->assertStringContainsString('value=""', $this->field($setting, 'other'));
    }

    public function testProtectedSettingCannotChange(): void
    {
        $setting = $this->multicheckbox([], 'a,b', null, 'c');

        $this->assertFalse($setting->update(['a']));
        $this->assertStringContainsString('disabled="disabled"', $this->field($setting, 'c'));
        $this->assertStringContainsString('checked="checked"', $this->field($setting, 'c'));
    }

    public function testChoicesShowStateAndDefault(): void
    {
        $setting = $this->multicheckbox([], 'a,b,x,y,extra', 'a,c,x,y,extra');

        // checked and default
        $this->assertStringContainsString('class="selection selectiondefault"', $this->field($setting, 'a'));
        $this->assertStringContainsString('checked="checked"', $this->field($setting, 'a'));
        // unchecked, but checked by default
        $this->assertStringContainsString('class="selection"', $this->field($setting, 'b'));
        $this->assertStringNotContainsString('checked="checked"', $this->field($setting, 'b'));
        // checked, not by default
        $this->assertStringContainsString('class="selection"', $this->field($setting, 'c'));
        $this->assertStringContainsString('checked="checked"', $this->field($setting, 'c'));
        // combined values are shown as one choice
        $this->assertStringContainsString('checked="checked"', $this->field($setting, 'both'));
        // other values like the default
        $other = $this->field($setting, 'other');
        $this->assertStringContainsString('class="other selectiondefault"', $other);
        $this->assertStringContainsString('value="extra"', $other);
    }

    public function testOtherDiffersFromDefault(): void
    {
        $setting = $this->multicheckbox([], 'a,extra', 'a,more');

        $this->assertStringContainsString('class="other"', $this->field($setting, 'other'));
        $longer = $this->multicheckbox([], 'a,extra', 'a,extra,more');
        $this->assertStringContainsString('class="other"', $this->field($longer, 'other'));
    }

    public function testPartialCombinationIsNotCombined(): void
    {
        $setting = $this->multicheckbox([], 'a', 'x');

        $this->assertStringNotContainsString('checked="checked"', $this->field($setting, 'both'));
        $this->assertStringContainsString('value="x"', $this->field($setting, 'other'));
    }

    public function testOtherFieldVisibility(): void
    {
        [, $never] = $this->multicheckbox(['other' => 'never'], 'a', 'a,more')->html($this->configPlugin());
        $this->assertStringNotContainsString('_other', $never);

        [, $exists] = $this->multicheckbox(['other' => 'exists'], 'a', 'a')->html($this->configPlugin());
        $this->assertStringNotContainsString('_other', $exists);

        [, $existing] = $this->multicheckbox(['other' => 'exists'], 'a', 'a,more')->html($this->configPlugin());
        $this->assertStringContainsString('_other', $existing);

        [, $always] = $this->multicheckbox([], 'a', 'a')->html($this->configPlugin());
        $this->assertStringContainsString('_other', $always);
    }
}
