<?php

namespace dokuwiki\plugin\extension\test;

use cli_plugin_extension;

/**
 * The extension CLI plugin, recording its log messages instead of printing them
 */
class RecordingCli extends cli_plugin_extension
{
    /** @var list<array{string, string}> level and message */
    public array $log = [];

    public function __construct()
    {
        parent::__construct(false);
        $this->colors->disable();
    }

    public function getPluginName()
    {
        return 'extension';
    }

    /**
     * @param string $level
     * @param string $message
     * @param array<string, mixed> $context
     */
    protected function logMessage($level, $message, array $context = []): void
    {
        if ($level !== 'debug') $this->log[] = [$level, $message];
    }
}
