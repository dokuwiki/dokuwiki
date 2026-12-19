<?php

namespace dokuwiki\plugin\usermanager\test;

use admin_plugin_usermanager;
use auth_plugin_authplain;
use dokuwiki\Input\Input;
use dokuwiki\test\mock\AuthRecordingPlugin;
use dokuwiki\test\mock\MessageCollector;
use DokuWikiTest;
use PHPUnit\Framework\Attributes\Group;
use PHPUnit\Framework\Attributes\IgnoreDeprecations;

/**
 * The user manager admin page: listing, filtering, paging, adding, editing and deleting users
 *
 * Runs against authplain with a fresh copy of the test users file. Paths that send mail are not covered.
 * The add form passes a null user id to hsc(), which PHP reports as deprecated.
 */
#[IgnoreDeprecations('^htmlspecialchars\(\): Passing null to parameter #1')]
#[Group('plugin_usermanager')]
#[Group('plugins')]
class AdminTest extends DokuWikiTest
{
    use MessageCollector;

    protected auth_plugin_authplain $authplain;

    public function setUp(): void
    {
        parent::setUp();
        global $auth, $config_cascade;

        copy(DOKU_INC . '_test/conf/users.auth.php', $config_cascade['plainauth.users']['default']);
        $this->authplain = new auth_plugin_authplain();
        $auth = $this->authplain;

        $_SERVER['REMOTE_USER'] = 'admin';
        $this->collectMessages();
    }

    /**
     * Run a request through handle() like the admin page does
     *
     * @param array<string, mixed> $params request parameters, the security token is added
     */
    protected function request(array $params = []): admin_plugin_usermanager
    {
        global $INPUT;
        $_REQUEST = $params + ['sectok' => getSecurityToken()];
        $INPUT = new Input();

        $usermanager = new admin_plugin_usermanager();
        $usermanager->handle();
        return $usermanager;
    }

    protected function html(admin_plugin_usermanager $usermanager): string
    {
        ob_start();
        $usermanager->html();
        return (string)ob_get_clean();
    }

    /**
     * The user as stored in the users file
     *
     * @return array<string, mixed>|false
     */
    protected function storedUser(string $user): array|false
    {
        return (new auth_plugin_authplain())->getUserData($user);
    }

    /**
     * @param array<string, mixed> $fields
     */
    protected function add(array $fields): admin_plugin_usermanager
    {
        return $this->request(['fn' => ['add' => 'Add']] + $fields);
    }

    protected function lang(string $key): string
    {
        $usermanager = new admin_plugin_usermanager();
        return (string)$usermanager->getLang($key);
    }

    public function testDisabledWithoutAuthBackend(): void
    {
        global $auth;
        $auth = null;

        $usermanager = new admin_plugin_usermanager();

        $this->assertSame($this->lang('menu') . ' ' . $this->lang('noauth'), $usermanager->getMenuText('en'));
        $this->assertFalse($usermanager->handle());
        $this->assertFalse($usermanager->isAccessibleByCurrentUser());
        ob_start();
        $this->assertFalse($usermanager->html());
        $this->assertSame($this->lang('badauth'), ob_get_clean());
    }

    public function testDisabledWhenBackendCannotListUsers(): void
    {
        global $auth;
        $auth = new AuthRecordingPlugin(['getUsers' => false]);

        $usermanager = new admin_plugin_usermanager();

        $this->assertSame(
            $this->lang('menu') . ' ' . $this->lang('nosupport'),
            $usermanager->getMenuText('en')
        );
        $this->assertFalse($usermanager->isAccessibleByCurrentUser());
    }

    public function testMenu(): void
    {
        global $conf, $USERINFO;
        // auth_isadmin() caches its result per user name and groups, so use names no other test uses
        $conf['superuser'] = 'dwtestumadmin';
        $USERINFO = ['name' => 'Test', 'mail' => 'test@example.com', 'grps' => ['user']];
        $_SERVER['REMOTE_USER'] = 'dwtestumadmin';
        $usermanager = new admin_plugin_usermanager();

        $this->assertSame($this->lang('menu'), $usermanager->getMenuText('en'));
        $this->assertSame(2, $usermanager->getMenuSort());
        $this->assertTrue($usermanager->isAccessibleByCurrentUser());

        $_SERVER['REMOTE_USER'] = 'dwtestumuser';
        $this->assertFalse($usermanager->isAccessibleByCurrentUser());
    }

