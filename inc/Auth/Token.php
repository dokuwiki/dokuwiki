<?php

namespace dokuwiki\Auth;

/**
 * One auth token
 *
 * The JSON of a token is the content of its token file, without the token ID, the user name and the last use. The
 * TokenStore creates the instances. The constructor accepts only allowed data, but an instance can be expired.
 */
class Token implements \JsonSerializable
{
    /** @var string type of a token that a browser keeps in the login cookie */
    public const TYPE_BROWSER = 'dw-browser+jwt';

    /** @var string type of a token that an API client sends in a request header */
    public const TYPE_API = 'JWT';

    /** @var string format of token IDs */
    public const ID_PATTERN = '/^[0-9a-f]{32}$/';

    /** @var int seconds without use after which a non-sticky browser token expires */
    public const INACTIVE_LIMIT = 7 * 86400;

    /** @var int seconds after which a sticky browser token expires */
    public const STICKY_LIFETIME = 365 * 86400;

    /** @var int number of characters of the JWT that identify the token for the user */
    public const ENDING_LENGTH = 6;

    /** @var TokenStore the storage of the token file */
    protected TokenStore $store;

    /** @var string the token ID */
    protected string $id;

    /** @var string the user name */
    protected string $user;

    /** @var string one of the TYPE_* constants */
    protected string $type;

    /** @var int the time of the creation */
    protected int $created;

    /** @var int|null the expiry time, null without a fixed expiry */
    protected ?int $expires;

    /** @var bool true for a browser token of a sticky login */
    protected bool $sticky;

    /** @var string the name that the user gave to the token */
    protected string $label;

    /** @var string the last characters of the JWT */
    protected string $ending;

    /** @var string the IP address of the login */
    protected string $ip;

    /** @var string the User-Agent of the login */
    protected string $agent;

    /** @var array the data of plugins, with the plugin names as keys */
    protected array $plugins;

    /** @var int the time of the last use */
    protected int $lastUsed;

    /**
     * Data without the field ending gets the ending of the JWT that the token creates.
     *
     * @param string $id the token ID
     * @param string $user the user name
     * @param array $data the fields of the token file
     * @param int $lastUsed the time of the last use
     * @param TokenStore|null $store the storage of the token file, null for the default storage
     * @throws \Exception when the ID, the user or the type is not allowed
     */
    public function __construct(string $id, string $user, array $data, int $lastUsed, ?TokenStore $store = null)
    {
        if (!preg_match(self::ID_PATTERN, $id) || $user === '') {
            throw new \Exception('Invalid token');
        }
        if (!in_array($data['type'] ?? null, [self::TYPE_BROWSER, self::TYPE_API], true)) {
            throw new \Exception('Unsupported token type');
        }

        $this->store = $store ?? new TokenStore();
        $this->id = $id;
        $this->user = $user;
        $this->lastUsed = $lastUsed;

        $this->type = $data['type'];
        $this->created = (int)($data['created'] ?? 0);
        $this->expires = isset($data['expires']) ? (int)$data['expires'] : null;
        $this->sticky = !empty($data['sticky']);
        $this->label = (string)($data['label'] ?? '');
        $this->ip = (string)($data['ip'] ?? '');
        $this->agent = (string)($data['agent'] ?? '');
        $this->plugins = (array)($data['plugins'] ?? []);
        $this->ending = (string)($data['ending'] ?? substr($this->toJWT(), -self::ENDING_LENGTH));
    }

    // region output formats

    /**
     * Get the content of the token file
     *
     * @return array the fields that have a value
     */
    public function jsonSerialize(): array
    {
        return array_filter([
            'type' => $this->type,
            'created' => $this->created,
            'expires' => $this->expires,
            'sticky' => $this->sticky,
            'label' => $this->label,
            'ending' => $this->ending,
            'ip' => $this->ip,
            'agent' => $this->agent,
            'plugins' => $this->plugins,
        ], static fn($value) => !in_array($value, [null, false, '', []], true));
    }

    /**
     * Get the signed JWT of the token
     *
     * The JWT contains the identity and the lifetime of the token. All other data is only in the token file.
     *
     * @return string
     */
    public function toJWT(): string
    {
        $claims = ['sub' => $this->user, 'jti' => $this->id, 'iat' => $this->created];
        if ($this->expires !== null) $claims['exp'] = $this->expires;
        return JWT::encode($claims, $this->type);
    }

    // endregion
    // region identity

    /**
     * Get the token ID
     *
     * @return string
     */
    public function getId(): string
    {
        return $this->id;
    }

    /**
     * Get the type of the token
     *
     * @return string one of the TYPE_* constants
     */
    public function getType(): string
    {
        return $this->type;
    }

    /**
     * Get the user name
     *
     * @return string
     */
    public function getUser(): string
    {
        return $this->user;
    }

    // endregion
    // region login and client details

    /**
     * Get the name that the user gave to the token
     *
     * @return string
     */
    public function getLabel(): string
    {
        return $this->label;
    }

    /**
     * Get the last characters of the JWT, by which the user can recognize the token
     *
     * @return string
     */
    public function getEnding(): string
    {
        return $this->ending;
    }

    /**
     * Get the IP address of the login
     *
     * @return string
     */
    public function getIp(): string
    {
        return $this->ip;
    }

    /**
     * Get the User-Agent of the login
     *
     * @return string
     */
    public function getAgent(): string
    {
        return $this->agent;
    }

    // endregion
    // region lifetime

    /**
     * Check if the token belongs to a sticky login
     *
     * @return bool
     */
    public function isSticky(): bool
    {
        return $this->sticky;
    }

    /**
     * Get the time of the creation
     *
     * @return int
     */
    public function getCreated(): int
    {
        return $this->created;
    }

    /**
     * Get the expiry time
     *
     * @return int|null null without a fixed expiry
     */
    public function getExpires(): ?int
    {
        return $this->expires;
    }

    /**
     * Get the time of the last use
     *
     * The time is updated at most once per day.
     *
     * @return int
     */
    public function getLastUsed(): int
    {
        return $this->lastUsed;
    }

    /**
     * Check if the token has expired
     *
     * A non-sticky browser token also expires after INACTIVE_LIMIT seconds without use.
     *
     * @return bool
     */
    public function isExpired(): bool
    {
        if ($this->expires !== null && $this->expires < time()) return true;

        return $this->type === self::TYPE_BROWSER
            && !$this->sticky
            && $this->lastUsed < time() - self::INACTIVE_LIMIT;
    }

    // endregion
    // region plugin data

    /**
     * Get the data that a plugin stored for this token
     *
     * @param string $plugin the name of the plugin
     * @return mixed null when the plugin stored no data
     */
    public function getPluginData(string $plugin)
    {
        return $this->plugins[$plugin] ?? null;
    }

    /**
     * Store data of a plugin for this token
     *
     * The data is deleted together with the token.
     *
     * @param string $plugin the name of the plugin
     * @param mixed $data JSON serializable data, null removes the data
     * @return void
     * @throws \Exception when the token file does not exist or cannot be written
     */
    public function setPluginData(string $plugin, $data): void
    {
        $this->plugins = $this->store->savePluginData($this, $plugin, $data);
    }

    // endregion
}
