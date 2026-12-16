<?php

namespace dokuwiki\plugin\usermanager\test;

use cli_plugin_usermanager;

/**
 * The usermanager CLI plugin, recording its log messages instead of printing them
 */
class RecordingCli extends cli_plugin_usermanager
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
        return 'usermanager';
    }

    /**
     * @param string $level
     * @param string $message
     * @param array<string, mixed> $context
     */
    protected function logMessage($level, $message, array $context = []): void
    {
        $this->log[] = [$level, $message];
    }
}
