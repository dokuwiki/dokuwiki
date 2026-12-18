<?php

namespace dokuwiki\plugin\authplain\test;

use PHPUnit\Framework\Attributes\Group;

/**
 * Modifying, deleting and listing users in the users file
 */
#[Group('plugin_authplain')]
#[Group('plugins')]
class UserFileTest extends \DokuWikiTest
{
    private const USERS = "zed:x:Zed:zed@example.com:user,ops\n" .
        "anna:x:Anna:anna@example.com:user\n" .
        "a.b:x:Dot:dot@example.com:admin\n" .
        "axb:x:Ops Team:axb@example.com:user,web/team\n";

    private string $file;

    public function setUp(): void
    {
        parent::setUp();
        global $config_cascade;
        $this->file = DOKU_TMP_DATA . 'authplain-users.auth.php';
        file_put_contents($this->file, self::USERS);
        $config_cascade['plainauth.users']['default'] = $this->file;
    }

    public function tearDown(): void
    {
        unlink($this->file);
        parent::tearDown();
    }

    public function testModifyRenamesAndChangesFields(): void
    {
        $auth = new \auth_plugin_authplain();

        $this->assertTrue($auth->modifyUser('anna', ['user' => 'hanna', 'name' => 'Hanna']));

        $this->assertFalse($auth->getUserData('anna'));
        $data = (new \auth_plugin_authplain())->getUserData('hanna');
        $this->assertIsArray($data);
        $this->assertSame('Hanna', $data['name']);
    }

    public function testDeleteNothing(): void
    {
        $auth = new \auth_plugin_authplain();

        $this->assertSame(0, $auth->deleteUsers([]));
        $this->assertSame(0, $auth->deleteUsers(['ghost']));
        $this->assertSame(self::USERS, file_get_contents($this->file));
    }

    public function testDeleteTreatsNamesLiterally(): void
    {
        $auth = new \auth_plugin_authplain();

        $this->assertSame(1, $auth->deleteUsers(['a.b']));

        $this->assertStringNotContainsString('a.b:', (string)file_get_contents($this->file));
        $this->assertNotFalse($auth->getUserData('axb'));
    }

    public function testRetrieveUsersSortedAndLimited(): void
    {
        $auth = new \auth_plugin_authplain();

        $this->assertSame(['a.b', 'anna', 'axb', 'zed'], array_keys($auth->retrieveUsers()));
        $this->assertSame(['a.b', 'anna'], array_keys($auth->retrieveUsers(0, 2)));
        $this->assertSame(['axb'], array_keys($auth->retrieveUsers(2, 1)));
    }

    public function testRetrieveGroupsWithOffsetOnly(): void
    {
        $auth = new \auth_plugin_authplain();

        $this->assertSame(['ops', 'admin', 'web/team'], $auth->retrieveGroups(1));
    }

    public function testFilterWithSlash(): void
    {
        $auth = new \auth_plugin_authplain();

        $this->assertSame(1, $auth->getUserCount(['grps' => 'web/team']));
        $this->assertSame(['axb'], array_keys($auth->retrieveUsers(0, 0, ['grps' => 'b/t'])));
    }
}
