<?php

namespace dokuwiki\test\Menu;

use dokuwiki\Menu\Item\AbstractItem;
use dokuwiki\Menu\Item\Admin;
use dokuwiki\Menu\Item\Back;
use dokuwiki\Menu\Item\Backlink;
use dokuwiki\Menu\Item\Edit;
use dokuwiki\Menu\Item\ImgBackto;
use dokuwiki\Menu\Item\Index;
use dokuwiki\Menu\Item\Login;
use dokuwiki\Menu\Item\Media;
use dokuwiki\Menu\Item\MediaManager;
use dokuwiki\Menu\Item\Profile;
use dokuwiki\Menu\Item\Recent;
use dokuwiki\Menu\Item\Register;
use dokuwiki\Menu\Item\Resendpwd;
use dokuwiki\Menu\Item\Revert;
use dokuwiki\Menu\Item\Revisions;
use dokuwiki\Menu\Item\Top;

/**
 * The menu items in inc/Menu/Item.
 */
class ItemsTest extends \DokuWikiTest
{
    private const MENU = DOKU_INC . 'lib/images/menu/';

    public function setUp(): void
    {
        parent::setUp();
        global $ID, $INFO, $ACT, $REV, $IMG;
        $ID = 'ns:page';
        $ACT = 'show';
        $REV = '';
        $IMG = '';
        $INFO = ['id' => 'ns:page', 'writable' => true, 'exists' => true, 'ismanager' => false];
        unset($_SERVER['REMOTE_USER']);
    }

    public function tearDown(): void
    {
        unset($_SERVER['REMOTE_USER']);
        parent::tearDown();
    }

    /**
     * Type, link id, parameters, access key, nofollow and icon of an item.
     *
     * @return array{string, string, array<string, mixed>, string, bool, string}
     */
    private function describe(AbstractItem $item): array
    {
        $data = $item->getLegacyData();
        return [$item->getType(), $data['id'], $item->getParams(), $item->getAccesskey(), $item->isNofollow(),
            $item->getSvg()];
    }

    public function testSimpleItems(): void
    {
        $this->assertSame(['recent', 'ns:page', ['do' => 'recent'], 'r', true, self::MENU
            . 'calendar-clock.svg'], $this->describe(new Recent()));
        $this->assertSame(['revs', 'ns:page', ['do' => 'revisions'], 'o', true, self::MENU
            . '07-revisions_history.svg'], $this->describe(new Revisions()));
        $this->assertSame(['backlink', 'ns:page', ['do' => 'backlink'], '', true, self::MENU
            . '08-backlink_link-variant.svg'], $this->describe(new Backlink()));
        $this->assertSame(['media', 'ns:page', ['do' => 'media', 'ns' => 'ns'], '', true, self::MENU
            . 'folder-multiple-image.svg'], $this->describe(new Media()));
        $this->assertSame(['top', '#dokuwiki__top', ['do' => ''], 't', true, self::MENU
            . '10-top_arrow-up.svg'], $this->describe(new Top()));
    }

    public function testMediaOnTopLevelPage(): void
    {
        global $ID;
        $ID = 'start';
        $this->assertSame(['do' => 'media', 'ns' => ''], (new Media())->getParams());
    }

    public function testTopIsDesktopOnlyAndUsesTheTopButton(): void
    {
        $top = new Top();
        $this->assertTrue($top->visibleInContext(AbstractItem::CTX_DESKTOP));
        $this->assertFalse($top->visibleInContext(AbstractItem::CTX_MOBILE));
        $this->assertSame(html_topbtn(), $top->asHtmlButton());
        $this->assertSame('#dokuwiki__top', $top->getLink());
        $this->assertTrue((new Recent())->visibleInContext(AbstractItem::CTX_MOBILE));
    }

