<?php

namespace dokuwiki\plugin\config\test\Setting;

use PHPUnit\Framework\Attributes\Group;

#[Group('plugin_config')]
#[Group('admin_plugins')]
#[Group('plugins')]
#[Group('bundled_plugins')]
class SettingNumericoptTest extends SettingNumericTest {

    /** @inheritdoc */
    public static function dataOut() {
        return array_merge(
            parent::dataOut(),
            [
                ['', "\$conf['test'] = '';\n"],
            ]
        );
    }

}
