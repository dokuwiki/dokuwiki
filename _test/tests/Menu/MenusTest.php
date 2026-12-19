<?php

namespace dokuwiki\test\Menu;

use dokuwiki\Extension\Event;
use dokuwiki\Menu\DetailMenu;
use dokuwiki\Menu\Item\AbstractItem;
use dokuwiki\Menu\Item\Recent;
use dokuwiki\Menu\MobileMenu;
use dokuwiki\Menu\PageMenu;
use dokuwiki\Menu\SiteMenu;
use dokuwiki\Menu\UserMenu;

/**
 * The menus and the HTML helpers of the menu items.
 */
class MenusTest extends \DokuWikiTest
{
    public function setUp(): void
    {
        parent::setUp();
        global $ID, $INFO, $ACT, $REV, $IMG;
        $ID = 'ns:page';
        $ACT = 'show';
        $REV = '';
        $IMG = 'ns:pic.png';
        $INFO = ['id' => 'ns:page', 'writable' => true, 'exists' => true, 'ismanager' => false];
        unset($_SERVER['REMOTE_USER']);
    }

    public function tearDown(): void
    {
        unset($_SERVER['REMOTE_USER']);
        parent::tearDown();
    }

    /**
     * @param AbstractItem[] $items
     * @return string[]
     */
    private function types(array $items): array
    {
        return array_values(array_map(static fn(AbstractItem $item) => $item->getType(), $items));
    }

    public function testItemsOfTheMenus(): void
    {
        $this->assertSame(['edit', 'revs', 'backlink', 'top'], $this->types((new PageMenu())->getItems()));
        $this->assertSame(['recent', 'media', 'index'], $this->types((new SiteMenu())->getItems()));
        $this->assertSame(['register', 'login'], $this->types((new UserMenu())->getItems()));
        $this->assertSame(['mediaManager', 'img_backto', 'top'], $this->types((new DetailMenu())->getItems()));
        // the top link is for desktops only
        $this->assertSame(
            ['edit', 'revs', 'backlink'],
            $this->types((new PageMenu(AbstractItem::CTX_MOBILE))->getItems())
        );
    }

    public function testMenuEventCanChangeTheItems(): void
    {
        global $EVENT_HANDLER;
        $views = [];
        $EVENT_HANDLER->register_hook(
            'MENU_ITEMS_ASSEMBLY',
            'AFTER',
            null,
            static function (Event $event) use (&$views) {
                /** @var array{view: string, items: mixed[]} $data */
                $data = &$event->data;
                $views[] = $data['view'];
                if ($data['view'] !== 'site') return;
                array_shift($data['items']);
                $data['items'][] = 'not an item';
                $data['items'][] = new Recent();
            }
        );

        $this->assertSame(['media', 'index', 'recent'], $this->types((new SiteMenu())->getItems()));
        $this->assertSame(['site'], $views);
    }

    public function testListItems(): void
    {
        global $lang;
        $menu = new SiteMenu();
        $recent = new Recent();

        $this->assertStringStartsWith(
            '<li class="recent">' . $recent->asHtmlLink(false, true) . '</li><li class="media">',
            $menu->getListItems()
        );
        $this->assertStringStartsWith(
            '<li class="x-recent">' . $recent->asHtmlLink(false, false) . '</li>',
            $menu->getListItems('x-', false)
        );
        $this->assertStringStartsWith('<li>' . $recent->asHtmlLink(false, true)
            . '</li><li>', $menu->getListItems(false));
        $this->assertStringEndsWith('<span>' . $lang['btn_index'] . '</span>'
            . inlineSVG((new \dokuwiki\Menu\Item\Index())->getSvg()) . '</a></li>', $menu->getListItems());
    }

    public function testHtmlLinkAndAttributes(): void
    {
        global $lang;
        $recent = new Recent();
        $href = wl('ns:page', ['do' => 'recent'], false, '&');
        $title = $lang['btn_recent'] . ' [r]';

        $this->assertSame(
            ['href' => $href, 'title' => $title, 'rel' => 'nofollow', 'accesskey' => 'r', 'class' => 'menuitem recent'],
            $recent->getLinkAttributes()
        );
        $this->assertSame(
            ['href' => $href, 'title' => $title, 'rel' => 'nofollow', 'accesskey' => 'r'],
            $recent->getLinkAttributes(false)
        );
        $this->assertSame(
            '<a href="' . hsc($href) . '" title="' . $title . '" rel="nofollow" accesskey="r" class="menuitem recent">'
            . '<span>' . $lang['btn_recent'] . '</span>' . inlineSVG($recent->getSvg()) . '</a>',
            $recent->asHtmlLink()
        );
        $this->assertSame(
            '<a href="' . hsc($href) . '" title="' . $title . '" rel="nofollow" accesskey="r" class="my-recent">'
            . $lang['btn_recent'] . '</a>',
            $recent->asHtmlLink('my-', false)
        );

        // without access key and nofollow
        global $ID, $conf;
        $ID = $conf['start'];
        $index = new \dokuwiki\Menu\Item\Index();
        $media = new \dokuwiki\Menu\Item\Media();
        $this->assertSame(
            ['href' => wl($ID, ['do' => 'media', 'ns' => ''], false, '&'), 'title' => $lang['btn_media'],
                'rel' => 'nofollow', 'class' => 'menuitem media'],
            $media->getLinkAttributes()
        );
        $this->assertArrayNotHasKey('rel', $index->getLinkAttributes());
    }

