<?php

namespace dokuwiki\plugin\acl\test;

use dokuwiki\test\mock\AuthRecordingPlugin;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * ACL manager admin page
 */
#[Group('plugin_acl')]
#[Group('plugins')]
class AdminTest extends AclTestCase
{
    public function testMenu(): void
    {
        $acl = new \admin_plugin_acl();
        $this->assertSame('Access Control List Management', $acl->getMenuText('en'));
        $this->assertSame(1, $acl->getMenuSort());
        $this->assertTrue($acl->forAdminOnly());
    }

    public function testInitAclConfig(): void
    {
        $acl = $this->handle([]);

        $this->assertSame(
            [
                '*' => ['@ALL' => '1', '@user' => '8'],
                'start' => ['john.doe' => '1'],
                'wiki:*' => ['@editors' => '16'],
                'wiki:syntax' => ['jane' => '2'],
            ],
            $acl->acl
        );
    }

    public function testSaveAddsNamespaceRule(): void
    {
        $this->handle([
            'cmd' => ['save' => 'Save'],
            'sectok' => getSecurityToken(),
            'ns' => 'wiki',
            'acl_t' => '__u__',
            'acl_w' => 'jane',
            'acl' => '4',
        ]);

        $this->assertSame(self::HEADER . self::RULES . "wiki:*\tjane\t4\n", $this->aclFileContent());
    }

    public function testSaveReplacesExistingRule(): void
    {
        $acl = $this->handle([
            'cmd' => ['save' => 'Save'],
            'sectok' => getSecurityToken(),
            'ns' => 'wiki',
            'acl_t' => '__g__',
            'acl_w' => 'editors',
            'acl' => '2',
        ]);

        $content = $this->aclFileContent();
        $this->assertStringNotContainsString("wiki:*\t@editors\t16", $content);
        $this->assertSame(1, substr_count($content, "wiki:*\t@editors\t2\n"));
        // the plugin's view of the rules is reloaded
        $this->assertSame(['@editors' => '2'], $acl->acl['wiki:*']);
    }

    public function testSaveCapsPagePermissionAtEdit(): void
    {
        $this->handle([
            'cmd' => ['save' => 'Save'],
            'sectok' => getSecurityToken(),
            'acl_t' => '__g__',
            'acl_w' => 'editors',
            'acl' => '16',
        ]);

        $this->assertStringEndsWith("wiki:syntax\t@editors\t2\n", $this->aclFileContent());
    }

    public function testSaveForRootNamespace(): void
    {
        $this->handle([
            'cmd' => ['save' => 'Save'],
            'sectok' => getSecurityToken(),
            'ns' => '*',
            'acl_t' => '@ALL',
            'acl' => '0',
        ]);

        $content = $this->aclFileContent();
        $this->assertStringNotContainsString("*\t@ALL\t1", $content);
        $this->assertStringEndsWith("*\t@ALL\t0\n", $content);
    }

    public function testDeleteRemovesOnlyMatchingRule(): void
    {
        file_put_contents($this->aclFile, "wiki:syntax\tjanet\t1\nwiki:syntax\t@jane\t1\n", FILE_APPEND);

        $this->handle([
            'cmd' => ['del' => 'Delete'],
            'sectok' => getSecurityToken(),
            'acl_t' => '__u__',
            'acl_w' => 'jane',
        ]);

        $content = $this->aclFileContent();
        $this->assertStringNotContainsString("wiki:syntax\tjane\t", $content);
        $this->assertStringContainsString("wiki:syntax\tjanet\t1\n", $content);
        $this->assertStringContainsString("wiki:syntax\t@jane\t1\n", $content);
        $this->assertStringContainsString("wiki:*\t@editors\t16\n", $content);
    }

    public function testModificationsNeedValidSecurityToken(): void
    {
        $this->handle([
            'cmd' => ['del' => 'Delete'],
            'sectok' => 'invalid',
            'acl_t' => '__u__',
            'acl_w' => 'jane',
        ]);

        $this->assertSame(self::HEADER . self::RULES, $this->aclFileContent());
        $this->assertSame(['Security Token did not match. Possible CSRF attack.'], $this->messages);
    }

    public function testSaveWithoutWhoChangesNothing(): void
    {
        $this->handle([
            'cmd' => ['save' => 'Save'],
            'sectok' => getSecurityToken(),
            'acl_t' => '__u__',
            'acl_w' => ' ',
            'acl' => '1',
        ]);

        $this->assertSame(self::HEADER . self::RULES, $this->aclFileContent());
    }

