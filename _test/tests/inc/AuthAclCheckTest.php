<?php

use dokuwiki\Extension\Event;
use dokuwiki\test\mock\AuthRecordingPlugin;
use dokuwiki\test\mock\MessageCollector;

/**
 * Permission checks, membership and helpers in inc/auth.php not covered by the older auth_* tests
 */
class AuthAclCheckTest extends DokuWikiTest
{
    use MessageCollector;

    public function setUp(): void
    {
        parent::setUp();
        global $auth, $conf, $AUTH_ACL;

        $auth = new AuthRecordingPlugin();
        $conf['useacl'] = 1;
        $conf['superuser'] = '@admin';
        $conf['manager'] = '@managers';
        $AUTH_ACL = [];
        $this->collectMessages();
    }

    public function testEverythingAllowedWithoutAcl(): void
    {
        global $conf, $AUTH_ACL;
        $conf['useacl'] = 0;
        $AUTH_ACL = ["*\t@ALL\t0"];

        $this->assertSame(AUTH_UPLOAD, auth_aclcheck('page', '', []));
        $this->assertSame(AUTH_UPLOAD, auth_quickaclcheck('page'));
    }

    public function testNothingAllowedWithoutAuthBackend(): void
    {
        global $auth, $AUTH_ACL;
        $AUTH_ACL = ["*\t@ALL\t8"];
        $auth = null;

        $this->assertSame(AUTH_NONE, auth_aclcheck('page', 'admin', ['admin']));
    }

    public function testNothingAllowedWithoutLoadedAcl(): void
    {
        global $AUTH_ACL;
        $AUTH_ACL = null;

        $this->assertSame(AUTH_NONE, auth_aclcheck('page', 'jane', ['user']));
    }

    public function testNothingAllowedWithoutMatchingRule(): void
    {
        global $AUTH_ACL;
        $AUTH_ACL = ["ns:*\t@ALL\t8"];

        $this->assertSame(AUTH_NONE, auth_aclcheck('other:page', 'jane', ['user']));
        $this->assertSame(['No ACL setup yet! Denying access to everyone.'], $this->messages);
    }

    public function testRulesCannotGrantAdmin(): void
    {
        global $AUTH_ACL;
        $AUTH_ACL = [
            "*\t@ALL\t255",
            "page\t@ALL\t255",
        ];

        $this->assertSame(AUTH_DELETE, auth_aclcheck('page', '', []));
        $this->assertSame(AUTH_DELETE, auth_aclcheck('ns:page', '', []));
    }

    public function testCommentsInRulesAreIgnored(): void
    {
        global $AUTH_ACL;
        $AUTH_ACL = [
            "*\t@ALL\t1 # read only",
            "page\t@ALL\t2\t#\t16",
        ];

        $this->assertSame(AUTH_READ, auth_aclcheck('other', '', []));
        $this->assertSame(AUTH_EDIT, auth_aclcheck('page', '', []));
    }

    public function testMostSpecificRuleWinsAndGroupsAddUp(): void
    {
        global $AUTH_ACL;
        $AUTH_ACL = [
            "*\t@ALL\t1",
            "a:*\t@ALL\t0",
            "a:*\t@user\t2",
            "a:*\t@editor\t8",
            "a:b:*\tjane\t4",
            "a:b:page\t@ALL\t0",
            "a:b:page\t@user\t1",
        ];

        // exact page rule, highest of the matching groups
        $this->assertSame(AUTH_READ, auth_aclcheck('a:b:page', 'jane', ['user']));
        $this->assertSame(AUTH_NONE, auth_aclcheck('a:b:page', 'john', ['editor']));
        // namespace rules are only used when no page rule matches the user
        $this->assertSame(AUTH_CREATE, auth_aclcheck('a:b:other', 'jane', ['user', 'editor']));
        // a parent namespace is checked when the closer one does not match the user
        $this->assertSame(AUTH_UPLOAD, auth_aclcheck('a:b:other', 'john', ['user', 'editor']));
        $this->assertSame(AUTH_NONE, auth_aclcheck('a:b:other', '', []));
        $this->assertSame(AUTH_READ, auth_aclcheck('c:page', '', []));
        // a namespace rule does not apply to the namespace's start page outside it
        $this->assertSame(AUTH_READ, auth_aclcheck('a', 'jane', ['user']));
    }

