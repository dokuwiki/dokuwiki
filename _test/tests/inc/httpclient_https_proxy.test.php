<?php
require_once dirname(__FILE__) . '/httpclient_http_proxy.test.php';

class httpclient_https_proxy_test extends httpclient_http_proxy_test
{
    protected $url = 'https://httpbingo.org/user-agent';

    public function setUp(): void
    {
        // skip tests when this PHP has no SSL support
        $transports = stream_get_transports();
        if (!in_array('ssl', $transports)) {
            $this->markTestSkipped('No SSL support available.');
        }
        parent::setUp();
    }

    /**
     * The server behind the tunnel must not receive the proxy credentials
     *
     * @group internet
     */
    public function testProxyCredentials()
    {
        $http = new HTTPMockClient();
        $http->proxy_host = $this->host;
        $http->proxy_port = $this->port;
        $http->proxy_user = 'user';
        $http->proxy_pass = 'secret';

        // the server answers with the request headers it received
        $data = $http->get('https://httpbingo.org/headers');
        $this->assertFalse($data === false, $http->errorInfo());
        $this->assertStringContainsString('DokuWiki', $data, 'response content');
        $this->assertStringNotContainsStringIgnoringCase('Proxy-Authorization', $data);
    }
}