    public function testUpdateRewritesWholeFile(): void
    {
        $this->handle([
            'cmd' => ['update' => 'Update'],
            'sectok' => getSecurityToken(),
            'acl' => [
                '*' => ['@ALL' => '1', '@user' => '8'],
                'wiki:*' => ['@@web team' => '16', 'john.doe' => '4', '%USER%' => '2'],
            ],
            'del' => ['*' => ['@user']],
        ]);

        $this->assertSame(
            self::HEADER .
            "*\t@ALL\t1\n" .
            "wiki:*\t@web%20team\t16\n" .
            "wiki:*\tjohn%2edoe\t4\n" .
            "wiki:*\t%USER%\t2\n",
            $this->aclFileContent()
        );
    }

    public function testAddOrUpdateAndDeleteAcl(): void
    {
        $acl = new \admin_plugin_acl();

        $this->assertTrue($acl->addOrUpdateACL('ns:*', '@web team', 8));
        $this->assertTrue($acl->addOrUpdateACL('ns:*', '@web team', 4));
        $this->assertTrue($acl->addOrUpdateACL('ns:page', 'john.doe', 16));

        $content = $this->aclFileContent();
        $this->assertStringEndsWith("ns:*\t@web%20team\t4\nns:page\tjohn%2edoe\t2\n", $content);
        $this->assertSame(1, substr_count($content, '@web%20team'));

        $this->assertTrue($acl->deleteACL('ns:*', '@web team'));
        $this->assertTrue($acl->deleteACL('ns:page', 'john.doe'));
        $this->assertSame(self::HEADER . self::RULES, $this->aclFileContent());
    }

    public function testDeleteAclTreatsScopeLiterally(): void
    {
        $acl = new \admin_plugin_acl();
        $acl->deleteACL('wiki.*', '@editors');
        $acl->deleteACL('wiki:', '@editors');

        $this->assertSame(self::HEADER . self::RULES, $this->aclFileContent());
    }

    /**
     * @return array<string, array{array<string, string>, string}>
     */
    public static function provideWho(): array
    {
        return [
            'group' => [['acl_t' => '__g__', 'acl_w' => '@@editors'], '@editors'],
            'user' => [['acl_t' => '__u__', 'acl_w' => '@jane'], 'jane'],
            'user wildcard' => [['acl_t' => '__u__', 'acl_w' => '%USER%'], '%USER%'],
            'special' => [['acl_t' => '@ALL', 'acl_w' => 'ignored'], '@ALL'],
            'text only' => [['acl_w' => ' jane '], 'jane'],
        ];
    }

    /**
     * @param array<string, string> $request
     */
    #[DataProvider('provideWho')]
    public function testWhoIsTakenFromRequest(array $request, string $who): void
    {
        $acl = $this->handle($request);
        $html = $this->render($acl->html(...));

        $this->assertStringContainsString(
            '<input type="hidden" name="acl_w" value="' . hsc($who) . '" />',
            $html
        );
    }

    public function testHtmlShowsRulesTable(): void
    {
        $acl = $this->handle([]);
        $html = $this->render($acl->html(...));

        $this->assertStringContainsString('<h1>Access Control List Management</h1>', $html);
        $this->assertStringContainsString('<span class="aclns">wiki:*</span>', $html);
        $this->assertStringContainsString('<span class="aclpage">wiki:syntax</span>', $html);
        $this->assertStringContainsString('<span class="aclgroup">@editors</span>', $html);
        $this->assertStringContainsString('<span class="acluser">john.doe</span>', $html);
        $this->assertStringContainsString('name="del[wiki:*][]" value="@editors"', $html);
        $this->assertStringContainsString('name="sectok" value="' . getSecurityToken() . '"', $html);
        // the rule's permission is checked, page rules cannot get more than edit
        $this->assertMatchesRegularExpression(
            '/name="acl\[wiki:\*\]\[@editors\]" value="16" checked="checked"/',
            $html
        );
        $this->assertMatchesRegularExpression(
            '/name="acl\[wiki:syntax\]\[jane\]" value="8" disabled="disabled"/',
            $html
        );
        // no user selected yet
        $this->assertStringContainsString(
            'view or edit the permissions set for the page <b class="aclpage">wiki:syntax</b>',
            $html
        );
    }

