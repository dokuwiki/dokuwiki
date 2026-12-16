<?php

namespace dokuwiki\plugin\config\test\Setting;

use PHPUnit\Framework\Attributes\Group;

#[Group('plugin_config')]
#[Group('admin_plugins')]
#[Group('plugins')]
#[Group('bundled_plugins')]
class SettingNumericTest extends SettingTest {

    /** @inheritdoc */
    public static function dataOut() {
        return [
            [42, "\$conf['test'] = 42;\n"],
            [0, "\$conf['test'] = 0;\n"],
            [-42, "\$conf['test'] = -42;\n"],
            [-42.13, "\$conf['test'] = -42.13;\n"],
            ['12*13', "\$conf['test'] = 12*13;\n"],
        ];
    }

}