    public function testListShowsUsersAndForms(): void
    {
        $html = $this->html($this->request());

        $this->assertStringContainsString(sprintf($this->lang('summary'), 1, 1, 1, 1), $html);
        $this->assertStringContainsString('name="delete[testuser]"', $html);
        $this->assertStringContainsString('<td>Arthur Dent</td><td>arthur@example.com</td>', $html);
        $this->assertStringContainsString('title="' . $this->lang('edit_prompt') . '">testuser</a>', $html);
        $this->assertStringContainsString('name="fn[add]"', $html);
        $this->assertStringContainsString('name="fn[import]"', $html);
        $this->assertStringNotContainsString('name="fn[modify]"', $html);
        $this->assertStringNotContainsString('name="fn[search][clear]"', $html);
    }

    public function testListWithLimitedBackend(): void
    {
        global $auth;
        $auth = new AuthRecordingPlugin(['getUsers' => true]);

        $html = $this->html($this->request());

        $this->assertStringContainsString(sprintf($this->lang('nonefound'), 0), $html);
        $this->assertStringContainsString('name="fn[delete]" id="usrmgr__del" disabled="disabled"', $html);
        $this->assertStringContainsString('name="fn[last]" disabled="disabled"', $html);
        $this->assertStringContainsString('<button type="submit" name="fn[next]" >', $html);
        $this->assertStringNotContainsString('name="fn[add]"', $html);
        $this->assertStringNotContainsString('name="fn[import]"', $html);
    }

    public function testUserNamesAreNotLinkedWithoutUserMod(): void
    {
        global $auth;
        $auth = new class extends auth_plugin_authplain {
            public function __construct()
            {
                parent::__construct();
                $this->cando['modName'] = false;
                $this->cando['modMail'] = false;
                $this->cando['modPass'] = false;
                $this->cando['modGroups'] = false;
                $this->cando['modLogin'] = false;
            }
        };

        $html = $this->html($this->request());

        $this->assertStringContainsString('<td>testuser</td>', $html);
        $this->assertStringNotContainsString($this->lang('edit_prompt'), $html);
    }

    public function testFilterAndClear(): void
    {
        $this->authplain->createUser('ford', 'secret', 'Ford Prefect', 'ford@example.com', ['user', 'hitchhiker']);

        $usermanager = $this->request(['fn' => ['search' => ['new' => '']], 'usergroups' => 'hitchhiker']);
        $html = $this->html($usermanager);

        $this->assertStringContainsString(sprintf($this->lang('summary'), 1, 1, 1, 2), $html);
        $this->assertStringContainsString('name="delete[ford]"', $html);
        $this->assertStringNotContainsString('name="delete[testuser]"', $html);
        $this->assertStringContainsString('name="usergroups" class="edit" value="hitchhiker"', $html);
        $this->assertStringContainsString('<input type="hidden" name="filter[grps]" value="hitchhiker" />', $html);
        $this->assertStringContainsString('name="fn[search][clear]"', $html);
        $this->assertStringContainsString($this->lang('export_filtered'), $html);

        // the filter is passed on with every following request
        $html = $this->html($this->request(['filter' => ['grps' => 'hitchhiker', 'evil' => 'x']]));
        $this->assertStringNotContainsString('name="delete[testuser]"', $html);
        $this->assertStringNotContainsString('filter[evil]', $html);

        $html = $this->html($this->request([
            'fn' => ['search' => ['clear' => '']],
            'filter' => ['grps' => 'hitchhiker'],
        ]));
        $this->assertStringContainsString('name="delete[testuser]"', $html);
        $this->assertStringContainsString('name="delete[ford]"', $html);
    }

    public function testFilterByAllFields(): void
    {
        $this->authplain->createUser('ford', 'secret', 'Ford Prefect', 'ford@example.com', ['user']);

        $html = $this->html($this->request([
            'fn' => ['search' => ['new' => '']],
            'userid' => 'for',
            'username' => 'Prefect',
            'usermail' => 'example',
        ]));

        $this->assertStringContainsString('name="delete[ford]"', $html);
        $this->assertStringNotContainsString('name="delete[testuser]"', $html);
        foreach (['user' => 'for', 'name' => 'Prefect', 'mail' => 'example'] as $key => $value) {
            $this->assertStringContainsString(
                '<input type="hidden" name="filter[' . $key . ']" value="' . $value . '" />',
                $html
            );
        }
    }