    public function testHtmlOffersKnownUsersAndGroups(): void
    {
        $acl = $this->handle(['acl_t' => '__u__', 'acl_w' => 'jane']);
        $html = $this->render($acl->html(...));

        foreach (['@ALL', '@user', 'boss', '@editors', 'jane', 'john.doe'] as $who) {
            $this->assertStringContainsString('value="' . $who . '"', $html);
        }
        $this->assertStringContainsString('<option value="jane" class="acluser" selected="selected">', $html);
        // the free text field stays empty for known users
        $this->assertStringContainsString('<input type="text" name="acl_w" class="edit" value="" />', $html);
    }

    public function testHtmlPreselectsTypeForUnknownWho(): void
    {
        $acl = $this->handle(['acl_t' => '__g__', 'acl_w' => 'newgroup']);
        $html = $this->render($acl->html(...));

        $this->assertStringContainsString('<option value="__g__" class="aclgroup" selected="selected">', $html);
        $this->assertStringContainsString('<input type="text" name="acl_w" class="edit" value="newgroup" />', $html);
    }

    public function testInfoForUserOnPage(): void
    {
        global $auth;
        $auth->users['jane']['grps'] = ['user'];
        $acl = $this->handle(['acl_t' => '__u__', 'acl_w' => 'jane']);
        $html = $this->render($acl->printInfo(...));

        $this->assertStringContainsString(
            'User <b class="acluser">jane</b> currently has the following permissions on page ' .
            '<b class="aclpage">wiki:syntax</b>: <i>Read, Edit</i>.',
            $html
        );
        $this->assertStringContainsString('<legend>Modify Entry</legend>', $html);
        $this->assertStringContainsString('name="cmd[del]"', $html);
        $this->assertStringNotContainsString('Note:', $html);
    }

    public function testInfoForGroupInNamespace(): void
    {
        $acl = $this->handle(['ns' => 'wiki', 'acl_t' => '__g__', 'acl_w' => 'user']);
        $html = $this->render($acl->printInfo(...));

        $this->assertStringContainsString(
            'Members of group <b class="aclgroup">user</b> currently have the following permissions in namespace ' .
            '<b class="aclns">wiki</b>: <i>Read, Edit, Create, Upload</i>.',
            $html
        );
        // no rule for @user on wiki:*, so it is inherited and can be added
        $this->assertStringContainsString('were inherited', $html);
        $this->assertStringContainsString('<legend>Add new Entry</legend>', $html);
        $this->assertStringNotContainsString('name="cmd[del]"', $html);
    }

    public function testInfoForUnknownUserInNamespace(): void
    {
        $acl = $this->handle(['ns' => 'private', 'acl_t' => '__u__', 'acl_w' => 'ghost']);
        $html = $this->render($acl->printInfo(...));

        $this->assertStringContainsString(
            'User <b class="acluser">ghost</b> currently has the following permissions in namespace ' .
            '<b class="aclns">private</b>: <i>Read</i>.',
            $html
        );
    }

    public function testInfoForGroupWithoutPermissions(): void
    {
        file_put_contents($this->aclFile, "wiki:syntax\t@ALL\t0\n", FILE_APPEND);
        $acl = $this->handle(['acl_t' => '@ALL']);
        $html = $this->render($acl->printInfo(...));

        $this->assertStringContainsString(
            'Members of group <b class="aclgroup">ALL</b> currently have the following permissions on page ' .
            '<b class="aclpage">wiki:syntax</b>: <i>None</i>.',
            $html
        );
    }

    public function testInfoForSuperuser(): void
    {
        $acl = $this->handle(['ns' => '*', 'acl_t' => '__u__', 'acl_w' => 'acladmin']);
        $html = $this->render($acl->printInfo(...));

        $this->assertStringContainsString('<i>Read, Edit, Create, Upload, Delete</i>', $html);
        $this->assertStringContainsString('configured as superuser', $html);
    }

    public function testInfoAsksForUserInNamespace(): void
    {
        $acl = $this->handle(['ns' => 'wiki']);
        $html = $this->render($acl->printInfo(...));

        $this->assertStringContainsString('the namespace <b class="aclns">wiki</b>', $html);
    }