    public function testRulesForEncodedNames(): void
    {
        global $AUTH_ACL;
        $AUTH_ACL = [
            "*\t@ALL\t0",
            "*\t" . auth_nameencode('john.doe') . "\t2",
            "*\t@" . auth_nameencode('web team') . "\t8",
        ];

        $this->assertSame('john%2edoe', auth_nameencode('john.doe'));
        $this->assertSame(AUTH_EDIT, auth_aclcheck('page', 'john.doe', []));
        $this->assertSame(AUTH_NONE, auth_aclcheck('page', 'johnxdoe', []));
        $this->assertSame(AUTH_UPLOAD, auth_aclcheck('page', 'jane', ['web team']));
    }

    public function testAdminsGetAdminRightsRegardlessOfRules(): void
    {
        global $AUTH_ACL;
        $AUTH_ACL = ["*\t@ALL\t0"];

        $this->assertSame(AUTH_ADMIN, auth_aclcheck('page', 'jane', ['admin']));
        // managers are not admins
        $this->assertSame(AUTH_NONE, auth_aclcheck('page', 'jane', ['managers']));
        // groups may be null
        $this->assertSame(AUTH_NONE, auth_aclcheck('page', 'jane', null));
    }

    public function testAclCheckEventCanOverrideResult(): void
    {
        global $AUTH_ACL, $EVENT_HANDLER;
        $AUTH_ACL = ["*\t@ALL\t0"];
        $EVENT_HANDLER->register_hook('AUTH_ACL_CHECK', 'BEFORE', null, function (Event $event) {
            $this->assertSame(['id' => 'page', 'user' => 'jane', 'groups' => ['user']], $event->data);
            $event->preventDefault();
            $event->result = AUTH_EDIT;
        });

        $this->assertSame(AUTH_EDIT, auth_aclcheck('page', 'jane', ['user']));
    }

    public function testQuickAclCheckUsesCurrentUser(): void
    {
        global $AUTH_ACL, $USERINFO;
        $AUTH_ACL = [
            "*\t@ALL\t0",
            "*\t@user\t1",
            "*\tjane\t2",
        ];

        unset($_SERVER['REMOTE_USER']);
        $USERINFO = null;
        $this->assertSame(AUTH_NONE, auth_quickaclcheck('page'));

        $_SERVER['REMOTE_USER'] = 'john';
        $USERINFO = ['grps' => ['user']];
        $this->assertSame(AUTH_READ, auth_quickaclcheck('page'));

        $_SERVER['REMOTE_USER'] = 'jane';
        $this->assertSame(AUTH_EDIT, auth_quickaclcheck('page'));
    }

    public function testIsMember(): void
    {
        $this->assertTrue(auth_isMember('john, jane', 'jane', []));
        $this->assertTrue(auth_isMember('@ALL', 'anyone', []));
        $this->assertTrue(auth_isMember(',, @user ,', 'jane', ['user']));
        $this->assertFalse(auth_isMember('@jane', 'jane', []));
        $this->assertFalse(auth_isMember('user', 'jane', ['user']));
        $this->assertFalse(auth_isMember('', 'jane', ['user']));
        $this->assertFalse(auth_isMember('Jane', 'jane', []));
    }

    public function testIsMemberWithoutAuthBackend(): void
    {
        global $auth;
        $auth = null;

        $this->assertFalse(auth_isMember('@ALL', 'jane', []));
    }

    public function testIsManagerWithoutAuthBackendOrUser(): void
    {
        global $auth;
        unset($_SERVER['REMOTE_USER']);
        $this->assertFalse(auth_ismanager(null, ['admin'], false, true));

        $auth = null;
        $this->assertFalse(auth_ismanager('jane', ['admin'], false, true));
    }

