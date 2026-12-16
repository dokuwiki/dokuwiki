<?php

namespace dokuwiki\test\Remote;


use dokuwiki\Remote\RemoteException;
use dokuwiki\test\Remote\Mock\JsonRpcServer;
use PHPUnit\Framework\Attributes\DataProvider;

class JsonRpcServerTest extends \DokuWikiTest
{
    protected $server;

    function setUp(): void
    {
        parent::setUp();
        global $conf;

        $conf['remote'] = 1;
        $conf['remoteuser'] = '';
        $conf['useacl'] = 0;

        $this->server = new JsonRpcServer();
    }


    function testFullArgs()
    {
        $_SERVER['CONTENT_TYPE'] = 'application/json';
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['PATH_INFO'] = '/wiki.twoArgWithDefaultArg';

        $positional = json_encode(['arg1', 'arg2']);
        $named = json_encode(['string1' => 'arg1', 'string2' => 'arg2']);
        $expect = json_encode(['arg1', 'arg2']);

        $response = json_encode($this->server->serve($positional)['result']);
        $this->assertJsonStringEqualsJsonString($expect, $response);

        $response = json_encode($this->server->serve($named)['result']);
        $this->assertJsonStringEqualsJsonString($expect, $response);
    }

    function testDefaultArgs()
    {
        $_SERVER['CONTENT_TYPE'] = 'application/json';
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['PATH_INFO'] = '/wiki.twoArgWithDefaultArg';

        $positional = json_encode(['arg1']);
        $named = json_encode(['string1' => 'arg1']);
        $expect = json_encode(['arg1', 'default']);

        $response = json_encode($this->server->serve($positional)['result']);
        $this->assertJsonStringEqualsJsonString($expect, $response);

        $response = json_encode($this->server->serve($named)['result']);
        $this->assertJsonStringEqualsJsonString($expect, $response);
    }

    function testStructResponse()
    {
        $_SERVER['CONTENT_TYPE'] = 'application/json';
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['PATH_INFO'] = '/wiki.getStructuredData';

        $expect = json_encode([
            'type' => 'internal',
            'page' => 'wiki:dokuwiki',
            'href' => 'https://www.dokuwiki.org/wiki:dokuwiki'
        ]);

        $response = json_encode($this->server->serve('[]')['result']);
        $this->assertJsonStringEqualsJsonString($expect, $response);
    }

    function testAccessDeniedMessage()
    {
        $_SERVER['CONTENT_TYPE'] = 'application/json';
        $_SERVER['REQUEST_METHOD'] = 'POST';
        $_SERVER['PATH_INFO'] = '/wiki.accessDeniedMethod';

        $this->expectException(RemoteException::class);
        $this->expectExceptionMessage(
            "server error. not authorized to call method wiki.accessDeniedMethod\nyou may not do this"
        );
        $this->server->serve('[]');
    }

    /**
     * Answer a request the way lib/exe/jsonrpc.php does
     *
     * @return array{status: int|bool, body: mixed} HTTP status and the decoded JSON response
     */
    private function respond(
        string $body,
        string $path = '',
        string $method = 'POST',
        string $contentType = 'application/json'
    ): array {
        $_SERVER['REQUEST_METHOD'] = $method;
        $_SERVER['CONTENT_TYPE'] = $contentType;
        $_SERVER['PATH_INFO'] = $path;
        http_response_code(200);

        $server = new JsonRpcServer();
        try {
            $result = $server->serve($body);
        } catch (\Throwable $e) {
            $result = $server->returnError($e);
        }

        return [
            'status' => http_response_code(),
            'body' => json_decode(json_encode($result, JSON_THROW_ON_ERROR), true, 512, JSON_THROW_ON_ERROR),
        ];
    }

    public function testDisabledApiAnswers404(): void
    {
        global $conf;
        $conf['remote'] = 0;

        $this->assertSame(
            ['status' => 404, 'body' => ['error' => ['code' => -32605, 'message' => 'JSON-RPC server not enabled']]],
            $this->respond('[]', '/wiki.stringTestMethod')
        );
    }

    public function testOnlyPostIsAccepted(): void
    {
        $this->assertSame(
            [
                'status' => 405,
                'body' => ['error' => ['code' => -32606, 'message' => 'JSON-RPC server only accepts POST requests']],
            ],
            $this->respond('[]', '/wiki.stringTestMethod', 'GET')
        );
    }

