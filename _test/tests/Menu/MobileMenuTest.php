<?php

namespace dokuwiki\test\Menu;

use dokuwiki\Extension\Event;
use dokuwiki\Menu\Item\AbstractItem;
use dokuwiki\Menu\MobileMenu;

/**
 * Tests for the dropdown of dokuwiki\Menu\MobileMenu
 */
class MobileMenuTest extends \DokuWikiTest
{
    /**
     * A menu item added by a plugin does not need to have a "do" parameter
     */
    public function testDropdownWithItemWithoutDoParam()
    {
        global $ID, $INFO, $ACT, $EVENT_HANDLER;
        $ID = 'wiki:syntax';
        $INFO = pageinfo();
        $ACT = 'show';

        $EVENT_HANDLER->register_hook('MENU_ITEMS_ASSEMBLY', 'AFTER', null, static function (Event $event) {
            if ($event->data['view'] !== 'page') return;
            $event->data['items'][] = new class extends AbstractItem {
                public function __construct()
                {
                    parent::__construct();
                    $this->type = 'test';
                    $this->params = ['foo' => 'bar'];
                    $this->label = 'Item without do';
                }
            };
        });

        $html = (new MobileMenu())->getDropdown('Tools');

        $this->assertStringContainsString('<option value="">Item without do</option>', $html);
        $this->assertStringContainsString('<option value="revisions">', $html);
    }
}
