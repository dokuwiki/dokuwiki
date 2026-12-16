<?php

namespace dokuwiki\test\Remote\Mock;

use dokuwiki\Remote\ApiCall;
use dokuwiki\Remote\Response\Link;

/**
 * Documented calls for testing the OpenAPI generator
 */
class DocumentedApiCore extends ApiCore
{
    /**
     * @return array<string, ApiCall>
     */
    public function getMethods(): array
    {
        return [
            'test.ping' => new ApiCall([$this, 'ping'], 'info'),
            'test.publicPing' => (new ApiCall([$this, 'ping'], 'info'))->setPublic(),
            'test.oldPing' => new ApiCall([$this, 'oldPing']),
            'test.links' => new ApiCall([$this, 'links'], 'page links'),
        ];
    }

    /**
     * Ping the wiki
     *
     * Answers with a pong.
     *
     * @link https://www.dokuwiki.org/devel:jsonrpc#core_calls
     * @link https://example.com/elsewhere
     * @return string the pong
     */
    public function ping(): string
    {
        return 'pong';
    }

    /**
     * Ping the old way
     *
     * @deprecated use test.ping instead
     * @return bool
     */
    public function oldPing(): bool
    {
        return true;
    }

    /**
     * Find links
     *
     * @param string $page page to look at
     * @param string $media a media file
     * @param int $rev revision
     * @param int $timestamp only newer links
     * @param float $ratio a ratio
     * @param bool $flag a flag
     * @param string[] $tags some tags
     * @param mixed $anything whatever
     * @param int $limit at most this many
     * @return Link[] the links found
     */
    public function links(
        string $page,
        string $media = '',
        int $rev = 0,
        int $timestamp = 0,
        float $ratio = 0.5,
        bool $flag = false,
        array $tags = [],
        mixed $anything = null,
        int $limit = 10
    ): array {
        return [];
    }
}