    /**
     * @return array<string, array{string, int}>
     */
    public static function provideContentTypes(): array
    {
        return [
            'json' => ['application/json', 200],
            'json with charset' => ['application/json; charset=utf-8', 200],
            'upper case' => ['Application/JSON', 200],
            'form data' => ['application/x-www-form-urlencoded', 415],
            'missing' => ['', 415],
            'json suffix' => ['application/vnd.api+json', 415],
        ];
    }

    #[DataProvider('provideContentTypes')]
    public function testContentType(string $contentType, int $status): void
    {
        $response = $this->respond('[]', '/wiki.stringTestMethod', 'POST', $contentType);

        $this->assertSame($status, $response['status']);
        if ($status === 415) {
            $this->assertSame(
                ['error' => ['code' => -32606, 'message' => 'JSON-RPC server only accepts application/json requests']],
                $response['body']
            );
        } else {
            $this->assertSame(
                ['result' => 'success', 'error' => ['code' => 0, 'message' => 'success']],
                $response['body']
            );
        }
    }

    public function testInvalidJsonAnswers400(): void
    {
        $this->assertSame(
            [
                'status' => 400,
                'body' => ['error' => ['code' => -32700, 'message' => 'JSON-RPC server only accepts valid JSON']],
            ],
            $this->respond('{"broken": ', '/wiki.stringTestMethod')
        );
    }

    public function testEmptyBodyCallsWithoutArguments(): void
    {
        // an empty body makes the server read php://input, which is empty on the CLI
        $this->assertSame(
            ['status' => 200, 'body' => ['result' => 'success', 'error' => ['code' => 0, 'message' => 'success']]],
            $this->respond('', '/wiki.stringTestMethod')
        );
    }

    public function testSimplifiedRequestTakesMethodFromPath(): void
    {
        $this->assertSame(
            ['status' => 200, 'body' => ['result' => ['a', 'b'], 'error' => ['code' => 0, 'message' => 'success']]],
            $this->respond('{"string": "a", "int": "b"}', '//wiki.twoArgMethod/')
        );
    }

    /**
     * Requests with a "method" member are JSON-RPC requests; the path is ignored then
     *
     * @return array<string, array{array<string, mixed>, array<string, mixed>}>
     */
    public static function provideJsonRpcVersions(): array
    {
        return [
            '1.0' => [
                ['method' => 'wiki.twoArgMethod', 'params' => ['a', 1], 'id' => 1],
                ['id' => 1, 'result' => ['a', 1], 'error' => null],
            ],
            '1.1' => [
                [
                    'version' => '1.1',
                    'method' => 'wiki.twoArgMethod',
                    'params' => ['string' => 'a', 'int' => 1],
                    'id' => 'x',
                ],
                ['id' => 'x', 'version' => '1.1', 'result' => ['a', 1], 'error' => null],
            ],
            '2.0' => [
                ['jsonrpc' => '2.0', 'method' => 'wiki.twoArgMethod', 'params' => ['a', 1], 'id' => 7],
                ['id' => 7, 'jsonrpc' => '2.0', 'result' => ['a', 1]],
            ],
            '2.0 notification without id' => [
                ['jsonrpc' => '2.0', 'method' => 'wiki.stringTestMethod'],
                ['jsonrpc' => '2.0', 'result' => 'success'],
            ],
            '1.0 without params' => [
                ['method' => 'wiki.stringTestMethod', 'id' => null],
                ['result' => 'success', 'error' => null],
            ],
        ];
    }

    /**
     * @param array<string, mixed> $request
     * @param array<string, mixed> $expected
     */
    #[DataProvider('provideJsonRpcVersions')]
    public function testJsonRpcVersions(array $request, array $expected): void
    {
        $this->assertSame(
            ['status' => 200, 'body' => $expected],
            $this->respond(json_encode($request, JSON_THROW_ON_ERROR), '/wiki.intTestMethod')
        );
    }

    public function testErrorResponseDropsJsonRpcMembers(): void
    {
        // JSON-RPC 2.0 wants "jsonrpc" and "id" in error responses too, the server leaves them out
        $request = ['jsonrpc' => '2.0', 'method' => 'does.notExist', 'id' => 3];

        $this->assertSame(
            ['status' => 400, 'body' => ['error' => ['code' => -32601, 'message' => 'Method does not exist']]],
            $this->respond(json_encode($request, JSON_THROW_ON_ERROR))
        );
    }

