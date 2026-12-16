<?php

namespace dokuwiki\plugin\config\test\Setting;

use PHPUnit\Framework\Attributes\Group;

#[Group('plugin_config')]
#[Group('admin_plugins')]
#[Group('plugins')]
#[Group('bundled_plugins')]
class SettingArrayTest extends SettingTest {

    /** @inheritdoc */
    public static function dataOut() {
        return [
            [ ['foo','bar'], "\$conf['test'] = array('foo', 'bar');\n"]
        ];
    }

}
