<?php

namespace dokuwiki\test\HTTP;

use dokuwiki\HTTP\HTTPClient;

/**
 * Tests the HTTP client with prepared server responses
 */
class HTTPClientTest extends \DokuWikiTest
{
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
     * Replace the connection pool of the client
     *
     * @param resource[] $connections
     */
    protected function setConnections($connections)
    {
        $property = new \ReflectionProperty(HTTPClient::class, 'connections');
        $property->setValue(null, $connections);
    }
}
