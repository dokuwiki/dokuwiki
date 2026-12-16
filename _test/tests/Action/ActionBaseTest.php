<?php

namespace dokuwiki\test\Action;

use dokuwiki\Action\Cancel;
use dokuwiki\Action\Exception\ActionAbort;
use dokuwiki\Action\Exception\ActionException;
use dokuwiki\Action\Exception\FatalException;
use dokuwiki\Action\Media;
use dokuwiki\Action\Redirect;
use dokuwiki\Input\Input;
use DokuWikiTest;

/**
 * Behaviour shared by all actions: names, default content and the action exceptions
 */
class ActionBaseTest extends DokuWikiTest
{
    public function testActionNameDefaultsToClassName(): void
    {
        $this->assertSame('media', (new Media())->getActionName());
        $this->assertSame('export_raw', (new Media('export_raw'))->getActionName());
    }

    public function testActionWithoutContentIsFatal(): void
    {
        $this->expectException(FatalException::class);
        $this->expectExceptionMessage('No content for Action cancel');
        $this->expectExceptionCode(500);
        (new Cancel())->tplContent();
    }

    public function testAliasActionsNeedNoPermission(): void
    {
        $this->assertSame(AUTH_NONE, (new Redirect())->minimumPermission());
    }

    public function testExceptionContinuesWithShowAfterGet(): void
    {
        global $INPUT;
        $_SERVER['REQUEST_METHOD'] = 'GET';
        $INPUT = new Input();

        $this->assertSame('show', (new ActionException())->getNewAction());
        $this->assertSame('show', (new ActionAbort())->getNewAction());
    }

    public function testExceptionContinuesWithRedirectAfterPost(): void
    {
        global $INPUT;
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $INPUT = new Input();

        // a redirect keeps a reload from posting the data again
        $this->assertSame('redirect', (new ActionException())->getNewAction());
    }

    public function testExceptionWithExplicitAction(): void
    {
        $e = new ActionException('edit', 'some message');

        $this->assertSame('edit', $e->getNewAction());
        $this->assertSame('some message', $e->getMessage());
    }

    public function testFatalExceptionDefaults(): void
    {
        $e = new FatalException();

        $this->assertSame('A fatal error occured', $e->getMessage());
        $this->assertSame(500, $e->getCode());
    }
}
