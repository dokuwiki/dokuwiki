<?php

namespace dokuwiki;

use dokuwiki\Debug\SessionDeprecationHandler;

/**
 * Access to the data in the PHP session
 *
 * The keys are the top level keys below $_SESSION[DOKU_COOKIE]. The key plugin holds the data of the plugins, with
 * one array per plugin. The instance for the current request holds the session state for all objects of the class.
 *
 * When the constant NOSESSION is defined, the class starts no PHP session. Stored values are then available until
 * the end of the request only.
 */
class Session
{
    /** @var string default name of the session cookie, used unless DOKU_SESSION_NAME is defined */
    protected const NAME = 'DokuWiki';

    /** @var int default lifetime of the session cookie in seconds, used unless DOKU_SESSION_LIFETIME is defined */
    protected const LIFETIME = 0;

    /** @var string default domain of the session cookie, used unless DOKU_SESSION_DOMAIN is defined */
    protected const DOMAIN = '';

    /** @var Session|null the instance for the current request */
    protected static $instance;

    /** @var bool true when the session data was loaded into $_SESSION in this request */
    protected $loaded = false;

    /**
     * @var array the session entries that set() changed, with their content after the last change. Temporary, for
     *            the detection of session changes that bypass this class.
     */
    protected $written = [];

    /** @var string[] the keys that lead from $_SESSION[DOKU_COOKIE] to the array with the data of this object */
    protected $path = [];

    // region instances

    /**
     * Objects are available from getInstance() and forPlugin() only
     */
    protected function __construct()
    {
    }

    /**
     * Get the instance for the current request
     *
     * The first call configures the PHP session, unless the output has started.
     *
     * @return Session
     */
    public static function getInstance()
    {
        if (!self::$instance instanceof Session) {
            self::$instance = new static();

            if (!headers_sent() && !self::$instance->isArrayOnly()) self::$instance->configure();
        }
        return self::$instance;
    }

    /**
     * Get access to the session data of one plugin
     *
     * @param string $plugin the name of the plugin
     * @return Session an object whose keys are the keys of the plugin
     */
    public function forPlugin(string $plugin): Session
    {
        $scoped = new static();
        $scoped->path = ['plugin', $plugin];
        return $scoped;
    }

    // endregion

    // region data access

    /**
     * Read a value from the session
     *
     * A closed session is loaded for the read and stays closed.
     *
     * @param string $key
     * @param mixed $default the result when the key is not set or the session is not available
     * @return mixed
     */
    public function get(string $key, $default = null)
    {
        $this->load();
        return $this->data()[$key] ?? $default;
    }

    /**
     * Store a value in the session
     *
     * A closed session is opened for the write and closed again. A request without a session gets a new session.
     *
     * @param string $key
     * @param mixed $value null removes the key and each array above it that became empty
     * @throws \RuntimeException when the session is closed and the output has started
     */
    public function set(string $key, $value): void
    {
        $opened = $this->open();

        $this->storeAtPath($_SESSION, [DOKU_COOKIE, ...$this->path, $key], $value);

        $entry = "\$_SESSION[DOKU_COOKIE]['" . implode("']['", $this->path ?: [$key]) . "']";
        self::$instance->written[$entry] = $this->path ? ($this->data() ?: null) : $value;

        if ($opened) $this->close();
    }

    /**
     * Check if a key is set in the session
     *
     * @param string $key
     * @return bool
     */
    public function has(string $key): bool
    {
        $this->load();
        return isset($this->data()[$key]);
    }

    // endregion

    // region session lifecycle

    /**
     * Get the session ID
     *
     * @return string empty when the request has no session
     */
    public function id(): string
    {
        $this->load();
        return (string) session_id();
    }

    /**
     * Give the session a new ID
     *
     * Has no effect on a request without a session.
     *
     * @param bool $deleteOld delete the session data that is stored under the old ID
     * @throws \RuntimeException when the session is closed and the output has started
     */
    public function regenerate(bool $deleteOld = false): void
    {
        if ($this->isArrayOnly() || (!$this->isActive() && !$this->hasCookie())) return;

        $opened = $this->open();
        session_regenerate_id($deleteOld);
        if ($opened) $this->close();
    }

