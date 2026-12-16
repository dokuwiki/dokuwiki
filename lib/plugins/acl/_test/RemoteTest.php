<?php

namespace dokuwiki\plugin\acl\test;

use dokuwiki\Remote\AccessDeniedException;
use dokuwiki\Remote\Api;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Group;

/**
 * Remote API of the ACL plugin
 */
#[Group('plugin_acl')]
#[Group('plugins')]
class RemoteTest extends AclTestCase
{
    protected Api $remote;

    public function setUp(): void
    {
        parent::setUp();
        global $conf;
        $conf['remote'] = 1;
        $conf['remoteuser'] = '';
        $this->remote = new Api();
    }

    public function testListAcls(): void
    {
        global $AUTH_ACL;
        // like auth_setup() at the start of a request
        $AUTH_ACL = auth_loadACL();

        $this->assertSame(
            [
                '*' => ['@ALL' => '1', '@user' => '8'],
                'start' => ['john.doe' => '1'],
                'wiki:*' => ['@editors' => '16'],
                'wiki:syntax' => ['jane' => '2'],
            ],
            $this->remote->call('plugin.acl.listAcls')
        );
    }

    public function testAddAcl(): void
    {
        $this->assertTrue($this->remote->call('plugin.acl.addAcl', ['ns:*', '@web team', 4]));
        $this->assertTrue($this->remote->call('plugin.acl.addAcl', ['ns:page', 'jane', 8]));

        $this->assertStringEndsWith(
            "ns:*\t@web%20team\t4\nns:page\tjane\t2\n",
            $this->aclFileContent()
        );
    }

    public function testDelAcl(): void
    {
        $this->assertTrue($this->remote->call('plugin.acl.delAcl', ['wiki:*', '@editors']));

        $this->assertSame(
            self::HEADER . str_replace("wiki:*\t@editors\t16\n", '', self::RULES),
            $this->aclFileContent()
        );
    }

    /**
     * @return array<string, array{string, list<string|int>}>
     */
    public static function provideCalls(): array
    {
        return [
            'listAcls' => ['plugin.acl.listAcls', []],
            'addAcl' => ['plugin.acl.addAcl', ['*', '@ALL', 16]],
            'delAcl' => ['plugin.acl.delAcl', ['*', '@ALL']],
        ];
    }

    /**
     * @param list<string|int> $args
     */
    #[DataProvider('provideCalls')]
    public function testCallsNeedSuperuser(string $method, array $args): void
    {
        global $conf;
        // managers are not enough
        $conf['manager'] = 'jane';
        $_SERVER['REMOTE_USER'] = 'jane';

        try {
            $this->remote->call($method, $args);
            $this->fail('AccessDeniedException expected');
        } catch (AccessDeniedException $e) {
            $this->assertSame(114, $e->getCode());
        }
        $this->assertSame(self::HEADER . self::RULES, $this->aclFileContent());
    }
}
