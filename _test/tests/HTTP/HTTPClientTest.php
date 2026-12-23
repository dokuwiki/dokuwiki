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
        $this->setConnections(['example.com:80' => $client, 'proxy.example.com:8080' => $client]);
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
     * @return array[] [proxy exceptions, request has the proxy credentials]
     */
    public static function provideProxyExceptions()
    {
        return [
            'proxy' => ['', true],
            'excluded host' => ['\/\/example\.com', false],
        ];
    }

    /**
     * Only the proxy gets the proxy credentials
     *
     * @dataProvider provideProxyExceptions
     */
    public function testProxyAuthorization($except, $expected)
    {
        $this->http->proxy_host = 'proxy.example.com';
        $this->http->proxy_user = 'user';
        $this->http->proxy_pass = 'secret';
        $this->http->proxy_except = $except;
        fwrite($this->server, self::RESPONSE);

        $this->assertSame('ok', $this->http->get('http://example.com/'), $this->http->error);
        $this->assertSame(
            $expected,
            str_contains(stream_get_contents($this->server), 'Proxy-Authorization: Basic ' . base64_encode('user:secret'))
        );
    }

    /**
     * The server behind a CONNECT tunnel does not get the proxy credentials
     */
    public function testProxyAuthorizationInTunnel()
    {
        $proxy = stream_socket_server('tcp://127.0.0.1:0');

        $http = new class ($proxy, self::RESPONSE) extends HTTPClient {
            /** @var resource proxy side of the connection */
            public $tunnel;

            /**
             * @param resource $proxy listening socket of the proxy
             * @param string $response response of the server behind the tunnel
             */
            public function __construct(protected $proxy, protected $response)
            {
                parent::__construct();
            }

            /**
             * Simulate an established tunnel without encryption
             *
             * @inheritdoc
             */
            protected function ssltunnel(&$socket, &$requesturl)
            {
                $this->tunnel = stream_socket_accept($this->proxy, 1);
                fwrite($this->tunnel, $this->response);
                $requesturl = '/';
                return true;
            }
        };
        $http->timeout = 1;
        $http->proxy_host = '127.0.0.1';
        $http->proxy_port = parse_url('tcp://' . stream_socket_get_name($proxy, false), PHP_URL_PORT);
        $http->proxy_user = 'user';
        $http->proxy_pass = 'secret';

        $this->assertSame('ok', $http->get('https://example.com/'), $http->error);
        $request = stream_get_contents($http->tunnel);
        $this->assertStringStartsWith('GET / HTTP/1.0', $request);
        $this->assertStringNotContainsString('Proxy-Authorization', $request);
    }

    /**
     * @return array[] [response version, connection headers, connection is kept]
     */
    public static function provideConnectionHeaders()
    {
        return [
            'close' => ['1.1', "Connection: close\r\n", false],
            'capitalized close' => ['1.1', "Connection: Close\r\n", false],
            'close in list' => ['1.1', "Connection: foo, close\r\n", false],
            'close in second header' => ['1.1', "Connection: foo\r\nConnection: close\r\n", false],
            '1.1 without header' => ['1.1', '', true],
            '1.1 keep-alive' => ['1.1', "Connection: Keep-Alive\r\n", true],
            '1.0 without header' => ['1.0', '', false],
            '1.0 keep-alive' => ['1.0', "Connection: keep-alive\r\n", true],
        ];
    }

    /**
     * @dataProvider provideConnectionHeaders
     */
    public function testConnectionHeader($version, $header, $expected)
    {
        fwrite($this->server, "HTTP/$version 200 OK\r\nContent-Length: 2\r\n$header\r\nok");

        $this->assertSame('ok', $this->http->get('http://example.com/'), $this->http->error);
        $this->assertSame($expected, $this->isKept());
    }

    /**
     * Connections to a proxy are closed after the response
     */
    public function testProxy()
    {
        $this->http->proxy_host = 'proxy.example.com';
        fwrite($this->server, self::RESPONSE);

        $this->assertSame('ok', $this->http->get('http://example.com/'), $this->http->error);
        $this->assertStringContainsString("Connection: Close\r\n", stream_get_contents($this->server));
        $this->assertFalse($this->isKept('proxy.example.com:8080'));
    }

    /**
     * Interim responses come before the final response
     */
    public function testInterimResponses()
    {
        fwrite(
            $this->server,
            "HTTP/1.1 100 Continue\r\n\r\nHTTP/1.1 103 Early Hints\r\nLink: </a.css>\r\n\r\n" . self::RESPONSE
        );

        $this->assertSame('ok', $this->http->get('http://example.com/'), $this->http->error);
        $this->assertEquals(200, $this->http->status);
        $this->assertArrayNotHasKey('link', $this->http->resp_headers);
    }

    /**
     * @return array[] [trailer section]
     */
    public static function provideTrailers()
    {
        return [
            'no trailer' => [''],
            'trailers' => ["X-First: 1\r\nX-Second: 2\r\n"],
        ];
    }

    /**
     * @dataProvider provideTrailers
     */
    public function testChunkedResponse($trailer)
    {
        fwrite(
            $this->server,
            "HTTP/1.1 200 OK\r\nTransfer-Encoding: chunked\r\n\r\n5\r\nfirst\r\n0\r\n$trailer\r\n" . self::RESPONSE
        );

        $this->assertSame('first', $this->http->get('http://example.com/'), $this->http->error);
        $this->assertSame('ok', $this->http->get('http://example.com/'), $this->http->error);
    }

    /**
     * A missing end of the message does not matter when the connection is not reused
     */
    public function testChunkedResponseWithoutEnd()
    {
        fwrite(
            $this->server,
            "HTTP/1.1 200 OK\r\nTransfer-Encoding: chunked\r\nConnection: close\r\n\r\n2\r\nok\r\n0\r\n"
        );

        $this->assertSame('ok', $this->http->get('http://example.com/'), $this->http->error);
    }

    /**
     * A connection with unread data can not be reused
     */
    public function testTruncatedChunkedResponse()
    {
        $this->http->max_bodysize = 3;
        $this->http->max_bodysize_abort = false;
        fwrite($this->server, "HTTP/1.1 200 OK\r\nTransfer-Encoding: chunked\r\n\r\n5\r\nfirst\r\n0\r\n\r\n");

        $this->assertSame('fir', $this->http->get('http://example.com/'));
        $this->assertFalse($this->isKept());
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
