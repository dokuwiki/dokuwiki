<?php

namespace dokuwiki\test\mock;

use RuntimeException;

/**
 * PHP's built-in web server on a free local port, for tests of code that downloads over HTTP
 *
 * Start it in setUpBeforeClass() and stop it in tearDownAfterClass().
 */
class LocalHttpServer
{
    /** @var resource */
    private $process;

    /** base URL without trailing slash, e.g. http://127.0.0.1:12345 */
    public readonly string $url;

    /**
     * @param string $router path of the router script that answers all requests
     * @param array<string, string> $env environment variables added for the server
     */
    public function __construct(string $router, array $env = [])
    {
        $socket = stream_socket_server('tcp://127.0.0.1:0');
        if ($socket === false) throw new RuntimeException('no free port');
        $address = (string)stream_socket_get_name($socket, false);
        fclose($socket);
        $this->url = 'http://' . $address;

        // no auto_prepend_file, the Docker image's would point DOKU_TMP_DATA to the dev wiki
        $command = [PHP_BINARY, '-d', 'auto_prepend_file=', '-S', $address, $router];
        $null = DIRECTORY_SEPARATOR === '\\' ? 'NUL' : '/dev/null';
        $process = proc_open(
            $command,
            [['pipe', 'r'], ['file', $null, 'w'], ['file', $null, 'w']],
            $pipes,
            null,
            $env === [] ? null : $env + getenv()
        );
        if ($process === false) throw new RuntimeException('could not start the web server');
        $this->process = $process;

        for ($try = 0; $try < 100; $try++) {
            $connection = @stream_socket_client("tcp://$address", $errno, $errstr, 0.1);
            if ($connection !== false) {
                fclose($connection);
                return;
            }
            usleep(50000);
        }
        $this->stop();
        throw new RuntimeException('the web server did not start');
    }

    public function stop(): void
    {
        if (is_resource($this->process)) {
            proc_terminate($this->process);
            proc_close($this->process);
        }
    }
}
