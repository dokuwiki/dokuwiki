<?php

namespace dokuwiki\test\HTTP;

use dokuwiki\HTTP\HTTPClient;

/**
 * Tests the HTTP client with prepared server responses
 */
class HTTPClientTest extends \DokuWikiTest
{
    /** @var string complete response on a connection that stays open */
    protected const RESPONSE = "HTTP/1.1 200 OK\r\nContent-Length: 2\r\n\r\nok";

    /** @var resource server side of the connection */
    protected $server;

    /** @var HTTPClient client with an open connection to the server */
    protected $http;

    /** @inheritdoc */
    public function setUp(): void
    {
        parent::setUp();

        $domain = DIRECTORY_SEPARATOR === '\\' ? STREAM_PF_INET : STREAM_PF_UNIX;
        [$client, $this->server] = stream_socket_pair($domain, STREAM_SOCK_STREAM, 0);
        stream_set_blocking($this->server, false);

        $this->http = new HTTPClient();
        $this->http->timeout = 1;
        $this->setConnections(['example.com:80' => $client]);
    }

    /** @inheritdoc */
    public function tearDown(): void
    {
        $this->setConnections([]);
        parent::tearDown();
    }

    /**
     * Header lines can be longer than a single read from the socket
     */
    public function testLongHeaderLine()
    {
        $value = str_repeat('a', 3000);
        fwrite($this->server, "HTTP/1.1 200 OK\r\nX-Long: $value\r\nContent-Length: 2\r\n\r\nok");

        $this->assertSame('ok', $this->http->get('http://example.com/'), $this->http->error);
        $this->assertSame($value, $this->http->resp_headers['x-long']);
    }

    /**
     * Hosts that are excluded from the proxy use the same keep alive as without a proxy
     */
    public function testProxyException()
    {
        $this->http->proxy_host = 'proxy.example.com';
        $this->http->proxy_except = '\/\/example\.com';
        fwrite($this->server, self::RESPONSE);

        $this->assertSame('ok', $this->http->get('http://example.com/'), $this->http->error);
        $this->assertStringContainsString("Connection: Keep-Alive\r\n", stream_get_contents($this->server));
        $this->assertTrue($this->isKept());
    }

    /**
     * Replace the connection pool of the client
     *
     * @param resource[] $connections
     */
    protected function setConnections($connections)
    {
        $property = new \ReflectionProperty(HTTPClient::class, 'connections');
        $property->setValue(null, $connections);
    }

    /**
     * Check if the client keeps the connection for the next request
     *
     * @param string $id connection identifier
     * @return bool
     */
    protected function isKept($id = 'example.com:80')
    {
        return isset((new \ReflectionProperty(HTTPClient::class, 'connections'))->getValue()[$id]);
    }
}