    public function testIndexIsFollowedOnlyFromTheStartPageWithoutSitemap(): void
    {
        global $ID, $conf;
        $this->assertSame(['index', 'ns:page', ['do' => 'index'], 'x', true, self::MENU
            . 'file-tree.svg'], $this->describe(new Index()));

        $ID = $conf['start'];
        $this->assertFalse((new Index())->isNofollow());
        $conf['sitemap'] = 1;
        $this->assertTrue((new Index())->isNofollow());
    }

    public function testBackGoesToTheParentPage(): void
    {
        $this->assertSame(['back', 'ns:start', ['do' => ''], 'b', true, self::MENU
            . '12-back_arrow-left.svg'], $this->describe(new Back()));

        global $ID;
        $ID = 'start';
        $this->expectException(\RuntimeException::class);
        new Back();
    }

    public function testImgBackto(): void
    {
        global $lang;
        $item = new ImgBackto();
        $this->assertSame(['img_backto', 'ns:page', [], 'b', true, self::MENU
            . '12-back_arrow-left.svg'], $this->describe($item));
        $this->assertSame(sprintf($lang['btn_img_backto'], 'ns:page'), $item->getLabel());
        $this->assertSame('ns:page', $item->getLegacyData()['replacement']);
    }

    public function testLoginAndLogout(): void
    {
        $this->assertSame(
            ['login', 'ns:page', ['do' => 'login', 'sectok' => getSecurityToken()], '', true, self::MENU . 'login.svg'],
            $this->describe(new Login())
        );

        $_SERVER['REMOTE_USER'] = 'jane';
        $this->assertSame(
            ['logout', 'ns:page', ['do' => 'logout', 'sectok' => getSecurityToken()], '', true, self::MENU
                . 'logout.svg'],
            $this->describe(new Login())
        );

        global $conf;
        $conf['disableactions'] = 'logout';
        $this->expectExceptionMessage('logout disabled');
        new Login();
    }

    public function testProfileForLoggedInUsers(): void
    {
        $_SERVER['REMOTE_USER'] = 'jane';
        $this->assertSame(self::MENU . 'account-card-details.svg', (new Profile())->getSvg());

        unset($_SERVER['REMOTE_USER']);
        $this->expectExceptionMessage('profile is only for logged in users');
        new Profile();
    }

    /**
     * @return array<string, array{class-string<AbstractItem>, string}>
     */
    public static function provideLoggedOutOnly(): array
    {
        return [
            'register' => [Register::class, 'account-plus.svg'],
            'resendpwd' => [Resendpwd::class, 'lock-reset.svg'],
        ];
    }

