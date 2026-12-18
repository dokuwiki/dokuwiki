<?php

namespace dokuwiki\test\HTTP;

use dokuwiki\HTTP\HTTPClient;
use dokuwiki\test\mock\LocalHttpServer;
use DokuWikiTest;

/**
 * Requests against a local web server, without internet access
 */
class HTTPClientTest extends DokuWikiTest
{
    private static LocalHttpServer $server;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        self::$server = new LocalHttpServer(__DIR__ . '/httpserver/router.php');
    }

    public static function tearDownAfterClass(): void
    {
        self::$server->stop();
        parent::tearDownAfterClass();
    }

    /**
     * @return array<string, mixed>
     */
    private function json(mixed $response): array
    {
        $this->assertIsString($response);
        $data = json_decode($response, true, 512, JSON_THROW_ON_ERROR);
        $this->assertIsArray($data);
        /** @var array<string, mixed> $data */
        return $data;
    }

    public function testGetWithHeaders(): void
    {
        $http = new HTTPClient();
        $http->agent = 'TestAgent';
        $http->referer = 'http://example.com/';
        $http->headers['X-Custom'] = 'yes';

        $data = $this->json($http->get(self::$server->url . '/echo?a=1'));

        // the status is kept as the string read from the response
        $this->assertSame(200, (int)$http->status);
        $this->assertSame('GET', $data['method']);
        $this->assertSame(['a' => '1'], $data['query']);
        $this->assertSame('TestAgent', $data['agent']);
        $this->assertSame('http://example.com/', $data['referer']);
        $this->assertSame('yes', $data['custom']);
        $this->assertSame('application/json', $http->resp_headers['content-type']);
    }

    public function testDgetAddsParameters(): void
    {
        $http = new HTTPClient();
        $data = $this->json($http->dget(self::$server->url . '/echo?a=1', ['b' => 'two words']));

        $this->assertSame(['a' => '1', 'b' => 'two words'], $data['query']);
    }

    public function testPostForm(): void
    {
        $http = new HTTPClient();
        $data = $this->json($http->post(self::$server->url . '/echo', ['name' => 'Jane Doe', 'list' => ['a', 'b']]));

        $this->assertSame('POST', $data['method']);
        $this->assertSame(['name' => 'Jane Doe', 'list' => ['a', 'b']], $data['post']);
    }

    public function testPostMultipart(): void
    {
        $http = new HTTPClient();
        $http->headers['Content-Type'] = 'multipart/form-data';

        $data = $this->json($http->post(self::$server->url . '/echo', [
            'field' => 'value',
            'upload' => ['filename' => 'note.txt', 'mimetype' => 'text/plain', 'body' => 'file content'],
        ]));

        $this->assertSame(['field' => 'value'], $data['post']);
        $this->assertSame(
            ['upload' => ['name' => 'note.txt', 'type' => 'text/plain', 'content' => 'file content']],
            $data['files']
        );
    }

    public function testPostRawBody(): void
    {
        $http = new HTTPClient();
        $http->headers['Content-Type'] = 'application/json';

        $this->assertTrue($http->sendRequest(self::$server->url . '/echo', '{"a":1}', 'PUT'));
        $data = $this->json($http->resp_body);

        $this->assertSame('PUT', $data['method']);
        $this->assertSame('{"a":1}', $data['body']);
    }

    public function testBasicAuth(): void
    {
        $http = new HTTPClient();
        $http->user = 'jane';
        $http->pass = 'secret';

        $data = $this->json($http->get(self::$server->url . '/echo'));

        $this->assertSame('jane', $data['user']);
        $this->assertSame('secret', $data['pass']);
    }

    public function testRedirectsAreFollowedUpToTheLimit(): void
    {
        $http = new HTTPClient();
        $this->assertSame('GET', $this->json($http->get(self::$server->url . '/redirect/2'))['method']);
        // counted while following, reset when done
        $this->assertSame(0, $http->redirect_count);

        $http = new HTTPClient();
        $http->max_redirect = 1;
        $this->assertFalse($http->get(self::$server->url . '/redirect/3'));
        $this->assertSame('Maximum number of redirects exceeded', $http->error);
    }

    public function testCookiesAreSentBack(): void
    {
        $http = new HTTPClient();
        $this->assertSame('cookie set', $http->get(self::$server->url . '/cookie'));
        $this->assertSame('chocolate', $http->cookies['flavour']);

        $data = $this->json($http->get(self::$server->url . '/echo'));
        $this->assertSame(['flavour' => 'chocolate'], $data['cookies']);
    }

    public function testGzipIsDecoded(): void
    {
        $this->assertSame('unpacked text', (new HTTPClient())->get(self::$server->url . '/gzip'));
    }

    public function testBodySizeLimit(): void
    {
        $http = new HTTPClient();
        $http->max_bodysize = 1000;
        $this->assertFalse($http->get(self::$server->url . '/big'));
        $this->assertStringContainsString('Allowed response size exceeded', (string)$http->error);

        // without abort the body is returned and only the error is set
        $http = new HTTPClient();
        $http->max_bodysize = 1000;
        $http->max_bodysize_abort = false;
        $this->assertSame(10000, strlen((string)$http->get(self::$server->url . '/big')));
        $this->assertSame('Allowed response size exceeded', $http->error);
    }

    public function testHeaderRegexp(): void
    {
        $http = new HTTPClient();
        $http->header_regexp = '!Content-Type: image/png!';

        $this->assertFalse($http->get(self::$server->url . '/big'));
        $this->assertSame('The received headers did not match the given regexp', $http->error);
    }

    public function testErrorStatus(): void
    {
        $http = new HTTPClient();

        $this->assertFalse($http->get(self::$server->url . '/missing'));
        $this->assertSame(404, (int)$http->status);
        $this->assertSame('not found', $http->resp_body);
    }

    public function testNotModified(): void
    {
        $http = new HTTPClient();
        $this->assertFalse($http->get(self::$server->url . '/notmodified'));
        $this->assertSame('', (new HTTPClient())->get(self::$server->url . '/notmodified', true));
    }

    public function testDebugOutput(): void
    {
        $http = new HTTPClient();
        $http->debug = true;

        ob_start();
        $http->get(self::$server->url . '/echo');
        $output = (string)ob_get_clean();

        $this->assertStringContainsString('*request*', $output);
        $this->assertStringContainsString('*response body*', $output);
        $this->assertStringContainsString('GET /echo HTTP/1.0', $output);
    }
}
