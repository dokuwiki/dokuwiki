<?php

use DOMWrap\Document;

/**
 * Tests for the attributes of the breadcrumbs element
 */
class template_tpl_breadcrumbs_test extends DokuWikiTest
{
    /** @inheritdoc */
    public function setUp(): void
    {
        parent::setUp();
        global $ID, $ACT, $INFO, $conf;

        saveWikiText('crumbs:page', "====== Crumb Heading ======\n\ntext", 'created');
        $ID = 'crumbs:page';
        $ACT = 'show';
        $INFO = ['perm' => AUTH_READ];
        $conf['breadcrumbs'] = 10;
    }

    /**
     * Get the attributes of the element that tpl_breadcrumbs() returns
     *
     * @param string|null $sep separator to pass on
     * @return string[] attribute values by name
     */
    protected function getElementAttributes($sep = null)
    {
        $html = tpl_breadcrumbs($sep, true);
        $element = (new Document())->html($html)->find('dw-breadcrumbs');
        $this->assertCount(1, $element);

        $attributes = [];
        foreach ($element->get(0)->attributes as $attribute) {
            $attributes[$attribute->name] = $attribute->value;
        }
        return $attributes;
    }

    public function testCurrentPage()
    {
        $this->assertEquals(
            [
                'max' => '10',
                'label' => 'Trace:',
                'user' => '',
                'style' => "--breadcrumbs-sep: '•'",
                'page-id' => 'crumbs:page',
                'page-title' => 'page',
                'page-url' => wl('crumbs:page', '', false, '&'),
            ],
            $this->getElementAttributes()
        );
    }

    /**
     * Provide separators that need a conversion
     *
     * @return array[] separator and expected style attribute
     */
    public function provideSeparators()
    {
        return [
            'entity' => [' &raquo; ', "--breadcrumbs-sep: ' » '"],
            'tags' => ['<b class="x">&gt;</b>', "--breadcrumbs-sep: '>'"],
            'quote and backslash' => ["'\\", "--breadcrumbs-sep: '\\'\\\\'"],
            'line break' => ["a\nb", "--breadcrumbs-sep: 'a b'"],
        ];
    }

    /**
     * The style attribute has the text of the separator as a CSS string
     *
     * @dataProvider provideSeparators
     * @param string $sep
     * @param string $style
     */
    public function testSeparator($sep, $style)
    {
        $attributes = $this->getElementAttributes($sep);
        $this->assertSame($style, $attributes['style']);
    }

    public function testHeadingAsTitle()
    {
        global $conf;
        $conf['useheading'] = 'navigation';

        $attributes = $this->getElementAttributes();
        $this->assertSame('Crumb Heading', $attributes['page-title']);
    }

    public function testLoggedInUser()
    {
        global $INPUT;
        $INPUT->server->set('REMOTE_USER', 'andi');

        $attributes = $this->getElementAttributes();
        $this->assertSame('andi', $attributes['user']);
    }

    /**
     * Provide requests whose page must not get into the trace
     *
     * @return array[] action, permission, hidepages pattern and page ID
     */
    public function provideSkippedPages()
    {
        return [
            'other action' => ['edit', AUTH_READ, '', 'crumbs:page'],
            'not readable' => ['show', AUTH_NONE, '', 'crumbs:page'],
            'hidden page' => ['show', AUTH_READ, '^:crumbs:', 'crumbs:page'],
            'missing page' => ['show', AUTH_READ, '', 'crumbs:missing'],
        ];
    }

    /**
     * The element has no page attributes when one condition for the trace fails
     *
     * @dataProvider provideSkippedPages
     * @param string $act
     * @param int $perm
     * @param string $hidepages
     * @param string $id
     */
    public function testSkippedPage($act, $perm, $hidepages, $id)
    {
        global $ID, $ACT, $INFO, $conf;
        $ID = $id;
        $ACT = $act;
        $INFO['perm'] = $perm;
        $conf['hidepages'] = $hidepages;

        $this->assertEquals(
            ['max' => '10', 'label' => 'Trace:', 'user' => '', 'style' => "--breadcrumbs-sep: '•'"],
            $this->getElementAttributes()
        );
    }

    public function testDisabled()
    {
        global $conf;
        $conf['breadcrumbs'] = 0;

        $this->assertFalse(tpl_breadcrumbs(null, true));
    }

    public function testDeprecatedFunction()
    {
        $this->assertSame([], breadcrumbs());
    }
}
