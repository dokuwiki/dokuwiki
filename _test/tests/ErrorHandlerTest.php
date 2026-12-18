<?php

namespace dokuwiki\test;

use dokuwiki\ErrorHandler;
use dokuwiki\test\mock\MessageCollector;
use DokuWikiTest;

/**
 * Logging and showing errors and uncaught exceptions
 */
class ErrorHandlerTest extends DokuWikiTest
{
    use MessageCollector;

    public function setUp(): void
    {
        parent::setUp();
        $this->collectMessages();
    }

    public function testFatalExceptionPage(): void
    {
        $this->expectLogMessage('RuntimeException: broken <thing>');

        ob_start();
        ErrorHandler::fatalException(new \RuntimeException('broken <thing>'));
        $html = (string)ob_get_clean();

        $this->assertStringContainsString('<title>RuntimeException: broken &lt;thing&gt;</title>', $html);
        $this->assertStringContainsString(
            '<h1 style="font-size: 120%">RuntimeException: broken &lt;thing&gt;</h1>',
            $html
        );
        $this->assertStringContainsString(
            '<p>An unforeseen error has occured. This is most likely a bug somewhere.</p>',
            $html
        );
        $this->assertStringContainsString('<p>More info has been written to the DokuWiki error log.</p>', $html);
    }

    public function testFatalExceptionNamesThePlugin(): void
    {
        $this->expectLogMessage('E_ERROR: in a plugin');
        $exception = new \ErrorException('in a plugin', 0, 1, DOKU_PLUGIN . 'myplugin/syntax.php', 12);

        ob_start();
        ErrorHandler::fatalException($exception);
        $html = (string)ob_get_clean();

        $this->assertStringContainsString('It might be a problem in the myplugin plugin.', $html);
    }

    public function testPluginIsGuessedFromTheTrace(): void
    {
        $fromClass = new \Exception('x');
        self::setInaccessibleProperty($fromClass, 'trace', [['class' => 'syntax_plugin_foo_bar', 'function' => 'f']]);
        $fromFile = new \Exception('x');
        self::setInaccessibleProperty($fromFile, 'trace', [['file' => DOKU_PLUGIN . 'bar/action.php', 'line' => 1]]);
        $none = new \Exception('x');
        self::setInaccessibleProperty($none, 'trace', [['file' => DOKU_INC . 'inc/common.php']]);

        $handler = new ErrorHandler();
        $this->assertSame('foo_bar', self::callInaccessibleMethod($handler, 'guessPlugin', [$fromClass]));
        $this->assertSame('bar', self::callInaccessibleMethod($handler, 'guessPlugin', [$fromFile]));
        $this->assertFalse(self::callInaccessibleMethod($handler, 'guessPlugin', [$none]));
    }

    public function testShowExceptionMessage(): void
    {
        $this->expectLogMessage('LogicException: wrong <state>');

        ErrorHandler::showExceptionMsg(new \LogicException('wrong <state>'), 'Saving <failed>');

        $this->assertSame(
            [
                'Saving &lt;failed&gt;<br />LogicException: wrong &lt;state&gt;' .
                '<br />More info is available in the error log.',
            ],
            $this->messages
        );
        $this->assertSame(['error'], $this->messageLevels);
    }

    public function testLogUsesSeverityOfErrors(): void
    {
        $this->expectLogMessage('E_USER_WARNING: careful');
        $this->expectLogMessage('E_WARNING: shown');

        $this->assertTrue(ErrorHandler::logException(new \ErrorException('careful', 0, E_USER_WARNING)));
        $level = error_reporting(E_ALL);
        try {
            $this->assertFalse(ErrorHandler::errorHandler(E_WARNING, 'shown', __FILE__, __LINE__));
        } finally {
            error_reporting($level);
        }
    }

    public function testErrorHandlerHidesWarningsWhenConfigured(): void
    {
        global $conf;
        $conf['hidewarnings'] = 1;
        $this->expectLogMessage('E_WARNING: hidden');
        $this->expectLogMessage('E_USER_WARNING: not hidden');

        $level = error_reporting(E_ALL);
        try {
            $this->assertTrue(ErrorHandler::errorHandler(E_WARNING, 'hidden', __FILE__, __LINE__));
            $this->assertFalse(ErrorHandler::errorHandler(E_USER_WARNING, 'not hidden', __FILE__, __LINE__));
        } finally {
            error_reporting($level);
        }
    }

    public function testSuppressedErrorsAreIgnored(): void
    {
        $level = error_reporting(E_ALL & ~E_WARNING);
        try {
            $this->assertFalse(ErrorHandler::errorHandler(E_WARNING, 'suppressed', __FILE__, __LINE__));
        } finally {
            error_reporting($level);
        }
    }

    public function testShutdownWithoutFatalErrorDoesNothing(): void
    {
        error_clear_last();
        ob_start();
        ErrorHandler::fatalShutdown();
        $this->assertSame('', ob_get_clean());
    }
}
