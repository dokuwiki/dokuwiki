<?php

namespace dokuwiki\plugin\config\test\Setting;

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\DataProvider;
use dokuwiki\plugin\config\core\Setting\Setting;

#[Group('plugin_config')]
#[Group('admin_plugins')]
#[Group('plugins')]
#[Group('bundled_plugins')]
class SettingTest extends AbstractSettingTestCase {

    /**
     * Dataprovider for testOut()
     *
     * @return array
     */
    public static function dataOut() {
        return [
            ['bar', "\$conf['test'] = 'bar';\n"],
            ["foo'bar", "\$conf['test'] = 'foo\\'bar';\n"],
        ];
    }

    /**
     * Check the output
     *
     * @param mixed $in The value to initialize the setting with
     * @param string $out The expected output (for conf[test])
     */
    #[DataProvider('dataOut')]
    public function testOut($in, $out) {
        /** @var Setting $setting */
        $setting = new $this->class('test');
        $setting->initialize('ignore', $in);

        $this->assertEquals($out, $setting->out('conf'));
    }

    /**
     * DataProvider for testShouldBeSaved()
     *
     * @return array
     */
    public static function dataShouldBeSaved() {
        return [
            ['default', null, false],
            ['default', 'default', false],
            ['default', 'new', true],
        ];
    }

    /**
     * Check if shouldBeSaved works as expected
     *
     * @param mixed $default The default value
     * @param mixed $local The current local value
     * @param bool $expect The expected outcome
     */
    #[DataProvider('dataShouldBeSaved')]
    public function testShouldBeSaved($default, $local, $expect) {
        /** @var Setting $setting */
        $setting = new $this->class('test');
        $setting->initialize($default, $local, null);
        $this->assertSame($expect, $setting->shouldBeSaved());
    }

}
