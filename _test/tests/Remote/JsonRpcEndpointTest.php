<?php

namespace dokuwiki\test\Remote;

use dokuwiki\HTTP\HTTPClient;
use dokuwiki\JWT;
use dokuwiki\Remote\ApiCore;
use dokuwiki\test\mock\LocalHttpServer;
use DokuWikiTest;

/**
 * Requests over HTTP to lib/exe/jsonrpc.php and lib/exe/openapi.php of the test wiki
 *
 * The wiki uses the test configuration: testuser/testpass is the superuser.
 */
class JsonRpcEndpointTest extends DokuWikiTest
{
    private static LocalHttpServer $server;

    public static function setUpBeforeClass(): void
    {
        parent::setUpBeforeClass();
        self::$server = new LocalHttpServer(__DIR__ . '/httpserver/router.php', ['DOKU_TEST_TMP' => TMP_DIR]);
    }

    public static function tearDownAfterClass(): void
    {
        self::$server->stop();
        parent::tearDownAfterClass();
    }

    public function setUp(): void
    {
        parent::setUp();
        $this->configure([]);
    }

    public function tearDown(): void
    {
        @unlink(DOKU_CONF . 'local.protected.php');
        parent::tearDown();
    }

    /**
     * Configure the wiki the server runs, on top of remote access for everybody
     *
     * @param array<string, string|int> $settings
     */
    private function configure(array $settings): void
    {
        $settings += ['remote' => 1, 'remoteuser' => ''];
        $php = "<?php\n";
        foreach ($settings as $key => $value) {
            $php .= '$conf[' . var_export($key, true) . '] = ' . var_export($value, true) . ";\n";
        }
        file_put_contents(DOKU_CONF . 'local.protected.php', $php);
    }

    /**
     * @param array<string, string> $headers
     */
    private function request(
        string $path,
        string $body = '[]',
        array $headers = [],
        string $method = 'POST'
    ): HTTPClient {
        $http = new HTTPClient();
        $http->keep_alive = false;
        $http->headers = $headers + ['Content-Type' => 'application/json'];
        $http->sendRequest(self::$server->url . $path, $body, $method);
        return $http;
    }

    private function decoded(HTTPClient $http): mixed
    {
        return json_decode((string)$http->resp_body, true, 512, JSON_THROW_ON_ERROR);
    }

    /**
     * @return array{Authorization: string}
     */
    private function basicAuth(string $user, string $pass): array
    {
        return ['Authorization' => 'Basic ' . base64_encode("$user:$pass")];
    }

    public function testPublicCallWithoutLogin(): void
    {
        $http = $this->request('/lib/exe/jsonrpc.php/core.getAPIVersion');

        $this->assertSame(200, (int)$http->status);
        $this->assertIsArray($http->resp_headers);
        $this->assertSame('application/json', $http->resp_headers['content-type']);
        $this->assertSame(
            ['result' => ApiCore::API_VERSION, 'error' => ['code' => 0, 'message' => 'success']],
            $this->decoded($http)
        );
    }

    public function testJsonRpc20Request(): void
    {
        $http = $this->request('/lib/exe/jsonrpc.php', '{"jsonrpc": "2.0", "method": "core.getWikiTitle", "id": 1}');

        $this->assertSame(200, (int)$http->status);
        $this->assertSame(['id' => 1, 'jsonrpc' => '2.0', 'result' => 'My Test Wiki'], $this->decoded($http));
    }

    public function testGetIsNotAllowed(): void
    {
        $http = $this->request('/lib/exe/jsonrpc.php/core.getAPIVersion', '', [], 'GET');

        $this->assertSame(405, (int)$http->status);
        $this->assertIsArray($http->resp_headers);
        $this->assertSame('POST', $http->resp_headers['allow']);
        $this->assertSame(
            ['error' => ['code' => -32606, 'message' => 'JSON-RPC server only accepts POST requests']],
            $this->decoded($http)
        );
    }

    public function testDisabledApi(): void
    {
        $this->configure(['remote' => 0]);

        $http = $this->request('/lib/exe/jsonrpc.php/core.getAPIVersion');

        $this->assertSame(404, (int)$http->status);
        $this->assertSame(
            ['error' => ['code' => -32605, 'message' => 'JSON-RPC server not enabled']],
            $this->decoded($http)
        );
    }

    public function testCorsHeader(): void
    {
        $this->configure(['remotecors' => 'https://client.example.com']);

        $ok = $this->request('/lib/exe/jsonrpc.php/core.getAPIVersion');
        $failed = $this->request('/lib/exe/jsonrpc.php/core.getAPIVersion', '', [], 'GET');

        $this->assertIsArray($ok->resp_headers);
        $this->assertSame('https://client.example.com', $ok->resp_headers['access-control-allow-origin']);
        $this->assertIsArray($failed->resp_headers);
        $this->assertSame('https://client.example.com', $failed->resp_headers['access-control-allow-origin']);

        $this->configure([]);
        $none = $this->request('/lib/exe/jsonrpc.php/core.getAPIVersion');
        $this->assertIsArray($none->resp_headers);
        $this->assertArrayNotHasKey('access-control-allow-origin', $none->resp_headers);
    }