    public function testIsManagerLooksUpGroupsOfOtherUsers(): void
    {
        global $auth, $USERINFO;
        $auth->users['boss'] = ['pass' => 'x', 'name' => 'Boss', 'mail' => 'b@example.com', 'grps' => ['managers']];
        $_SERVER['REMOTE_USER'] = 'jane';
        $USERINFO = ['grps' => ['admin']];

        // current user: groups from $USERINFO
        $this->assertTrue(auth_isadmin(null, null, true));
        $this->assertTrue(auth_isadmin('jane', null, true));
        // other users: groups from the backend
        $this->assertTrue(auth_ismanager('boss', null, false, true));
        $this->assertFalse(auth_isadmin('boss', null, true));
        $this->assertFalse(auth_ismanager('ghost', null, false, true));
    }

    public function testIsManagerCachesResult(): void
    {
        global $conf;
        $conf['manager'] = 'cacheduser';
        $this->assertTrue(auth_ismanager('cacheduser', [], false, true));

        $conf['manager'] = '';
        $this->assertTrue(auth_ismanager('cacheduser', []));
        $this->assertFalse(auth_ismanager('cacheduser', [], false, true));
    }

    public function testPasswordGenerator(): void
    {
        $passwords = [];
        for ($i = 0; $i < 20; $i++) {
            $password = auth_pwgen('jane');
            $this->assertMatchesRegularExpression(
                '/^([bcdfghjklmnprstvwz][aeiou][bcdfghjklmnprstvwzaeiou]){3}[!$%&?+*~#\-_:.;,][1-9]\d$/',
                $password
            );
            $passwords[] = $password;
        }
        $this->assertGreaterThan(1, count(array_unique($passwords)));
    }

    public function testPasswordGeneratorEvent(): void
    {
        global $EVENT_HANDLER;
        $EVENT_HANDLER->register_hook('AUTH_PASSWORD_GENERATE', 'BEFORE', null, function (Event $event) {
            /** @var array{foruser: string, password: string} $data */
            $data = &$event->data;
            $this->assertSame('jane', $data['foruser']);
            $data['password'] = 'fromplugin';
            $event->preventDefault();
        });

        $this->assertSame('fromplugin', auth_pwgen('jane'));
    }

    public function testCryptPassword(): void
    {
        global $conf;

        // @phpstan-ignore argument.type (null is documented to create an unusable hash)
        $this->assertSame(DOKU_UNUSABLE_PASSWORD, auth_cryptPassword(null));
        $this->assertFalse(auth_verifyPassword('', DOKU_UNUSABLE_PASSWORD));

        $conf['passcrypt'] = 'smd5';
        $hash = auth_cryptPassword('secret');
        $this->assertStringStartsWith('$1$', $hash);
        $this->assertTrue(auth_verifyPassword('secret', $hash));
        $this->assertFalse(auth_verifyPassword('wrong', $hash));

        $this->assertFalse(auth_cryptPassword('secret', 'nosuchmethod'));
        $this->assertSame(['Unsupported crypt method nosuchmethod'], $this->messages);
    }

    public function testLoadAclWithoutFile(): void
    {
        global $config_cascade;
        $config_cascade['acl']['default'] = '/does/not/exist';

        $this->assertSame([], auth_loadACL());
    }

    public function testLoadAclSkipsCommentsAndWildcardsForAnonymous(): void
    {
        global $config_cascade, $USERINFO;
        $file = DOKU_TMP_DATA . 'acl-wildcards.php';
        file_put_contents(
            $file,
            "# comment\n\n  \t\n*\t@ALL\t1\nusers:%USER%\t%USER%\t2\ngroups:%GROUP%\t%GROUP%\t2\n"
        );
        $config_cascade['acl']['default'] = $file;
        unset($_SERVER['REMOTE_USER']);
        $USERINFO = null;

        $this->assertSame(["*\t@ALL\t1"], auth_loadACL());
    }
}