    public function testPagination(): void
    {
        for ($i = 1; $i <= 24; $i++) {
            $this->authplain->createUser(sprintf('user%02d', $i), 'secret', "User $i", "user$i@example.com");
        }

        $html = $this->html($this->request());
        $this->assertStringContainsString(sprintf($this->lang('summary'), 1, 20, 25, 25), $html);
        $this->assertStringContainsString('name="fn[start]" disabled="disabled"', $html);
        $this->assertStringContainsString('name="fn[prev]" disabled="disabled"', $html);
        $this->assertStringContainsString('<button type="submit" name="fn[next]" >', $html);

        $usermanager = $this->request(['fn' => ['next' => ''], 'start' => '0']);
        $this->assertSame(20, $usermanager->getStart());
        $html = $this->html($usermanager);
        $this->assertStringContainsString(sprintf($this->lang('summary'), 21, 25, 25, 25), $html);
        $this->assertStringContainsString('name="delete[user24]"', $html);
        $this->assertStringNotContainsString('name="delete[user01]"', $html);
        $this->assertStringContainsString('name="fn[next]" disabled="disabled"', $html);
        $this->assertStringContainsString('name="fn[last]" disabled="disabled"', $html);

        $this->assertSame(0, $this->request(['fn' => ['prev' => ''], 'start' => '20'])->getStart());
        $this->assertSame(0, $this->request(['fn' => ['start' => ''], 'start' => '20'])->getStart());
        $this->assertSame(5, $this->request(['fn' => ['last' => '']])->getStart());
        $this->assertSame(20, $this->request()->getPagesize());

        $usermanager = $this->request();
        $usermanager->setLastdisabled(true);
        $this->assertStringContainsString('name="fn[last]" disabled="disabled"', $this->html($usermanager));
    }

    public function testAddUser(): void
    {
        $this->add([
            'userid' => 'Ford',
            'userpass' => 'towel',
            'userpass2' => 'towel',
            'username' => 'Ford Prefect',
            'usermail' => 'ford@example.com',
            'usergroups' => 'user, Hitch Hiker,user,',
        ]);

        $this->assertSame([$this->lang('add_ok')], $this->messages);
        $this->assertSame(['success'], $this->messageLevels);
        $this->assertSame(
            ['name' => 'Ford Prefect', 'mail' => 'ford@example.com', 'grps' => ['user', 'hitch_hiker']],
            array_diff_key((array)$this->storedUser('ford'), ['pass' => ''])
        );
        $this->assertTrue((new auth_plugin_authplain())->checkPass('ford', 'towel'));
    }

    public function testAddUserWithoutGroupsGetsDefaultGroup(): void
    {
        $this->add([
            'userid' => 'ford',
            'userpass' => 'towel',
            'userpass2' => 'towel',
            'username' => 'Ford Prefect',
            'usermail' => 'ford@example.com',
        ]);

        $this->assertSame(['user'], ((array)$this->storedUser('ford'))['grps']);
    }

    public function testAddUserFailures(): void
    {
        $valid = [
            'userid' => 'ford',
            'userpass' => 'towel',
            'userpass2' => 'towel',
            'username' => 'Ford Prefect',
            'usermail' => 'ford@example.com',
        ];
        $cases = [
            'addUser_error_missing_pass' => ['userpass' => '', 'userpass2' => ''],
            'addUser_error_pass_not_identical' => ['userpass2' => 'towel2'],
            'addUser_error_name_missing' => ['username' => ''],
            'addUser_error_mail_missing' => ['usermail' => ''],
        ];

        foreach ($cases as $error => $change) {
            $this->resetMessages();
            $this->add(array_merge($valid, $change));
            $this->assertContains($this->lang($error), $this->messages, $error);
            $this->assertContains($this->lang('add_fail'), $this->messages, $error);
            $this->assertSame(array_fill(0, count($this->messages), 'error'), $this->messageLevels, $error);
        }
        $this->assertFalse($this->storedUser('ford'));

        $this->resetMessages();
        $this->add(['userid' => 'testuser'] + $valid);
        $this->assertSame(
            [
                (string)$this->authplain->getLang('userexists'),
                $this->lang('add_fail'),
                $this->lang('addUser_error_create_event_failed'),
            ],
            $this->messages
        );
        $this->assertSame('Arthur Dent', ((array)$this->storedUser('testuser'))['name']);
    }

    public function testAddUserFieldsTheBackendCannotStore(): void
    {
        global $auth;
        $auth = new AuthRecordingPlugin([
            'getUsers' => true,
            'addUser' => true,
            'modPass' => false,
            'modName' => false,
            'modMail' => false,
        ]);

        $cases = [
            'addUser_error_modPass_disabled' => ['userpass' => 'towel', 'userpass2' => 'towel'],
            'addUser_error_modName_disabled' => ['username' => 'Ford Prefect'],
            'addUser_error_modMail_disabled' => ['usermail' => 'ford@example.com'],
        ];
        foreach ($cases as $error => $fields) {
            $this->resetMessages();
            $this->add(['userid' => 'ford'] + $fields);
            $this->assertSame([$this->lang('add_fail'), $this->lang($error)], $this->messages, $error);
            $this->assertSame(['error', 'error'], $this->messageLevels, $error);
        }
        $this->assertSame([], $auth->calls);

        $this->resetMessages();
        $this->add(['userid' => 'ford']);
        $this->assertSame([$this->lang('add_ok')], $this->messages);
        $this->assertSame([['create', ['ford', '', '', '']]], $auth->calls);
    }