    public function testHtmlButton(): void
    {
        global $lang;
        $recent = new Recent();
        $this->assertSame(
            html_btn(
                'recent',
                'ns:page',
                'r',
                ['do' => 'recent'],
                'get',
                $lang['btn_recent'],
                $lang['btn_recent'],
                $recent->getSvg()
            ),
            $recent->asHtmlButton()
        );
    }

    public function testLabelsAndTitles(): void
    {
        global $lang;
        $item = new class extends AbstractItem {
            public function setLabel(string $label, string $title = '', string $replacement = ''): void
            {
                $this->label = $label;
                $this->title = $title;
                $this->replacement = $replacement;
            }

            public function setType(string $type): void
            {
                $this->type = $type;
            }
        };
        $item->setLabel('My label', 'My title');
        $this->assertSame('My label', $item->getLabel());
        $this->assertSame('My title', $item->getTitle());

        $item->setLabel('', '', 'ns:page');
        $item->setType('img_backto');
        $this->assertSame(sprintf($lang['btn_img_backto'], 'ns:page'), $item->getLabel());
        $this->assertSame($item->getLabel(), $item->getTitle());

        $lang['btn_empty'] = '';
        $item->setType('empty');
        $this->assertSame('[empty]', $item->getLabel());
    }

    public function testTypeFromTheClassName(): void
    {
        $this->assertSame('recent', (new Recent())->getType());
        $this->assertSame(
            ['accesskey' => 'r', 'type' => 'recent', 'id' => 'ns:page', 'method' => 'get',
                'params' => ['do' => 'recent'], 'nofollow' => true, 'replacement' => ''],
            (new Recent())->getLegacyData()
        );
        $this->assertNull((new \dokuwiki\Menu\Item\Backlink())->getLegacyData()['accesskey']);
    }

    public function testMobileMenuGroupsTheItems(): void
    {
        $menu = new MobileMenu();
        $grouped = $menu->getGroupedItems();
        $this->assertSame(['page', 'site', 'user'], array_keys($grouped));
        $this->assertSame(['edit', 'revs', 'backlink'], $this->types($grouped['page']));
        $this->assertSame(
            ['edit', 'revs', 'backlink', 'recent', 'media', 'index', 'register', 'login'],
            $this->types($menu->getItems())
        );
    }

    public function testMobileDropdown(): void
    {
        global $lang;
        $html = (new MobileMenu())->getDropdown('choose', 'go');

        $option = static fn(AbstractItem $item) => '<option value="' . $item->getParams()['do'] . '">'
            . hsc($item->getLabel()) . '</option>';
        $menu = new MobileMenu();
        $groups = '';
        foreach ($menu->getGroupedItems() as $name => $items) {
            $groups .= '<optgroup label="' . $lang[$name . '_tools'] . '">' . implode('', array_map($option, $items))
                . '</optgroup>';
        }
        $this->assertSame(
            '<form action="' . script() . '" method="get" accept-charset="utf-8"><div class="no">'
            . '<input type="hidden" name="id" value="ns:page" />'
            . '<select name="do" class="edit quickselect" title="' . $lang['tools']
            . '"><option value="">choose</option>'
            . $groups . '</select><button type="submit">go</button></div></form>',
            $html
        );
        $this->assertStringContainsString('<optgroup label="' . $lang['page_tools'] . '"><option value="edit">', $html);
    }

    public function testMobileDropdownWithRevisionUserAndEmptyGroup(): void
    {
        global $REV, $EVENT_HANDLER, $INFO;
        $REV = 1000000000;
        $_SERVER['REMOTE_USER'] = 'jane';
        $INFO['writable'] = false;
        $EVENT_HANDLER->register_hook('MENU_ITEMS_ASSEMBLY', 'AFTER', null, static function (Event $event) {
            /** @var array{view: string, items: mixed[]} $data */
            $data = &$event->data;
            if ($data['view'] === 'site') $data['items'] = [];
        });
        $html = (new MobileMenu())->getDropdown();

        $this->assertStringContainsString(
            '<input type="hidden" name="id" value="ns:page" /><input type="hidden" name="rev" value="1000000000" />'
            . '<input type="hidden" name="sectok" value="' . getSecurityToken() . '" /><select',
            $html
        );
        $this->assertStringNotContainsString('site_tools', $html);
        $this->assertStringEndsWith('</select><button type="submit">&gt;</button></div></form>', $html);
    }
}