    /**
     * @return array<string, array{string, string, int, int, non-empty-string}>
     */
    public static function provideErrors(): array
    {
        return [
            'unknown method' => ['/does.notExist', '[]', 400, -32601, 'Method does not exist'],
            'missing positional argument' => [
                '/wiki.twoArgMethod',
                '["a"]',
                400,
                -32602,
                'Too few arguments',
            ],
            'missing named argument' => ['/wiki.twoArgMethod', '{"string": "a"}', 400, -32602, 'Missing argument int'],
            'remote exception keeps its code' => ['/wiki.remoteExceptionMethod', '[]', 400, 121, 'no such thing'],
        ];
    }

    /**
     * @param non-empty-string $message
     */
    #[DataProvider('provideErrors')]
    public function testErrors(string $path, string $body, int $status, int $code, string $message): void
    {
        $response = $this->respond($body, $path);

        $this->assertSame($status, $response['status']);
        $this->assertIsArray($response['body']);
        $this->assertSame(['error'], array_keys($response['body']));
        $this->assertIsArray($response['body']['error']);
        $this->assertSame($code, $response['body']['error']['code']);
        $this->assertIsString($response['body']['error']['message']);
        $this->assertStringStartsWith($message, $response['body']['error']['message']);
    }

    public function testUnexpectedExceptionIsLoggedAndAnswers400(): void
    {
        $this->expectLogMessage('RuntimeException: kaboom');

        $this->assertSame(
            ['status' => 400, 'body' => ['error' => ['code' => -32603, 'message' => 'kaboom']]],
            $this->respond('[]', '/wiki.throwingMethod')
        );
    }

    public function testAccessDeniedForAnonymousAnswers401(): void
    {
        unset($_SERVER['REMOTE_USER']);

        $this->assertSame(
            [
                'status' => 401,
                'body' => ['error' => [
                    'code' => -32603,
                    'message' => "server error. not authorized to call method wiki.accessDeniedMethod\n" .
                        'you may not do this',
                ]],
            ],
            $this->respond('[]', '/wiki.accessDeniedMethod')
        );
    }

    public function testAccessDeniedForUserAnswers403(): void
    {
        $_SERVER['REMOTE_USER'] = 'jane';

        // the code of the AccessDeniedException (114) is replaced
        $this->assertSame(
            [
                'status' => 403,
                'body' => ['error' => [
                    'code' => -32604,
                    'message' => "server error. forbidden to call method wiki.accessDeniedMethod\nyou may not do this",
                ]],
            ],
            $this->respond('[]', '/wiki.accessDeniedMethod')
        );
    }

    public function testUserOutsideRemoteuserIsForbidden(): void
    {
        global $conf, $USERINFO;
        $conf['useacl'] = 1;
        $conf['remoteuser'] = '@api';
        $_SERVER['REMOTE_USER'] = 'jane';
        $USERINFO = ['name' => 'Jane', 'mail' => 'jane@example.com', 'grps' => ['user']];

        $this->assertSame(
            [
                'status' => 403,
                'body' => ['error' => [
                    'code' => -32604,
                    'message' => "server error. forbidden to call method wiki.stringTestMethod\n" .
                        'API access is restricted to the users and groups configured in the remoteuser setting',
                ]],
            ],
            $this->respond('[]', '/wiki.stringTestMethod')
        );

        $USERINFO['grps'][] = 'api';
        $this->assertSame(200, $this->respond('[]', '/wiki.stringTestMethod')['status']);
    }

    public function testUnsetRemoteuserDisablesTheApi(): void
    {
        global $conf;
        $conf['remoteuser'] = '!!not set!!';
        unset($_SERVER['REMOTE_USER']);

        $this->assertSame(
            [
                'status' => 401,
                'body' => ['error' => [
                    'code' => -32603,
                    'message' => "server error. not authorized to call method wiki.publicCall\n" .
                        'The API is not enabled in the configuration',
                ]],
            ],
            $this->respond('[]', '/wiki.publicCall')
        );
    }

    public function testReturnErrorReplacesCodeZero(): void
    {
        $server = new JsonRpcServer();

        $this->assertSame(
            ['error' => ['code' => 1, 'message' => 'oops']],
            $server->returnError(new \RuntimeException('oops'))
        );
    }
}
