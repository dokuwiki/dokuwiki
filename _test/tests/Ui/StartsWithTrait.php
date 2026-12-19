<?php

namespace dokuwiki\test\Ui;

/**
 * assertStringStartsWith() for prefixes that are only known at runtime, like rendered locale texts.
 */
trait StartsWithTrait
{
    protected function assertStartsWith(?string $prefix, string $html): void
    {
        $this->assertNotEmpty($prefix, 'the expected prefix is empty');
        $this->assertSame($prefix, substr($html, 0, strlen((string)$prefix)));
    }
}