    public function testAddNeedsTokenCapabilityAndUserId(): void
    {
        $valid = [
            'userid' => 'ford',
            'userpass' => 'towel',
            'userpass2' => 'towel',
            'username' => 'Ford Prefect',
            'usermail' => 'ford@example.com',
        ];

        $this->add(['sectok' => 'wrong'] + $valid);
        $this->add(['userid' => ''] + $valid);
        $this->assertFalse($this->storedUser('ford'));
        $this->assertSame(['Security Token did not match. Possible CSRF attack.'], $this->messages);

        global $auth;
        $auth = new AuthRecordingPlugin(['getUsers' => true, 'addUser' => false]);
        $this->add($valid);
        $this->assertSame([], $auth->calls);
    }

    public function testDeleteUsers(): void
    {
        global $conf;
        $this->authplain->createUser('ford', 'secret', 'Ford Prefect', 'ford@example.com');
        $this->authplain->createUser('zaphod', 'secret', 'Zaphod Beeblebrox', 'zaphod@example.com');
        @unlink($conf['cachedir'] . '/sessionpurge');

        $this->request(['fn' => ['delete' => ''], 'delete' => ['ford' => 'on', 'zaphod' => 'on']]);

        $this->assertSame([str_replace('%d', '2', $this->lang('delete_ok')) . '.'], $this->messages);
        $this->assertSame(['success'], $this->messageLevels);
        $this->assertFalse($this->storedUser('ford'));
        $this->assertFalse($this->storedUser('zaphod'));
        $this->assertNotFalse($this->storedUser('testuser'));
        // all sessions are invalidated
        $this->assertFileExists($conf['cachedir'] . '/sessionpurge');
    }

    public function testDeletePartialFailure(): void
    {
        $this->request(['fn' => ['delete' => ''], 'delete' => ['testuser' => 'on', 'nobody' => 'on']]);

        $this->assertSame(
            [
                str_replace('%d', '1', $this->lang('delete_ok')) . ', ' .
                str_replace('%d', '1', $this->lang('delete_fail')),
            ],
            $this->messages
        );
        $this->assertSame(['error'], $this->messageLevels);
        $this->assertFalse($this->storedUser('testuser'));
    }

    public function testDeleteRefusals(): void
    {
        $_SERVER['REMOTE_USER'] = 'testuser';
        $this->request(['fn' => ['delete' => ''], 'delete' => ['testuser' => 'on']]);
        $this->assertSame([$this->lang('delete_fail_self')], $this->messages);
        $this->assertSame(['error'], $this->messageLevels);

        $_SERVER['REMOTE_USER'] = 'admin';
        $this->resetMessages();
        $this->request(['fn' => ['delete' => '']]);
        $this->request(['fn' => ['delete' => ''], 'delete' => ['testuser' => 'on'], 'sectok' => 'wrong']);
        $this->assertNotFalse($this->storedUser('testuser'));

        global $auth;
        $auth = new AuthRecordingPlugin(['getUsers' => true, 'delUser' => false]);
        $this->request(['fn' => ['delete' => ''], 'delete' => ['testuser' => 'on']]);
        $this->assertSame([], $auth->calls);
    }

    public function testEditShowsFilledForm(): void
    {
        $this->authplain->createUser('ford', 'secret', 'Ford Prefect', 'ford@example.com', ['user', 'crew']);

        $html = $this->html($this->request(['fn' => ['edit' => ['ford' => '1']]]));

        $this->assertStringContainsString('name="fn[modify]"', $html);
        $this->assertStringContainsString('id="scroll__here"', $html);
        $this->assertStringContainsString('<input type="hidden" name="userid_old"  value="ford" />', $html);
        $this->assertMatchesRegularExpression('/id="modify_username" name="username"\s+value="Ford Prefect"/', $html);
        $this->assertMatchesRegularExpression(
            '/id="modify_usermail" name="usermail"\s+value="ford@example.com"/',
            $html
        );
        $this->assertMatchesRegularExpression('/id="modify_usergroups" name="usergroups"\s+value="user,crew"/', $html);
        $this->assertStringContainsString($this->lang('note_notify'), $html);
    }

