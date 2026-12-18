<?php

namespace dokuwiki\plugin\acl\test;

use dokuwiki\Extension\Event;
use PHPUnit\Framework\Attributes\Group;

/**
 * AJAX handler of the ACL manager
 */
#[Group('plugin_acl')]
#[Group('plugins')]
class ActionTest extends AclTestCase
{
    /** @var Event the event of the last AJAX call */
    protected Event $event;

    /**
     * Send an AJAX call to the handler and return its output
     *
     * @param array<string, mixed> $request
     */
    protected function ajax(array $request, string $call = 'plugin_acl'): string
    {
        $this->request($request);
        $this->event = new Event('AJAX_CALL_UNKNOWN', $call);
        $action = new \action_plugin_acl();
        return $this->render(fn() => $action->handleAjaxCallAcl($this->event, null));
    }

    public function testRegistersAjaxHandler(): void
    {
        global $EVENT_HANDLER;
        $action = new \action_plugin_acl();
        $action->register($EVENT_HANDLER);

        $this->assertTrue($EVENT_HANDLER->hasHandlerForEvent('AJAX_CALL_UNKNOWN'));
    }

    public function testIgnoresOtherCalls(): void
    {
        $output = $this->ajax(['ajax' => 'info', 'sectok' => getSecurityToken()], 'other');

        $this->assertSame('', $output);
        $this->assertTrue($this->event->mayPropagate());
        $this->assertTrue($this->event->mayRunDefault());
    }

    public function testDeniesNonAdmins(): void
    {
        $_SERVER['REMOTE_USER'] = 'jane';

        $output = $this->ajax(['ajax' => 'info', 'sectok' => getSecurityToken()]);

        $this->assertSame('for admins only', $output);
        $this->assertFalse($this->event->mayPropagate());
        $this->assertFalse($this->event->mayRunDefault());
    }

    public function testNeedsSecurityToken(): void
    {
        $this->assertSame('CRSF Attack', $this->ajax(['ajax' => 'info', 'sectok' => 'invalid']));
    }

    public function testInfo(): void
    {
        $output = $this->ajax([
            'ajax' => 'info',
            'sectok' => getSecurityToken(),
            'id' => 'wiki:syntax',
            'acl_t' => '__u__',
            'acl_w' => 'jane',
        ]);

        $this->assertStringContainsString('User <b class="acluser">jane</b>', $output);
        $this->assertStringContainsString('<b class="aclpage">wiki:syntax</b>', $output);
    }

    public function testTree(): void
    {
        $output = $this->ajax(['ajax' => 'tree', 'sectok' => getSecurityToken(), 'ns' => 'wiki']);

        $this->assertStringContainsString('<li class="level2 open">', $output);
        $this->assertStringContainsString('class="wikilink1">syntax</a>', $output);
        $this->assertStringContainsString('class="wikilink1">dokuwiki</a>', $output);
        $this->assertStringNotContainsString('>wiki</a>', $output);
    }

    public function testTreeForRoot(): void
    {
        $output = $this->ajax(['ajax' => 'tree', 'sectok' => getSecurityToken(), 'ns' => '*']);

        $this->assertMatchesRegularExpression('/<li class="level2 closed">.*class="idx_dir">wiki<\/a>/', $output);
        $this->assertStringNotContainsString('>syntax</a>', $output);
    }

    public function testSaveViaAjax(): void
    {
        $this->ajax([
            'ajax' => 'info',
            'sectok' => getSecurityToken(),
            'ns' => 'wiki',
            'acl_t' => '__u__',
            'acl_w' => 'jane',
            'cmd' => ['save' => 'Save'],
            'acl' => '1',
        ]);

        $this->assertStringEndsWith("wiki:*\tjane\t1\n", $this->aclFileContent());
    }

    public function testTreeForNestedNamespace(): void
    {
        saveWikiText('acltree:sub:page', 'text', 'test');

        $output = $this->ajax(['ajax' => 'tree', 'sectok' => getSecurityToken(), 'ns' => 'acltree:sub']);

        $this->assertStringContainsString('<li class="level3 open">', $output);
        $this->assertStringContainsString('class="wikilink1">page</a>', $output);
    }

    public function testIgnoresUnknownAjaxCall(): void
    {
        $this->assertSame('', $this->ajax(['ajax' => 'unknown', 'sectok' => getSecurityToken(), 'ns' => 'wiki']));
    }
}
