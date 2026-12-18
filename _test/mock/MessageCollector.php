<?php

namespace dokuwiki\test\mock;

use dokuwiki\Extension\Event;

/**
 * Collects the texts passed to msg() instead of showing them
 *
 * Call collectMessages() in setUp(), after parent::setUp() reset the event handler.
 */
trait MessageCollector
{
    /** @var string[] */
    protected array $messages = [];

    /** @var string[] the levels of $messages: error, info, success or notify */
    protected array $messageLevels = [];

    protected function collectMessages(): void
    {
        global $EVENT_HANDLER;
        $this->messages = [];
        $this->messageLevels = [];
        $EVENT_HANDLER->register_hook('INFOUTIL_MSG_SHOW', 'BEFORE', null, function (Event $event) {
            /** @var array{msg: string, lvl: string} $data */
            $data = $event->data;
            $this->messages[] = $data['msg'];
            $this->messageLevels[] = $data['lvl'];
            $event->preventDefault();
        });
    }

    protected function resetMessages(): void
    {
        $this->messages = [];
        $this->messageLevels = [];
    }
}