    public function testTreeItems(): void
    {
        $acl = $this->handle(['current_ns' => 'wiki']);

        $dir = $acl->makeTreeItem(['id' => 'wiki', 'type' => 'd', 'open' => true, 'level' => 1]);
        $this->assertStringContainsString('alt="−"', $dir);
        $this->assertStringContainsString('class="idx_dir cur">wiki</a>', $dir);

        $closed = $acl->makeTreeItem(['id' => 'a:b', 'type' => 'd', 'open' => false, 'level' => 2]);
        $this->assertStringContainsString('alt="+"', $closed);
        $this->assertStringContainsString('class="idx_dir">b</a>', $closed);

        $page = $acl->makeTreeItem(['id' => 'wiki:syntax', 'type' => 'f', 'open' => false, 'level' => 2]);
        $this->assertStringContainsString('class="wikilink1">syntax</a>', $page);

        $label = $acl->makeTreeItem(['id' => '*', 'type' => 'd', 'open' => true, 'level' => 0, 'label' => '[root]']);
        $this->assertStringContainsString('>[root]</a>', $label);

        $this->assertSame('<li class="level2 closed">', $acl->makeListItem(['level' => 2, 'open' => false]));
        $this->assertSame('<li class="level1 open">', $acl->makeListItem(['level' => 1, 'open' => true]));
    }

    public function testCurrentItemFromPage(): void
    {
        $acl = $this->handle(['current_id' => 'wiki:dokuwiki']);

        $page = $acl->makeTreeItem(['id' => 'wiki:dokuwiki', 'type' => 'f', 'open' => false, 'level' => 2]);
        $this->assertStringContainsString('class="wikilink1 cur"', $page);
        $dir = $acl->makeTreeItem(['id' => 'wiki:dokuwiki', 'type' => 'd', 'open' => false, 'level' => 2]);
        $this->assertStringNotContainsString(' cur"', $dir);
    }

    public function testMakeTreeCombinesPagesAndMedia(): void
    {
        saveWikiText('acltree:page', 'text', 'test');
        saveWikiText('acltree:both:page', 'text', 'test');
        io_saveFile(mediaFN('acltree:both:image.png'), 'png');
        io_saveFile(mediaFN('acltree:mediaonly:image.png'), 'png');

        $acl = $this->handle([]);
        $tree = array_values($acl->makeTree('acltree'));

        $items = array_map(static fn($item) => $item['type'] . ':' . $item['id'], $tree);
        $this->assertContains('d:acltree', $items);
        $this->assertContains('d:acltree:both', $items);
        $this->assertContains('d:acltree:mediaonly', $items);
        $this->assertContains('f:acltree:page', $items);
        // namespaces come before pages, every namespace is listed once
        $this->assertSame(1, count(array_keys($items, 'd:acltree:both')));
        $this->assertLessThan(array_search('f:acltree:page', $items), array_search('d:acltree:mediaonly', $items));
        // media files are not listed
        $this->assertNotContains('f:acltree:both:image.png', $items);
    }

    /**
     * @return array<string, array{array{id: string, type: string}, array{id: string, type: string}, int}>
     */
    public static function provideTreeSort(): array
    {
        return [
            'root first' => [['id' => '', 'type' => 'd'], ['id' => 'a', 'type' => 'd'], -1],
            'root first reversed' => [['id' => 'a', 'type' => 'd'], ['id' => '', 'type' => 'd'], 1],
            'alphabetic' => [['id' => 'a', 'type' => 'f'], ['id' => 'b', 'type' => 'f'], -1],
            'namespace before page' => [['id' => 'z', 'type' => 'd'], ['id' => 'a', 'type' => 'f'], -1],
            'page after namespace' => [['id' => 'a', 'type' => 'f'], ['id' => 'z', 'type' => 'd'], 1],
            'page after deeper level' => [['id' => 'a', 'type' => 'f'], ['id' => 'b:c', 'type' => 'f'], 1],
            'same id namespace first' => [['id' => 'a', 'type' => 'd'], ['id' => 'a', 'type' => 'f'], -1],
            'same id page last' => [['id' => 'a', 'type' => 'f'], ['id' => 'a', 'type' => 'd'], 1],
            'same item' => [['id' => 'a:b', 'type' => 'f'], ['id' => 'a:b', 'type' => 'f'], 0],
            'namespace before its pages' => [['id' => 'a', 'type' => 'd'], ['id' => 'a:b', 'type' => 'f'], -1],
            'parent page after namespace' => [['id' => 'a', 'type' => 'f'], ['id' => 'a:b', 'type' => 'f'], 1],
            'pages of namespace after it' => [['id' => 'a:b', 'type' => 'f'], ['id' => 'a', 'type' => 'd'], 1],
            'parent page last' => [['id' => 'a:b', 'type' => 'f'], ['id' => 'a', 'type' => 'f'], -1],
        ];
    }

