<?php

use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\DataProvider;

/**
 * Color handling tests for the styling plugin
 */
#[Group('plugin_styling')]
#[Group('plugins')]
class colors_plugin_styling_test extends DokuWikiTest
{

    /**
     * @return array
     * @see testColorType
     */
    public static function provideColorType()
    {
        return [
            ['foobar', 'text'],
            ['white', 'text'],
            ['#fff', 'color'],
            ['#f0f0f0', 'color'],
            ['#f0f0', 'text'],
            ['some #f0f0f0 color', 'text'],
        ];
    }

    /**
     * @param string $input
     * @param string $expect
     * @noinspection PhpUnhandledExceptionInspection
     * @noinspection PhpDocMissingThrowsInspection
     */
    #[DataProvider('provideColorType')]
    public function testColorType($input, $expect)
    {
        $plugin = new admin_plugin_styling();
        $output = $this->callInaccessibleMethod($plugin, 'colorType', [$input]);
        $this->assertEquals($expect, $output);
    }

    /**
     * @return array
     * @see testColorValue
     */
    public static function provideColorValue()
    {
        return [
            ['foobar', 'foobar'],
            ['white', 'white'],
            ['#fff', '#ffffff'],
            ['#123', '#112233'],
            ['#f0f0f0', '#f0f0f0'],
            ['#f0f0', '#f0f0'],
            ['some #f0f0f0 color', 'some #f0f0f0 color'],
        ];
    }

    /**
     * @param string $input
     * @param string $expect
     * @noinspection PhpUnhandledExceptionInspection
     * @noinspection PhpDocMissingThrowsInspection
     */
    #[DataProvider('provideColorValue')]
    public function testColorValue($input, $expect)
    {
        $plugin = new admin_plugin_styling();
        $output = $this->callInaccessibleMethod($plugin, 'colorValue', [$input]);
        $this->assertEquals($expect, $output);
    }
}