    public function testEditDisablesFieldsTheBackendCannotChange(): void
    {
        global $auth;
        $auth = new class extends auth_plugin_authplain {
            public function __construct()
            {
                parent::__construct();
                $this->cando['modMail'] = false;
            }
        };

        $html = $this->html($this->request(['fn' => ['edit' => ['testuser' => '1']]]));

        $this->assertStringContainsString('<input type="hidden" name="usermail" value="arthur@example.com" />', $html);
        $this->assertMatchesRegularExpression(
            '/id="modify_usermail" name="usermail"\s+value="arthur@example.com" class="edit disabled" disabled/',
            $html
        );
    }

    public function testEditUnknownUser(): void
    {
        $html = $this->html($this->request(['fn' => ['edit' => ['nobody' => '1']]]));

        $this->assertSame([$this->lang('edit_usermissing')], $this->messages);
        $this->assertSame(['error'], $this->messageLevels);
        $this->assertStringNotContainsString('name="fn[modify]"', $html);
    }

    public function testModifyUser(): void
    {
        global $conf;
        @unlink($conf['cachedir'] . '/sessionpurge');

        $this->request([
            'fn' => ['modify' => ''],
            'userid_old' => 'testuser',
            'userid' => 'testuser',
            'username' => 'Arthur Philip Dent',
            'usermail' => 'arthur@earth.example.com',
            'usergroups' => 'user,earthling',
            'userpass' => 'tea',
            'userpass2' => 'tea',
        ]);

        $this->assertSame([$this->lang('update_ok')], $this->messages);
        $this->assertSame(['success'], $this->messageLevels);
        $this->assertSame(
            ['name' => 'Arthur Philip Dent', 'mail' => 'arthur@earth.example.com', 'grps' => ['user', 'earthling']],
            array_diff_key((array)$this->storedUser('testuser'), ['pass' => ''])
        );
        $this->assertTrue((new auth_plugin_authplain())->checkPass('testuser', 'tea'));
        $this->assertFileExists($conf['cachedir'] . '/sessionpurge');
    }

    public function testModifyRenamesUser(): void
    {
        $this->request([
            'fn' => ['modify' => ''],
            'userid_old' => 'testuser',
            'userid' => 'arthur',
            'username' => 'Arthur Dent',
            'usermail' => 'arthur@example.com',
        ]);

        $this->assertFalse($this->storedUser('testuser'));
        $this->assertSame('Arthur Dent', ((array)$this->storedUser('arthur'))['name']);
        $this->assertTrue((new auth_plugin_authplain())->checkPass('arthur', 'testpass'));
    }

    public function testModifyToExistingNameAppliesOtherChanges(): void
    {
        $this->authplain->createUser('ford', 'secret', 'Ford Prefect', 'ford@example.com');

        $html = $this->html($this->request([
            'fn' => ['modify' => ''],
            'userid_old' => 'testuser',
            'userid' => 'ford',
            'username' => 'Arthur Philip Dent',
            'usermail' => 'arthur@example.com',
        ]));

        $this->assertSame([sprintf($this->lang('update_exists'), 'ford'), $this->lang('update_ok')], $this->messages);
        $this->assertSame(['error', 'success'], $this->messageLevels);
        $this->assertSame('Arthur Philip Dent', ((array)$this->storedUser('testuser'))['name']);
        $this->assertSame('Ford Prefect', ((array)$this->storedUser('ford'))['name']);
        // the edit form is shown again for the old user
        $this->assertStringContainsString('<input type="hidden" name="userid_old"  value="testuser" />', $html);
    }

    public function testModifyWithMismatchedPasswordsChangesNothing(): void
    {
        global $lang;
        $this->request([
            'fn' => ['modify' => ''],
            'userid_old' => 'testuser',
            'userid' => 'testuser',
            'username' => 'Somebody Else',
            'userpass' => 'tea',
            'userpass2' => 'coffee',
        ]);

        $this->assertSame([$lang['regbadpass']], $this->messages);
        $this->assertSame(['error'], $this->messageLevels);
        $this->assertSame('Arthur Dent', ((array)$this->storedUser('testuser'))['name']);
        $this->assertTrue((new auth_plugin_authplain())->checkPass('testuser', 'testpass'));
    }

    public function testModifyWithoutChangesStillSucceeds(): void
    {
        global $auth;
        $auth = new AuthRecordingPlugin(['getUsers' => true, 'modName' => true, 'modMail' => true]);

        $this->request([
            'fn' => ['modify' => ''],
            'userid_old' => 'jane',
            'userid' => 'jane',
            'username' => 'Jane Doe',
            'usermail' => 'jane@example.com',
        ]);

        $this->assertSame([['modify', ['jane', []]]], $auth->calls);
    }

