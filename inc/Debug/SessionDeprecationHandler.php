<?php

namespace dokuwiki\Debug;

use dokuwiki\Session;

/**
 * Session save handler that logs a deprecation for session use that bypasses the Session class
 *
 * The save handler from the PHP configuration stores the session data.
 */
class SessionDeprecationHandler extends \SessionHandler
{
    /** @var string the recommended replacement for direct session use */
    protected const ALTERNATIVE = Session::class;

    /** @var string the session data at the session start or at the last write */
    protected $stored = '';

    /** @inheritdoc */
    public function read(string $id): string|false
    {
        $this->checkCaller();
        $data = parent::read($id);
        // session_regenerate_id() reads the empty new session while $_SESSION keeps its data
        if (empty($_SESSION)) $this->stored = (string) $data;
        return $data;
    }

    /** @inheritdoc */
    public function write(string $id, string $data): bool
    {
        $this->checkCaller();
        $this->checkDirectChanges();
        $this->stored = $data;
        return parent::write($id, $data);
    }

    /**
     * Log a deprecation when code outside the Session class opened or closed the session
     */
    protected function checkCaller()
    {
        if (!DebugHelper::isEnabled()) return;

        $trace = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS);
        foreach ($trace as $i => $frame) {
            if (isset($frame['class'])) continue;
            if (!in_array($frame['function'], ['session_start', 'session_write_close', 'session_commit'], true)) continue;

            // PHP itself closes the session at the end of the request
            if (!isset($frame['file'])) return;

            $caller = $trace[$i + 1] ?? [];
            if (is_a($caller['class'] ?? '', Session::class, true)) return;
            $callerName = isset($caller['function'])
                ? ltrim(($caller['class'] ?? '') . '::' . $caller['function'] . '()', ':')
                : 'the main script';

            DebugHelper::dbgCustomDeprecationEvent(
                self::ALTERNATIVE,
                $frame['function'] . '()',
                $callerName,
                $frame['file'],
                $frame['line'],
                $i + 1
            );
            return;
        }
    }

    /**
     * Log a deprecation for each session entry that was changed without the Session class
     */
    protected function checkDirectChanges()
    {
        if (!DebugHelper::isEnabled()) return;

        // session_decode() is the only decoder for the stored data, and it writes its result to $_SESSION
        $current = $_SESSION;
        $_SESSION = [];
        try {
            session_decode($this->stored);
            $before = $this->listEntries($_SESSION);
        } finally {
            $_SESSION = $current;
        }

        $after = $this->listEntries($current);
        $written = Session::getInstance()->getWrittenEntries();

        foreach (array_keys($before + $after) as $entry) {
            $value = serialize($after[$entry] ?? null);
            if ($value === serialize($before[$entry] ?? null)) continue;
            if (array_key_exists($entry, $written) && $value === serialize($written[$entry])) continue;

            DebugHelper::dbgCustomDeprecationEvent(
                self::ALTERNATIVE,
                "A direct write to $entry",
                'unknown code',
                'an unknown file',
                0
            );
        }
    }

    /**
     * Split session data into the entries that are checked for direct changes
     *
     * An entry is a top level key, a key below DOKU_COOKIE or the data of one plugin.
     *
     * @param array $session the content of $_SESSION
     * @return array the content of each entry, with the entries as PHP expressions for keys
     */
    protected function listEntries(array $session): array
    {
        $data = $session[DOKU_COOKIE] ?? [];
        unset($session[DOKU_COOKIE]);

        $entries = [];
        foreach ($session as $key => $value) {
            $entries["\$_SESSION['$key']"] = $value;
        }
        foreach (is_array($data) ? $data : [] as $key => $value) {
            $name = "\$_SESSION[DOKU_COOKIE]['$key']";
            if ($key === 'plugin' && is_array($value)) {
                foreach ($value as $plugin => $pluginData) {
                    $entries[$name . "['$plugin']"] = $pluginData;
                }
            } else {
                $entries[$name] = $value;
            }
        }
        return $entries;
    }
}
