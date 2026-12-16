<?php

use PHPUnit\Framework\Attributes\DataProvider;
use dokuwiki\Utf8\Clean;

class utf8_stripspecials_test extends DokuWikiTest
{

    /**
     * @return array
     * @see testGivens
     */
    static function provideGivens()
    {
        return [
            ['asciistring', '', '', 'asciistring'],
            ['asciistring', '', '\._\-:', 'asciistring'],
            ['ascii.string', '', '\._\-:', 'asciistring'],
            ['ascii.string', ' ', '\._\-:', 'ascii string'],
            ['2.1.14', ' ', '\._\-:', '2 1 14'],
            ['ascii.string', '', '\._\-:\*', 'asciistring'],
            ['ascii.string', ' ', '\._\-:\*', 'ascii string'],
            ['2.1.14', ' ', '\._\-:\*', '2 1 14'],
            ['string with nbsps', '_', '\*', 'string_with_nbsps'],
            ['αβγδεϝϛζηθικλμνξοπϟϙρστυφχψωϡ', '_', '', 'αβγδεϝϛζηθικλμνξοπϟϙρστυφχψωϡ'], // #3188
        ];
    }

    /**
     * @param string $string
     * @param string $replacement
     * @param string $additional
     * @param string $expected
     */
    #[DataProvider('provideGivens')]
    function testGivens($string, $replacement, $additional, $expected)
    {
        $this->assertEquals($expected, Clean::stripspecials($string, $replacement, $additional));
    }

}