    /**
     * @param array{id: string, type: string} $a
     * @param array{id: string, type: string} $b
     */
    #[DataProvider('provideTreeSort')]
    public function testTreeSort(array $a, array $b, int $expected): void
    {
        $acl = new \admin_plugin_acl();
        $this->assertSame($expected, $acl->treeSort($a, $b) <=> 0);
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideCleanedUser(): array
    {
        return [
            'user' => ['Jane', 'jane'],
            'user wildcard' => ['%USER%', '%USER%'],
            'group wildcard' => ['%GROUP%', '%GROUP%'],
        ];
    }

    #[DataProvider('provideCleanedUser')]
    public function testUserIsCleanedExceptWildcards(string $input, string $who): void
    {
        $this->useCleaningAuth();
        $acl = $this->handle(['acl_t' => '__u__', 'acl_w' => $input]);
        $html = $this->render($acl->html(...));

        $this->assertStringContainsString('<input type="hidden" name="acl_w" value="' . $who . '" />', $html);
    }

    public function testUpdateCleansNamesAndKeepsOnlyLeadingHeader(): void
    {
        $this->useCleaningAuth();
        file_put_contents($this->aclFile, "# comment between rules\n", FILE_APPEND);

        $this->handle([
            'cmd' => ['update' => 'Update'],
            'sectok' => getSecurityToken(),
            'acl' => [
                'wiki:*' => ['@ALL' => '1', '@Editors' => '16', 'Jane' => '8x', '%GROUP%' => '2'],
            ],
        ]);

        $this->assertSame(
            self::HEADER .
            "wiki:*\t@ALL\t1\n" .
            "wiki:*\t@Editors\t16\n" .
            "wiki:*\tjane\t8\n" .
            "wiki:*\t%GROUP%\t2\n",
            $this->aclFileContent()
        );
    }

    public function testDeleteIgnoresPermission(): void
    {
        $this->handle([
            'cmd' => ['del' => 'Delete'],
            'sectok' => getSecurityToken(),
            'acl_t' => '__u__',
            'acl_w' => 'jane',
            'acl' => '1',
        ]);

        $this->assertStringNotContainsString("\tjane\t", $this->aclFileContent());
    }

    public function testUpdateIgnoresSelectedUser(): void
    {
        $this->handle([
            'cmd' => ['update' => 'Update'],
            'sectok' => getSecurityToken(),
            'acl_t' => '__u__',
            'acl_w' => 'jane',
            'acl' => ['wiki:syntax' => ['jane' => '1']],
        ]);

        $this->assertSame(self::HEADER . "wiki:syntax\tjane\t1\n", $this->aclFileContent());
    }

    public function testExplorerOpensNamespaceOfCurrentPage(): void
    {
        $acl = $this->handle([]);
        $html = $this->render($acl->html(...));

        $this->assertStringContainsString('<li class="level0 open">', $html);
        $this->assertStringContainsString('>[root]</a>', $html);
        $this->assertStringContainsString('class="wikilink1 cur">syntax</a>', $html);
    }

    /**
     * @return array<string, array{string, string, string}>
     */
    public static function provideExplorerNamespace(): array
    {
        return [
            'root' => ['*', 'class="idx_dir">wiki</a>', '>syntax</a>'],
            'namespace' => ['wiki', 'class="wikilink1">syntax</a>', '>page</a>'],
            'nested namespace' => ['acltree:sub', 'class="wikilink1">page</a>', '>syntax</a>'],
        ];
    }

    #[DataProvider('provideExplorerNamespace')]
    public function testExplorerOpensSelectedNamespace(string $ns, string $shown, string $hidden): void
    {
        saveWikiText('acltree:sub:page', 'text', 'test');
        $acl = $this->handle(['ns' => $ns]);
        $html = $this->render($acl->html(...));

        $this->assertStringContainsString($shown, $html);
        $this->assertStringNotContainsString($hidden, $html);
    }

    public function testTreeItemLinks(): void
    {
        $acl = $this->handle([]);

        $dir = $acl->makeTreeItem(['id' => 'wiki', 'type' => 'd', 'open' => true, 'level' => 1]);
        $this->assertStringContainsString('do=admin&amp;page=acl&amp;ns=wiki&amp;sectok=', $dir);

        $page = $acl->makeTreeItem(['id' => 'wiki:syntax', 'type' => 'f', 'open' => false, 'level' => 2]);
        $this->assertStringContainsString('do=admin&amp;page=acl&amp;id=wiki%3Asyntax&amp;ns=&amp;sectok=', $page);
    }

    public function testMakeTreeKeepsPageAndNamespaceOfSameName(): void
    {
        saveWikiText('acltree:same', 'text', 'test');
        saveWikiText('acltree:same:page', 'text', 'test');
        io_saveFile(mediaFN('acltree:image.png'), 'png');

        $acl = $this->handle([]);
        $items = array_map(
            static fn($item) => $item['type'] . ':' . $item['id'],
            array_values($acl->makeTree('acltree'))
        );

        $this->assertContains('d:acltree:same', $items);
        $this->assertContains('f:acltree:same', $items);
        $this->assertSame([], preg_grep('/image/', $items));
    }

    /**
     * @return array<string, array{string, string}>
     */
    public static function provideExactPermission(): array
    {
        return [
            'delete' => ['editors', 'Read, Edit, Create, Upload, Delete'],
            'create' => ['creators', 'Read, Edit, Create'],
        ];
    }

    #[DataProvider('provideExactPermission')]
    public function testInfoNamesExactPermission(string $group, string $names): void
    {
        file_put_contents($this->aclFile, "wiki:*\t@creators\t4\n", FILE_APPEND);
        $acl = $this->handle(['ns' => 'wiki', 'acl_t' => '__g__', 'acl_w' => $group]);
        $html = $this->render($acl->printInfo(...));

        $this->assertStringContainsString('<i>' . $names . '</i>', $html);
    }

    public function testInitAclConfigSortsAndDeduplicates(): void
    {
        global $conf;
        $conf['manager'] = ' boss, @mgrs ,,boss';
        file_put_contents($this->aclFile, "start\tanna\t1\nwiki:*\tjane\t1\n", FILE_APPEND);

        $acl = $this->handle([]);

        $this->assertSame(['anna' => '1', 'john.doe' => '1'], $acl->acl['start']);
        $specials = self::getInaccessibleProperty($acl, 'specials');
        $this->assertIsArray($specials);
        $this->assertSame(['@ALL', '@mgrs', '@user', 'boss'], array_values($specials));
        $usersgroups = self::getInaccessibleProperty($acl, 'usersgroups');
        $this->assertIsArray($usersgroups);
        $this->assertSame(['@editors', 'anna', 'jane', 'john.doe'], array_values($usersgroups));
    }

    public function testRulesTableRadioButtons(): void
    {
        $acl = $this->handle([]);
        $html = $this->render($acl->html(...));

        $this->assertStringContainsString('<input type="radio" id="pbox', $html);
        // page rules keep a lower permission, but can't get more than edit
        $this->assertMatchesRegularExpression('/name="acl\[start\]\[john\.doe\]" value="0" \/>/', $html);
        $this->assertMatchesRegularExpression(
            '/name="acl\[start\]\[john\.doe\]" value="1" checked="checked" \/>/',
            $html
        );
        $this->assertMatchesRegularExpression('/name="acl\[start\]\[john\.doe\]" value="2" \/>/', $html);
        // namespace rules keep a lower permission and allow everything
        $this->assertMatchesRegularExpression('/name="acl\[\*\]\[@ALL\]" value="1" checked="checked" \/>/', $html);
        $this->assertMatchesRegularExpression('/name="acl\[\*\]\[@ALL\]" value="16" \/>/', $html);
    }

    public function testSelectMarksGroupsAndUsers(): void
    {
        $acl = $this->handle([]);
        $html = $this->render($acl->html(...));

        $this->assertStringContainsString('<option value="@user" class="aclgroup">', $html);
        $this->assertStringContainsString('<option value="boss" class="acluser">', $html);
        $this->assertStringContainsString('<option value="@editors" class="aclgroup">', $html);
        $this->assertStringContainsString('<option value="jane" class="acluser">', $html);
    }

    /**
     * Use an auth backend that lowercases user names like many real backends do
     */
    private function useCleaningAuth(): void
    {
        global $auth;
        $auth = new class extends AuthRecordingPlugin {
            public function cleanUser($user)
            {
                return strtolower($user);
            }
        };
    }
}