    public function testModifyFailureAndRefusals(): void
    {
        global $auth;
        $recording = new AuthRecordingPlugin(['getUsers' => true, 'modName' => true]);
        $recording->modResult = false;
        $auth = $recording;
        $modify = ['fn' => ['modify' => ''], 'userid_old' => 'jane', 'userid' => 'jane', 'username' => 'Jane Roe'];

        $this->request($modify);
        $this->assertSame([$this->lang('update_fail')], $this->messages);
        $this->assertSame(['error'], $this->messageLevels);

        // renaming without modLogin
        $this->resetMessages();
        $this->request(['userid' => 'janet'] + $modify);
        $this->assertSame([$this->lang('update_fail')], $this->messages);
        $this->assertSame(['error'], $this->messageLevels);

        $this->request(['sectok' => 'wrong'] + $modify);
        $this->request(['userid' => ''] + $modify);
        $this->assertCount(1, $recording->calls);

        $auth = new AuthRecordingPlugin(['getUsers' => true]);
        $this->request($modify);
        $this->assertSame([], $auth->calls);
    }

    public function testExportFiltered(): void
    {
        $this->authplain->createUser('ford', 'secret', 'Ford Prefect', 'ford@example.com', ['user', 'crew']);

        ob_start();
        $this->request(['fn' => ['export' => ''], 'filter' => ['grps' => 'crew']]);
        $csv = ob_get_clean();

        $this->assertSame(
            "User,\"Real Name\",Email,Groups\nford,\"Ford Prefect\",ford@example.com,\"user,crew\"\n",
            $csv
        );
    }

    public function testAddFormMarksRequiredFields(): void
    {
        $html = $this->html($this->request());

        $fields = [
            'userid' => true,
            'userpass' => false,
            'userpass2' => false,
            'username' => true,
            'usermail' => true,
            'usergroups' => false,
        ];
        foreach ($fields as $field => $required) {
            $this->assertMatchesRegularExpression('/<input [^>]*id="add_' . $field . '"[^>]*>/', $html, $field);
            preg_match('/<input [^>]*id="add_' . $field . '"[^>]*>/', $html, $match);
            $this->assertSame($required, str_contains($match[0] ?? '', 'required="required"'), $field);
        }
    }

    /**
     * A row of the user form as htmlInputField() prints it.
     */
    private function formRow(
        string $id,
        string $name,
        string $label,
        string $type,
        string $value,
        string $extra
    ): string {
        return str_repeat(' ', 10) . '<tr ><td><label for="' . $id . '" >' . $label . ': </label></td><td>'
            . '<input type="' . $type . '" id="' . $id . '" name="' . $name . '"' . "\n" . str_repeat(' ', 18)
            . 'value="' . $value . '" class="edit" ' . $extra . ' /></td></tr>';
    }

    /**
     * The hidden fields of the forms for the filter of testListHtml().
     */
    private function filterFields(): string
    {
        return '<input type="hidden" name="start" value="0" /><input type="hidden" name="filter[user]" value="o" />'
            . '<input type="hidden" name="filter[grps]" value="user" />';
    }