    /**
     * @param class-string<AbstractItem> $class
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('provideLoggedOutOnly')]
    public function testItemsForAnonymousUsers(string $class, string $svg): void
    {
        $this->assertSame(self::MENU . $svg, (new $class())->getSvg());

        $_SERVER['REMOTE_USER'] = 'jane';
        $this->expectException(\RuntimeException::class);
        new $class();
    }

    public function testAdminForManagersOnly(): void
    {
        global $INFO;
        $_SERVER['REMOTE_USER'] = 'jane';
        $INFO['ismanager'] = true;
        $this->assertSame(['admin', 'ns:page', ['do' => 'admin'], '', true, self::MENU
            . 'settings.svg'], $this->describe(new Admin()));

        $INFO['ismanager'] = false;
        try {
            new Admin();
            $this->fail('admin for a non-manager');
        } catch (\RuntimeException $e) {
            $this->assertSame('admin is only for managers and above', $e->getMessage());
        }

        unset($_SERVER['REMOTE_USER']);
        $INFO['ismanager'] = true;
        $this->expectExceptionMessage('admin is only for logged in users');
        new Admin();
    }

    public function testRevertNeedsARevisionAWritablePageAndAUser(): void
    {
        global $REV, $INFO;
        $REV = 1000000000;
        $_SERVER['REMOTE_USER'] = 'jane';
        $this->assertSame(
            ['revert', 'ns:page', ['do' => 'revert', 'rev' => 1000000000, 'sectok' => getSecurityToken()], '', true,
                self::MENU . '06-revert_replay.svg'],
            $this->describe(new Revert())
        );

        foreach (
            ['no revision' => ['', true, 'jane'], 'read only' => [1000000000, false, 'jane'],
            'anonymous' => [1000000000, true, '']] as $case => [$rev, $writable, $user]
        ) {
            $REV = $rev;
            $INFO['writable'] = $writable;
            $_SERVER['REMOTE_USER'] = $user;
            try {
                new Revert();
                $this->fail("revert available: $case");
            } catch (\RuntimeException $e) {
                $this->assertSame('revert not available', $e->getMessage());
            }
        }
    }

    public function testMediaManagerNeedsUploadPermission(): void
    {
        global $IMG, $conf, $AUTH_ACL;
        $IMG = 'ns:pic.png';
        $this->assertSame(
            ['mediaManager', 'ns:page', ['ns' => 'ns', 'image' => 'ns:pic.png', 'do' => 'media'], '', true,
                self::MENU . '11-mediamanager_folder-image.svg'],
            $this->describe(new MediaManager())
        );

        $IMG = 'pic.png';
        $this->assertSame(['ns' => '', 'image' => 'pic.png', 'do' => 'media'], (new MediaManager())->getParams());

        $conf['useacl'] = 1;
        $AUTH_ACL = ["*\t@ALL\t4"];
        $this->expectException(\RuntimeException::class);
        new MediaManager();
    }

    /**
     * @return array<string, array{array<string, mixed>, string, string, array<string, mixed>, string, string}>
     */
    public static function provideEdit(): array
    {
        return [
            'edit' => [[], 'show', 'edit', ['do' => 'edit', 'rev' => 1000000000], 'e', '01-edit_pencil.svg'],
            'create' => [['exists' => false], 'show', 'create', ['do' => 'edit', 'rev' => 1000000000], 'e',
                '02-create_pencil.svg'],
            'draft' => [['draft' => 'file'], 'show', 'draft', ['do' => 'draft'], 'e', '03-draft_android-studio.svg'],
            // the source link of an old revision does not carry the revision
            'source' => [['writable' => false], 'show', 'source', ['do' => 'edit'], 'v', '05-source_file-xml.svg'],
            'back to the page' => [[], 'edit', 'show', ['do' => ''], 'v', '04-show_file-document.svg'],
        ];
    }

    /**
     * @param array<string, mixed> $info
     * @param array<string, mixed> $params
     */
    #[\PHPUnit\Framework\Attributes\DataProvider('provideEdit')]
    public function testEdit(
        array $info,
        string $act,
        string $type,
        array $params,
        string $accesskey,
        string $svg
    ): void {
        global $INFO, $ACT, $REV;
        $INFO = array_merge($INFO, $info);
        $ACT = $act;
        $REV = 1000000000;
        $item = new Edit();

        $this->assertSame([$type, 'ns:page', $params, $accesskey, true, self::MENU . $svg], $this->describe($item));
        $this->assertSame($act === 'show' ? 'post' : 'get', $item->getLegacyData()['method']);
    }

    public function testEditWithoutPermissions(): void
    {
        global $INFO, $ACT, $conf, $AUTH_ACL;
        $INFO['writable'] = false;
        $conf['disableactions'] = 'source';
        try {
            new Edit();
            $this->fail('source while disabled');
        } catch (\RuntimeException $e) {
            $this->assertSame('action disabled: source', $e->getMessage());
        }

        $conf['disableactions'] = '';
        $conf['useacl'] = 1;
        $AUTH_ACL = ["*\t@ALL\t0"];
        $ACT = 'edit';
        $this->expectExceptionMessage('no permission to read');
        new Edit();
    }

    public function testDisabledActionsAreNotAvailable(): void
    {
        global $conf;
        $conf['disableactions'] = 'recent';
        $this->expectExceptionMessage('action disabled: recent');
        new Recent();
    }
}