    public function testAnonymousUserIsUnauthorized(): void
    {
        $http = $this->request('/lib/exe/jsonrpc.php/core.whoAmI');

        $this->assertSame(401, (int)$http->status);
        $this->assertSame(
            ['error' => [
                'code' => -32603,
                'message' => "server error. not authorized to call method core.whoAmI\nNo user available",
            ]],
            $this->decoded($http)
        );
    }

    public function testAclErrorCodeIsReplaced(): void
    {
        // ApiCore throws code 111 here, the server answers with its own code
        $http = $this->request('/lib/exe/jsonrpc.php/core.getPage', '{"page": "private:secret"}');

        $this->assertSame(401, (int)$http->status);
        $this->assertSame(
            ['error' => [
                'code' => -32603,
                'message' => "server error. not authorized to call method core.getPage\n" .
                    'You are not allowed to read this page',
            ]],
            $this->decoded($http)
        );
    }

    public function testBasicAuth(): void
    {
        $http = $this->request('/lib/exe/jsonrpc.php/core.whoAmI', '[]', $this->basicAuth('testuser', 'testpass'));

        $this->assertSame(200, (int)$http->status);
        $this->assertSame(
            ['result' => [
                'login' => 'testuser',
                'name' => 'Arthur Dent',
                'mail' => 'arthur@example.com',
                'groups' => [],
                'isadmin' => true,
                'ismanager' => true,
            ], 'error' => ['code' => 0, 'message' => 'success']],
            $this->decoded($http)
        );
    }

    public function testWrongPassword(): void
    {
        $http = $this->request('/lib/exe/jsonrpc.php/core.whoAmI', '[]', $this->basicAuth('testuser', 'wrong'));

        $this->assertSame(401, (int)$http->status);
    }

    public function testBearerToken(): void
    {
        $token = $this->token('testuser');

        $http = $this->request('/lib/exe/jsonrpc.php/core.whoAmI', '[]', ['Authorization' => "Bearer $token"]);
        $this->assertSame(200, (int)$http->status);
        $this->assertSame('testuser', $this->dig($this->decoded($http), 'result', 'login'));

        $http = $this->request('/lib/exe/jsonrpc.php/core.whoAmI', '[]', ['X-DokuWiki-Token' => $token]);
        $this->assertSame(200, (int)$http->status);

        $forged = 'Bearer ' . strrev($token);
        $http = $this->request('/lib/exe/jsonrpc.php/core.whoAmI', '[]', ['Authorization' => $forged]);
        $this->assertSame(401, (int)$http->status);
    }

    /**
     * Create a token like the wiki does
     *
     * JWT::fromUser() can't be used in-process: tests sign with a fixed salt, the server with the stored one.
     */
    private function token(string $user): string
    {
        global $conf;
        $secret = bin2hex(random_bytes(32));
        io_saveFile($conf['metadir'] . '/_htcookiesalt2', $secret);

        $header = base64_encode((string)json_encode(['alg' => 'HS256', 'typ' => 'JWT']));
        $payload = base64_encode((string)json_encode(['iss' => 'dokuwiki', 'sub' => $user, 'iat' => time()]));
        $signature = base64_encode(hash_hmac('sha256', "$header.$payload", $secret, true));
        $token = "$header.$payload.$signature";
        io_saveFile(JWT::getStorageFile($user), $token);
        return $token;
    }

    public function testUserOutsideRemoteuserIsForbidden(): void
    {
        $this->configure(['remoteuser' => '@api']);

        $http = $this->request('/lib/exe/jsonrpc.php/core.getWikiTime', '[]', $this->basicAuth('testuser', 'testpass'));

        $this->assertSame(403, (int)$http->status);
        $this->assertSame(-32604, $this->dig($this->decoded($http), 'error', 'code'));
    }

    public function testOpenApiSpec(): void
    {
        $http = $this->request('/lib/exe/openapi.php?spec=1', '', [], 'GET');

        $this->assertSame(200, (int)$http->status);
        $this->assertIsArray($http->resp_headers);
        $this->assertSame('application/json', $http->resp_headers['content-type']);
        $spec = $this->decoded($http);
        $this->assertSame('3.1.0', $this->dig($spec, 'openapi'));
        $this->assertSame(self::$server->url . '/lib/exe/jsonrpc.php', $this->dig($spec, 'servers', 0, 'url'));
        $this->assertSame('core.getPage', $this->dig($spec, 'paths', '/core.getPage', 'post', 'operationId'));
    }

    public function testOpenApiExplorerListsErrorCodes(): void
    {
        $http = $this->request('/lib/exe/openapi.php', '', [], 'GET');

        $this->assertSame(200, (int)$http->status);
        $html = (string)$http->resp_body;
        $this->assertStringContainsString('spec-url="' . self::$server->url . '/lib/exe/openapi.php?spec=1"', $html);
        $this->assertStringContainsString('<tr><td>131</td><td>Empty or invalid page ID given</td></tr>', $html);
        $this->assertStringContainsString('You are currently not logged in.', $html);
    }

    /**
     * Walk down into nested arrays
     */
    private function dig(mixed $data, string|int ...$keys): mixed
    {
        foreach ($keys as $key) {
            $this->assertIsArray($data);
            $this->assertArrayHasKey($key, $data);
            $data = $data[$key];
        }
        return $data;
    }
}