    public function testListHtml(): void
    {
        global $lang, $ID;
        $ID = 'start';
        $this->authplain->createUser('ford', 'secret', 'Ford <Prefect>', 'ford@example.com', ['user', 'crew']);
        $html = $this->html($this->request(['filter' => ['user' => 'o', 'grps' => 'user']]));
        $sectok = getSecurityToken();

        $this->assertStringContainsString(
            '<div id="user__manager"><div class="level2"><p>' . sprintf($this->lang('summary'), 1, 1, 1, 2) . '</p>'
            . '<form action="' . wl() . '" method="post"><div class="no"><input type="hidden" name="sectok" value="'
            . $sectok . '" /></div>' . "\n"
            . '<div class="table"><table class="inline"><thead><tr><th>&#160;</th><th>' . $this->lang('user_id')
            . '</th>'
            . '<th>' . $this->lang('user_name') . '</th><th>' . $this->lang('user_mail') . '</th><th>'
            . $this->lang('user_groups') . '</th></tr>'
            . '<tr><td class="rightalign"><input type="image" src="' . DOKU_BASE
            . 'lib/plugins/usermanager/images/search.png"'
            . ' name="fn[search][new]" title="' . $this->lang('search_prompt') . '" alt="' . $this->lang('search')
            . '" class="button" /></td>'
            . '<td><input type="text" name="userid" class="edit" value="o" /></td>'
            . '<td><input type="text" name="username" class="edit" value="" /></td>'
            . '<td><input type="text" name="usermail" class="edit" value="" /></td>'
            . '<td><input type="text" name="usergroups" class="edit" value="user" /></td></tr></thead>'
            . '<tbody><tr class="user_info"><td class="centeralign"><input type="checkbox" name="delete[ford]"  /></td>'
            . '<td><a href="'
            . wl('', ['fn[edit][ford]' => 1, 'do' => 'admin', 'page' => 'usermanager', 'sectok' => $sectok]) . '"'
            . ' title="' . $this->lang('edit_prompt') . '">ford</a></td>'
            . '<td>Ford &lt;Prefect&gt;</td><td>ford@example.com</td><td>user, crew</td></tr></tbody>'
            . '<tbody><tr><td colspan="5" class="centeralign"><span class="medialeft">'
            . '<button type="submit" name="fn[delete]" id="usrmgr__del" >' . $this->lang('delete_selected')
            . '</button></span>'
            . '<span class="mediaright"><button type="submit" name="fn[start]" disabled="disabled">'
            . $this->lang('start') . '</button>'
            . '<button type="submit" name="fn[prev]" disabled="disabled">' . $this->lang('prev') . '</button>'
            . '<button type="submit" name="fn[next]" disabled="disabled">' . $this->lang('next') . '</button>'
            . '<button type="submit" name="fn[last]" disabled="disabled">' . $this->lang('last') . '</button></span>'
            . '<button type="submit" name="fn[search][clear]">' . $this->lang('clear') . '</button>'
            . '<button type="submit" name="fn[export]">' . $this->lang('export_filtered') . '</button>'
            . '<input type="hidden" name="do"    value="admin" /><input type="hidden" name="page"  '
            . 'value="usermanager" />'
            . $this->filterFields() . '</td></tr></tbody></table></div></form></div>',
            $html
        );

        $this->assertStringContainsString(
            '<div class="table"><table class="inline"><thead><tr><th>' . $this->lang('field') . '</th><th>'
                . $this->lang('value') . '</th></tr></thead><tbody>'
            . $this->formRow('add_userid', 'userid', $this->lang('user_id'), 'text', '', ' required="required"')
            . $this->formRow(
                'add_userpass',
                'userpass',
                $this->lang('user_pass'),
                'password',
                '',
                'autocomplete="off" '
            )
            . $this->formRow('add_userpass2', 'userpass2', $lang['passchk'], 'password', '', 'autocomplete="off" ')
            . $this->formRow('add_username', 'username', $this->lang('user_name'), 'text', '', ' required="required"')
            . $this->formRow('add_usermail', 'usermail', $this->lang('user_mail'), 'email', '', ' required="required"')
            . $this->formRow('add_usergroups', 'usergroups', $this->lang('user_groups'), 'text', '', ' ')
            . '<tr><td><label for="add_usernotify" >' . $this->lang('user_notify') . ': </label></td>' . "\n"
            . str_repeat(' ', 17) . '<td><input type="checkbox" id="add_usernotify" name="usernotify" value="1" />'
            . "\n"
            . str_repeat(' ', 17) . '</td></tr></tbody><tbody><tr><td colspan="2">'
            . '<input type="hidden" name="do"    value="admin" /><input type="hidden" name="page"  '
            . 'value="usermanager" />'
            . $this->filterFields() . '<button type="submit" name="fn[add]">' . $this->lang('add')
            . '</button></td></tr></tbody></table>'
            // the span of the notes is not closed
            . '<ul class="notes"><li><span class="li">' . sprintf($this->lang('note_group'), 'user') . '</li>'
            . '<li><span class="li">' . $this->lang('note_pass') . '</li></ul></div></form>',
            $html
        );
        $this->assertStringContainsString(
            '<form action="' . wl() . '" method="post" enctype="multipart/form-data"><div class="no">'
            . '<input type="hidden" name="sectok" value="' . $sectok . '" /></div>' . "\n"
            . '<label>' . $this->lang('import_userlistcsv') . '<input type="file" name="import" /></label>'
            . '<button type="submit" name="fn[import]">' . $this->lang('import') . '</button>'
            . '<input type="hidden" name="do"    value="admin" /><input type="hidden" name="page"  '
            . 'value="usermanager" />'
            . $this->filterFields() . '</form></div></div>',
            $html
        );
        $this->assertStringNotContainsString('import_failures', $html);
        $this->assertStringNotContainsString('class="edit_user"', $html);
    }

