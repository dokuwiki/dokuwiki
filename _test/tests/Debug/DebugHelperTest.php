<?php

namespace dokuwiki\test\Debug;

use dokuwiki\Debug\DebugHelper;
use dokuwiki\Extension\Event;
use dokuwiki\Logger;
use DokuWikiTest;

/**
 * Reporting the use of deprecated functions and properties
 */
class DebugHelperTest extends DokuWikiTest
{
    /** @var list<array<string, mixed>> data of the deprecation events */
    private array $events = [];

    private function listen(bool $prevent = true): void
    {
        global $EVENT_HANDLER;
        $this->events = [];
        $EVENT_HANDLER->register_hook('INFO_DEPRECATION_LOG', 'BEFORE', null, function (Event $event) use ($prevent) {
            /** @var array<string, mixed> $data */
            $data = $event->data;
            $this->events[] = $data;
            if ($prevent) $event->preventDefault();
        });
    }

    private function deprecatedMethod(string $alternative = '', string $thing = ''): void
    {
        DebugHelper::dbgDeprecatedFunction($alternative, 1, $thing);
    }

    private function wrapper(): void
    {
        DebugHelper::dbgDeprecatedFunction('', 2);
    }

    public function __get(string $name): mixed
    {
        DebugHelper::dbgDeprecatedProperty(self::class, $name);
        return null;
    }

    public function testDisabledWithoutListenerOrLog(): void
    {
        $logger = Logger::getInstance(Logger::LOG_DEPRECATED);
        $logging = self::getInaccessibleProperty($logger, 'isLogging');
        self::setInaccessibleProperty($logger, 'isLogging', false);
        try {
            $this->assertFalse(DebugHelper::isEnabled());
            $this->listen();
            $this->assertTrue(DebugHelper::isEnabled());
        } finally {
            self::setInaccessibleProperty($logger, 'isLogging', $logging);
        }
    }

    public function testDeprecatedFunction(): void
    {
        $this->listen();
        $line = __LINE__ + 1;
        $this->deprecatedMethod('newMethod()');

        $this->assertCount(1, $this->events);
        $this->assertSame(self::class . '::deprecatedMethod()', $this->events[0]['called']);
        $this->assertSame(self::class . '::testDeprecatedFunction()', $this->events[0]['caller']);
        $this->assertSame('newMethod()', $this->events[0]['alternative']);
        $this->assertSame(__FILE__, $this->events[0]['file']);
        $this->assertSame($line, $this->events[0]['line']);
        $this->assertIsArray($this->events[0]['trace']);
    }

    public function testDeprecatedThingAndCallerOffset(): void
    {
        $this->listen();
        $this->deprecatedMethod('', 'the old way');
        $this->wrapper();

        $this->assertSame('the old way', $this->events[0]['called']);
        // one level further up than the method that reports
        $this->assertSame(self::class . '::testDeprecatedThingAndCallerOffset()', $this->events[1]['called']);
    }

    public function testDeprecatedProperty(): void
    {
        $this->listen();
        $line = __LINE__ + 1;
        $this->assertNull($this->oldProperty); // @phpstan-ignore property.notFound

        $this->assertSame(self::class . '::$oldProperty', $this->events[0]['called']);
        $this->assertSame(self::class . '::testDeprecatedProperty()', $this->events[0]['caller']);
        $this->assertSame(__FILE__, $this->events[0]['file']);
        $this->assertSame($line, $this->events[0]['line']);
    }

    public function testCustomEvent(): void
    {
        $this->listen();
        DebugHelper::dbgCustomDeprecationEvent('alt()', 'old()', 'caller()', 'file.php', 42);

        $this->assertSame(
            ['alternative' => 'alt()', 'called' => 'old()', 'caller' => 'caller()', 'file' => 'file.php', 'line' => 42],
            array_diff_key($this->events[0], ['trace' => true])
        );
    }

    public function testMessageIsLogged(): void
    {
        $this->listen(false);
        $this->expectLogMessage(
            'old() is deprecated. It was called from caller() in file.php:42 alt() should be used instead!',
            Logger::LOG_DEPRECATED
        );
        $this->expectLogMessage(
            'other() is deprecated. It was called from caller() in file.php:7',
            Logger::LOG_DEPRECATED
        );

        DebugHelper::dbgCustomDeprecationEvent('alt()', 'old()', 'caller()', 'file.php', 42);
        DebugHelper::dbgCustomDeprecationEvent('', 'other()', 'caller()', 'file.php', 7);
        $this->assertCount(2, $this->events);
    }
}