    /**
     * Open the session for reads and writes
     *
     * @return bool true when the call opened the session, false when the session was open
     * @throws \RuntimeException when the session is closed and the output has started
     */
    public function open(): bool
    {
        if ($this->isActive()) return false;

        if ($this->isArrayOnly()) {
            $_SESSION ??= [];
            return true;
        }

        if (headers_sent($file, $line)) {
            throw new \RuntimeException("The session cannot start because output started at $file:$line");
        }
        session_start();
        self::$instance->loaded = true;
        return true;
    }

    /**
     * Save the session data and release the session lock
     */
    public function close(): void
    {
        if ($this->isArrayOnly() || !$this->isActive()) return;
        session_write_close();
    }

    // endregion

    // region temporary support for the detection of session changes that bypass this class

    /**
     * Get the session entries that set() changed in this request
     *
     * @return array the content of each entry after its last change, null for a removed entry, with the entries as
     *               PHP expressions for keys
     */
    public function getWrittenEntries(): array
    {
        return self::$instance->written;
    }

    // endregion

    // region internal helpers

    /**
     * Set the name, the cookie parameters and the save handler of the PHP session
     */
    protected function configure(): void
    {
        global $conf;

        $cookieDir = empty($conf['cookiedir']) ? DOKU_REL : $conf['cookiedir'];
        session_name(defined('DOKU_SESSION_NAME') ? DOKU_SESSION_NAME : self::NAME);
        session_set_cookie_params([
            'lifetime' => defined('DOKU_SESSION_LIFETIME') ? DOKU_SESSION_LIFETIME : self::LIFETIME,
            'path' => defined('DOKU_SESSION_PATH') ? DOKU_SESSION_PATH : $cookieDir,
            'domain' => defined('DOKU_SESSION_DOMAIN') ? DOKU_SESSION_DOMAIN : self::DOMAIN,
            'secure' => ($conf['securecookie'] && Ip::isSsl()),
            'httponly' => true,
            'samesite' => 'Lax',
        ]);

        // a request with an invalid session ID in the cookie gets a new session
        if ($this->hasCookie() && !preg_match('/^[-,a-zA-Z0-9]{22,256}$/', $_COOKIE[session_name()])) {
            unset($_COOKIE[session_name()]);
        }

        session_set_save_handler(new SessionDeprecationHandler());
    }

    /**
     * Load the data of an existing session into $_SESSION and release the session lock
     */
    protected function load(): void
    {
        if ($this->isArrayOnly() || self::$instance->loaded || $this->isActive()) return;
        if (!$this->hasCookie() || headers_sent()) return;

        session_start(['read_and_close' => true]);
        self::$instance->loaded = true;
    }

    /**
     * Check if the session is open for reads and writes
     *
     * @return bool
     */
    protected function isActive(): bool
    {
        if ($this->isArrayOnly()) return isset($_SESSION);
        return session_status() === PHP_SESSION_ACTIVE;
    }

    /**
     * Check if the class works on $_SESSION only and starts no PHP session
     *
     * @return bool
     */
    protected function isArrayOnly(): bool
    {
        return defined('NOSESSION');
    }

    /**
     * Check if the request sent a session cookie
     *
     * @return bool
     */
    protected function hasCookie(): bool
    {
        return isset($_COOKIE[session_name()]);
    }

    /**
     * Get the array with the data of this object
     *
     * @return array
     */
    protected function data(): array
    {
        $data = $_SESSION[DOKU_COOKIE] ?? [];
        foreach ($this->path as $key) {
            if (!is_array($data)) return [];
            $data = $data[$key] ?? [];
        }
        return is_array($data) ? $data : [];
    }

    /**
     * Store a value in a nested array
     *
     * @param array $data the outermost array, which holds the first key of the path
     * @param string[] $path the keys from the outermost array down to the value, the last one is the key of the value
     * @param mixed $value null removes the key and each array above it that became empty
     */
    protected function storeAtPath(array &$data, array $path, $value): void
    {
        $key = array_shift($path);
        if ($path) {
            if (!is_array($data[$key] ?? null)) {
                if ($value === null) return;
                $data[$key] = [];
            }
            $this->storeAtPath($data[$key], $path, $value);
            if ($data[$key] === []) unset($data[$key]);
        } elseif ($value === null) {
            unset($data[$key]);
        } else {
            $data[$key] = $value;
        }
    }

    // endregion
}
