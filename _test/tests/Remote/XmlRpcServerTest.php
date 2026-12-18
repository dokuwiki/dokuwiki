<?php

namespace dokuwiki\test\Remote;


use dokuwiki\test\Remote\Mock\XmlRpcServer;

class XmlRpcServerTest extends \DokuWikiTest
{
    protected $server;

    function setUp(): void
    {
        parent::setUp();
        global $conf;

        $conf['remote'] = 1;
        $conf['remoteuser'] = '';
        $conf['useacl'] = 0;

        $this->server = new XmlRpcServer(true);
    }


    function testFullArgs()
    {
        $request = <<<EOD
<?xml version="1.0"?>
<methodCall>
    <methodName>wiki.twoArgWithDefaultArg</methodName>
    <param>
        <value>
            <string>arg1</string>
        </value>
    </param>
    <param>
        <value>
            <string>arg2</string>
        </value>
    </param>
</methodCall>
EOD;

        $expected = <<<EOD
<methodResponse>
    <params>
        <param>
            <value>
                <array>
                    <data>
                        <value>
                            <string>arg1</string>
                        </value>
                        <value>
                            <string>arg2</string>
                        </value>
                    </data>
                </array>
            </value>
        </param>
    </params>
</methodResponse>
EOD;

        $_SERVER['CONTENT_TYPE'] = 'text/xml';
        $this->server->serve($request);
        $this->assertXmlStringEqualsXmlString(trim($expected), trim($this->server->output));
    }

    function testDefaultArgs()
    {
        $request = <<<EOD
<?xml version="1.0"?>
<methodCall>
    <methodName>wiki.twoArgWithDefaultArg</methodName>
    <param>
        <value>
            <string>arg1</string>
        </value>
    </param>
</methodCall>
EOD;

        $expected = <<<EOD
<methodResponse>
    <params>
        <param>
            <value>
                <array>
                    <data>
                        <value>
                            <string>arg1</string>
                        </value>
                        <value>
                            <string>default</string>
                        </value>
                    </data>
                </array>
            </value>
        </param>
    </params>
</methodResponse>
EOD;

        $_SERVER['CONTENT_TYPE'] = 'text/xml';
        $this->server->serve($request);
        $this->assertXmlStringEqualsXmlString(trim($expected), trim($this->server->output));
    }

    function testStructResponse()
    {
        $request = <<<EOD
<?xml version="1.0"?>
    <methodCall>
        <methodName>wiki.getStructuredData</methodName>
   </methodCall>
EOD;
        $expected = <<<EOD
<methodResponse>
    <params>
        <param>
            <value>
                <struct>
                    <member>
                        <name>type</name>
                        <value><string>internal</string></value>
                    </member>
                    <member>
                        <name>page</name>
                        <value><string>wiki:dokuwiki</string></value>
                    </member>
                    <member>
                        <name>href</name>
                        <value><string>https://www.dokuwiki.org/wiki:dokuwiki</string></value>
                    </member>
                </struct>
            </value>
        </param>
    </params>
</methodResponse>
EOD;

        $_SERVER['CONTENT_TYPE'] = 'text/xml';
        $this->server->serve($request);
        $this->assertXmlStringEqualsXmlString(trim($expected), trim($this->server->output));
    }

    function testAccessDeniedMessage()
    {
        $request = <<<EOD
<?xml version="1.0"?>
    <methodCall>
        <methodName>wiki.accessDeniedMethod</methodName>
   </methodCall>
EOD;

        $_SERVER['CONTENT_TYPE'] = 'text/xml';
        $this->server->serve($request);
        $this->assertStringContainsString(
            "server error. not authorized to call method wiki.accessDeniedMethod\nyou may not do this",
            $this->server->output
        );
    }

    /**
     * @param string $method the method to call
     */
    private function request(string $method): string
    {
        return '<?xml version="1.0"?><methodCall><methodName>' . $method . '</methodName></methodCall>';
    }

    public function testContentTypeIsCaseInsensitiveAndIgnoresCharset(): void
    {
        $_SERVER['CONTENT_TYPE'] = 'Application/XML; charset=utf-8';
        $this->server->serve($this->request('wiki.stringTestMethod'));

        $this->assertStringContainsString('<methodResponse>', (string)$this->server->output);
    }

    public function testOtherContentTypesAreRejected(): void
    {
        $_SERVER['CONTENT_TYPE'] = 'application/json';

        $this->expectException(\IXR\Exception\ServerException::class);
        $this->expectExceptionCode(-32606);
        $this->server->serve($this->request('wiki.stringTestMethod'));
    }

    public function testAccessDeniedWithoutLogin(): void
    {
        unset($_SERVER['REMOTE_USER']);
        http_response_code(200);
        $_SERVER['CONTENT_TYPE'] = 'text/xml';
        $this->server->serve($this->request('wiki.accessDeniedMethod'));

        $this->assertSame(401, http_response_code());
        $this->assertStringContainsString('<int>-32603</int>', (string)$this->server->output);
    }

    public function testRemoteExceptionBecomesFault(): void
    {
        $_SERVER['CONTENT_TYPE'] = 'text/xml';
        $this->server->serve($this->request('wiki.remoteExceptionMethod'));

        $this->assertStringContainsString('<int>121</int>', (string)$this->server->output);
        $this->assertStringContainsString('no such thing', (string)$this->server->output);
    }
}