    public function testEditFormHtml(): void
    {
        $this->authplain->createUser('ford', 'secret', 'Ford <Prefect>', 'ford@example.com', ['user', 'crew']);
        $html = $this->html($this->request(['fn' => ['edit' => ['ford' => '1']]]));

        $this->assertStringContainsString('</div><div class="edit_user">' . "\n"
            . '<h2 class="sectionedit1" id="add_user">', $html);
        $this->assertStringContainsString(
            '<div class="edit_user" id="scroll__here">' . (new admin_plugin_usermanager())->locale_xhtml('edit')
                . '<div class="level2">',
            $html
        );
        $this->assertStringContainsString(
            $this->formRow('modify_userid', 'userid', $this->lang('user_id'), 'text', 'ford', ' required="required"')
            . $this->formRow(
                'modify_userpass',
                'userpass',
                $this->lang('user_pass'),
                'password',
                '',
                'autocomplete="off" '
            ),
            $html
        );
        $this->assertStringContainsString(
            $this->formRow(
                'modify_username',
                'username',
                $this->lang('user_name'),
                'text',
                'Ford &lt;Prefect&gt;',
                ' required="required"'
            )
            . $this->formRow(
                'modify_usermail',
                'usermail',
                $this->lang('user_mail'),
                'email',
                'ford@example.com',
                ' required="required"'
            )
            . $this->formRow('modify_usergroups', 'usergroups', $this->lang('user_groups'), 'text', 'user,crew', ' '),
            $html
        );
        $this->assertStringContainsString(
            '<input type="hidden" name="page"  value="usermanager" /><input type="hidden" name="userid_old"  '
                . 'value="ford" />'
            . '<input type="hidden" name="start" value="0" /><button type="submit" name="fn[modify]">'
            . $this->lang('modify') . '</button>'
            . '</td></tr></tbody></table><ul class="notes"><li><span class="li">' . $this->lang('note_notify')
            . '</li></ul></div></form>',
            $html
        );
    }

    public function testDisabledFieldsHtml(): void
    {
        global $auth;
        $auth = new AuthRecordingPlugin(['getUsers' => true, 'UserMod' => true, 'modName' => true]);
        $auth->users['jane']['grps'] = ['user', 'crew'];
        $html = $this->html($this->request(['fn' => ['edit' => ['jane' => '1']]]));

        $this->assertStringContainsString(
            str_repeat(' ', 10) . '<tr  class="disabled"><td><label for="modify_userid" >' . $this->lang('user_id')
                . ': </label></td><td>'
            . '<input type="hidden" name="userid" value="jane" />'
            . '<input type="text" id="modify_userid" name="userid"' . "\n" . str_repeat(' ', 18)
            . 'value="jane" class="edit disabled" disabled="disabled" /></td></tr>',
            $html
        );
        $this->assertStringContainsString('<input type="password" id="modify_userpass" name="userpass"' . "\n"
            . str_repeat(' ', 18)
            . 'value="" class="edit disabled" disabled="disabled" />', $html);
        $this->assertStringContainsString('<input type="hidden" name="usergroups" value="user,crew" />', $html);
        // without password changes there is no notification and no note
        $this->assertStringNotContainsString('modify_usernotify', $html);
        $this->assertStringNotContainsString('class="notes"', $html);
    }

    public function testImportFailuresHtml(): void
    {
        global $ID;
        $ID = 'start';
        $failures = [];
        for ($line = 1; $line <= 10; $line++) {
            $failures[$line] = ['error' => "error $line", 'user' => ["u$line", 'pass', "Name <$line>", "m$line",
                'g1,g2']];
        }
        $_SESSION['import_failures'] = $failures;
        try {
            $html = $this->html($this->request());
        } finally {
            unset($_SESSION['import_failures']);
        }

        $this->assertStringContainsString(
            '<div class="level3 import_failures"><h3>' . $this->lang('import_header')
                . '</h3><table class="import_failures"><thead><tr>'
            . '<th class="line">' . $this->lang('line') . '</th><th class="error">' . $this->lang('error') . '</th>'
            . '<th class="userid">' . $this->lang('user_id') . '</th><th class="username">' . $this->lang('user_name')
            . '</th>'
            . '<th class="usermail">' . $this->lang('user_mail') . '</th><th class="usergroups">'
            . $this->lang('user_groups') . '</th>'
            . '</tr></thead><tbody><tr><td class="lineno"> 01 </td><td class="error">error 1 </td><td class="field '
            . 'userid"> u1 </td>'
            . '<td class="field username"> Name &lt;1&gt; </td><td class="field usermail"> m1 </td><td class="field '
            . 'usergroups"> g1,g2 </td></tr>',
            $html
        );
        $this->assertStringContainsString(
            '<td class="lineno"> 10 </td><td class="error">error 10 </td>',
            $html
        );
        $this->assertStringEndsWith(
            '</tbody></table><p><a href="' . wl('', ['do' => 'admin', 'page' => 'usermanager', 'fn[importfails]' => 1])
                . '">'
            . $this->lang('import_downloadfailures') . '</a></p></div></div>',
            $html
        );
    }
}
