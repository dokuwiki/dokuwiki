<?php

namespace dokuwiki\test\Remote\OpenApiDoc;

use dokuwiki\Remote\Api;
use dokuwiki\Remote\ApiCore;
use dokuwiki\Remote\OpenApiDoc\OpenAPIGenerator;
use dokuwiki\Remote\OpenApiDoc\Type;
use dokuwiki\test\Remote\Mock\DocumentedApiCore;
use DokuWikiTest;

class OpenAPIGeneratorTest extends DokuWikiTest
{
    /**
     * Generate the spec for the real API
     *
     * @return array<mixed>
     */
    private function realSpec(): array
    {
        $spec = json_decode((new OpenAPIGenerator())->generate(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertIsArray($spec);
        return $spec;
    }

    /**
     * Generate the spec with the calls of DocumentedApiCore as core methods
     *
     * @return array<mixed>
     */
    private function documentedSpec(): array
    {
        $generator = new class extends OpenAPIGenerator {
            public function __construct()
            {
                parent::__construct();
                $this->api->getCoreMethods(new DocumentedApiCore());
            }
        };
        $spec = json_decode($generator->generate(), true, 512, JSON_THROW_ON_ERROR);
        $this->assertIsArray($spec);
        return $spec;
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

    /**
     * The definition of the given API method
     *
     * @param array<mixed> $spec
     */
    private function operation(array $spec, string $method): mixed
    {
        return $this->dig($spec, 'paths', '/' . $method, 'post');
    }

    /**
     * The schema of the result member of the given API method
     *
     * @param array<mixed> $spec
     */
    private function resultSchema(array $spec, string $method): mixed
    {
        return $this->dig(
            $this->operation($spec, $method),
            'responses',
            200,
            'content',
            'application/json',
            'schema',
            'properties',
            'result'
        );
    }

    public function testDocumentFrame(): void
    {
        $spec = $this->realSpec();

        $this->assertSame('3.1.0', $spec['openapi']);
        $this->assertSame(
            [
                'title' => 'DokuWiki API',
                'description' => 'The DokuWiki API OpenAPI specification',
                'version' => (string)ApiCore::API_VERSION,
                'x-locale' => 'en-US',
            ],
            $spec['info']
        );
        $this->assertSame([['url' => getBaseURL(true) . 'lib/exe/jsonrpc.php']], $spec['servers']);
        $this->assertSame(
            [
                'basicAuth' => ['type' => 'http', 'scheme' => 'basic'],
                'jwt' => ['type' => 'http', 'scheme' => 'bearer', 'bearerFormat' => 'JWT'],
            ],
            $this->dig($spec, 'components', 'securitySchemes')
        );
        $this->assertSame([['basicAuth' => []], ['jwt' => []]], $spec['security']);
    }

    public function testEveryApiMethodIsAPostPath(): void
    {
        $spec = $this->realSpec();

        $expected = array_map(static fn($method) => '/' . $method, array_keys((new Api())->getMethods()));
        $paths = $this->dig($spec, 'paths');
        $this->assertIsArray($paths);
        $actual = array_keys($paths);
        sort($expected);
        sort($actual);
        $this->assertSame($expected, $actual);
        $this->assertContains('/core.getPage', $actual);
        $this->assertContains('/plugin.acl.addAcl', $actual);

        foreach ($paths as $path => $definition) {
            $this->assertSame(['post'], array_keys((array)$definition), $path);
            $this->assertSame(substr((string)$path, 1), $this->dig($definition, 'post', 'operationId'));
        }
    }

    public function testCoreMethodDefinition(): void
    {
        $operation = $this->operation($this->realSpec(), 'core.getPage');

        $this->assertSame('core.getPage', $this->dig($operation, 'operationId'));
        $this->assertSame("Get a wiki page's syntax", $this->dig($operation, 'summary'));
        $this->assertSame(['Pages'], $this->dig($operation, 'tags'));
        $description = $this->dig($operation, 'description');
        $this->assertIsString($description);
        $this->assertStringStartsWith('Returns the syntax of the given page.', $description);
        $this->assertArrayNotHasKey('security', (array)$operation);
        $this->assertArrayNotHasKey('deprecated', (array)$operation);

        $this->assertSame(
            [
                'required' => true,
                'content' => [
                    'application/json' => [
                        'schema' => [
                            'type' => 'object',
                            'required' => ['page'],
                            'properties' => [
                                'page' => [
                                    'description' => 'wiki page id',
                                    'examples' => ['playground:playground'],
                                    'type' => 'string',
                                ],
                                'rev' => [
                                    'description' => 'Revision timestamp to access an older revision [_default: `0`_]',
                                    'examples' => [0],
                                    'type' => 'integer',
                                ],
                            ],
                        ],
                    ],
                ],
            ],
            $this->dig($operation, 'requestBody')
        );

        $schema = $this->dig($operation, 'responses', 200, 'content', 'application/json', 'schema');
        $this->assertSame('object', $this->dig($schema, 'type'));
        $this->assertSame(
            ['description' => 'the syntax of the page', 'examples' => ['some-result'], 'type' => 'string'],
            $this->dig($schema, 'properties', 'result')
        );
        $this->assertSame(
            [
                'type' => 'object',
                'description' => 'Error object in case of an error',
                'properties' => [
                    'code' => ['type' => 'integer', 'description' => 'The error code', 'examples' => [0]],
                    'message' => ['type' => 'string', 'description' => 'The error message', 'examples' => ['Success']],
                ],
            ],
            $this->dig($schema, 'properties', 'error')
        );
    }

    public function testPublicMethodNeedsNoAuthentication(): void
    {
        $operation = $this->operation($this->realSpec(), 'core.getAPIVersion');

        // an empty security requirement object: no authentication needed
        $this->assertSame([[]], $this->dig($operation, 'security'));
        $description = $this->dig($operation, 'description');
        $this->assertIsString($description);
        $this->assertStringStartsWith(
            "This method is public and does not require authentication. \n\nThis is the version of the DokuWiki API.",
            $description
        );
        // a body is still required, so clients send the JSON content type
        $this->assertSame(
            ['type' => 'null'],
            $this->dig($operation, 'requestBody', 'content', 'application/json', 'schema')
        );
        $this->assertSame(
            ['description' => '', 'examples' => [42], 'type' => 'integer'],
            $this->resultSchema($this->realSpec(), 'core.getAPIVersion')
        );
    }

    public function testPluginMethodsAreTaggedAsPlugins(): void
    {
        $operation = $this->operation($this->realSpec(), 'plugin.acl.addAcl');

        $this->assertSame(['Plugins'], $this->dig($operation, 'tags'));
        $this->assertSame(
            ['scope', 'user', 'level'],
            $this->dig($operation, 'requestBody', 'content', 'application/json', 'schema', 'required')
        );
    }

    public function testLinksAndDescription(): void
    {
        $operation = $this->operation($this->documentedSpec(), 'test.ping');

        $this->assertSame('Ping the wiki', $this->dig($operation, 'summary'));
        $this->assertSame(['Info'], $this->dig($operation, 'tags'));
        $this->assertSame(
            "Answers with a pong.\n\n**See also:**" .
            "\n\n* [Devel Jsonrpc Core Calls](https://www.dokuwiki.org/devel:jsonrpc#core_calls)" .
            "\n\n* https://example.com/elsewhere",
            $this->dig($operation, 'description')
        );
        $this->assertSame(
            ['description' => 'the pong', 'examples' => ['some-result'], 'type' => 'string'],
            $this->resultSchema($this->documentedSpec(), 'test.ping')
        );
    }

    public function testDeprecatedMethod(): void
    {
        $operation = $this->operation($this->documentedSpec(), 'test.oldPing');

        $this->assertTrue($this->dig($operation, 'deprecated'));
        $this->assertSame(
            "**This method is deprecated.** use test.ping instead\n\n",
            $this->dig($operation, 'description')
        );
        // a call without category gets an empty tag
        $this->assertSame([''], $this->dig($operation, 'tags'));
        $this->assertSame(
            ['description' => '', 'examples' => [true], 'type' => 'boolean'],
            $this->resultSchema($this->documentedSpec(), 'test.oldPing')
        );
    }

    public function testPublicFlagKeepsTheDocumentation(): void
    {
        $operation = $this->operation($this->documentedSpec(), 'test.publicPing');

        $this->assertSame([[]], $this->dig($operation, 'security'));
        $this->assertSame('Ping the wiki', $this->dig($operation, 'summary'));
    }

    public function testArgumentSchemas(): void
    {
        $operation = $this->operation($this->documentedSpec(), 'test.links');
        $this->assertSame(['Page Links'], $this->dig($operation, 'tags'));

        $schema = $this->dig($operation, 'requestBody', 'content', 'application/json', 'schema');
        $this->assertSame(['page'], $this->dig($schema, 'required'));

        $properties = $this->dig($schema, 'properties');
        $this->assertIsArray($properties);
        $timestamp = $this->dig($properties, 'timestamp', 'examples', 0);
        $this->assertIsInt($timestamp);
        $this->assertLessThan(time(), $timestamp);
        unset($properties['timestamp']);

        $this->assertSame(
            [
                'page' => [
                    'description' => 'page to look at',
                    'examples' => ['playground:playground'],
                    'type' => 'string',
                ],
                'media' => [
                    'description' => 'a media file [_default: `""`_]',
                    'examples' => ['wiki:dokuwiki-128.png'],
                    'type' => 'string',
                ],
                'rev' => ['description' => 'revision [_default: `0`_]', 'examples' => [0], 'type' => 'integer'],
                // numbers get an empty object as example
                'ratio' => ['description' => 'a ratio [_default: `0.5`_]', 'examples' => [[]], 'type' => 'number'],
                'flag' => ['description' => 'a flag [_default: `false`_]', 'examples' => [true], 'type' => 'boolean'],
                'tags' => [
                    'description' => 'some tags [_default: `[]`_]',
                    'examples' => [['some-tags', 'other-tags']],
                    'type' => 'array',
                    'items' => ['type' => 'string'],
                ],
                // a null default is not shown
                'anything' => ['description' => 'whatever', 'examples' => ['some-anything'], 'type' => 'string'],
                'limit' => [
                    'description' => 'at most this many [_default: `10`_]',
                    'examples' => [42],
                    'type' => 'integer',
                ],
            ],
            $properties
        );
    }

    public function testObjectResultsListTheirProperties(): void
    {
        $this->assertSame(
            [
                'description' => 'the links found',
                'examples' => [['some-result', 'other-result']],
                'type' => 'array',
                'items' => [
                    'type' => 'object',
                    'properties' => [
                        'type' => [
                            'description' => 'The type of this link: `internal`, `external` or `interwiki`',
                            'type' => 'string',
                        ],
                        'page' => [
                            'description' => 'The wiki page this link points to, same as `href` for external links',
                            'type' => 'string',
                        ],
                        'href' => ['description' => 'A hyperlink pointing to the linked target', 'type' => 'string'],
                    ],
                ],
            ],
            $this->resultSchema($this->documentedSpec(), 'test.links')
        );
    }

    public function testTypeToSchemaForUnknownClass(): void
    {
        $this->assertSame(['type' => 'object'], (new OpenAPIGenerator())->typeToSchema(new Type('\does\not\Exist')));
    }

    public function testErrorCodes(): void
    {
        $codes = (new OpenAPIGenerator())->getErrorCodes();

        $sorted = $codes;
        usort($sorted, static fn($a, $b) => (int)$a['code'] <=> (int)$b['code']);
        $this->assertSame($sorted, $codes);

        $byCode = [];
        foreach ($codes as $code) {
            $byCode[$code['code']][$code['message']] = true;
        }
        // each code stands for one message
        $this->assertSame(
            [
                111 => ['You are not allowed to $permission this page'],
                114 => ['Only admins are allowed to check ACL for other users'],
                121 => ['The requested page (revision) does not exist'],
                131 => ['Empty or invalid page ID given'],
                132 => ['Refusing to write an empty new wiki page'],
                133 => ['The page is currently locked'],
                134 => ['The page content was blocked by the spam filter'],
                211 => ['You are not allowed to read this media file'],
                212 => ['You are not allowed to delete this media file'],
                221 => ['The requested media file (revision) does not exist'],
                231 => ['Empty or invalid media ID given'],
                232 => ['Media file is still referenced'],
                233 => ['Failed to delete media file'],
                234 => ['Invalid base64 encoded data'],
                235 => ['Empty file given'],
                236 => ['Failed to save media: '],
            ],
            array_map(array_keys(...), $byCode)
        );

        $this->assertContains(
            [
                'line' => $codes[0]['line'],
                'exception' => 'AccessDeniedException',
                'method' => 'checkPage',
                'code' => '111',
                'message' => 'You are not allowed to $permission this page',
            ],
            $codes
        );
        $this->assertSame('saveMedia', $codes[count($codes) - 1]['method']);

        // the line is counted from 0
        $lines = (array)file(DOKU_INC . 'inc/Remote/ApiCore.php');
        foreach ($codes as $code) {
            $this->assertStringContainsString('throw new ' . $code['exception'], (string)$lines[$code['line']]);
        }
    }
}
