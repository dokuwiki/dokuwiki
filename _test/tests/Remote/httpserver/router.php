<?php

// phpcs:disable PSR1.Files.SideEffects.FoundWithSymbols

/**
 * Router for dokuwiki\test\mock\LocalHttpServer, runs the API entry scripts against the test wiki
 *
 * The test's temporary directory is passed in the DOKU_TEST_TMP environment variable.
 */

$tmp = (string)getenv('DOKU_TEST_TMP');
define('DOKU_CONF', $tmp . '/conf/');
define('DOKU_TMP_DATA', $tmp . '/data/');

$uri = $_SERVER['REQUEST_URI'] ?? '';
$path = (string)parse_url(is_string($uri) ? $uri : '', PHP_URL_PATH);

foreach (['/lib/exe/jsonrpc.php', '/lib/exe/openapi.php'] as $script) {
    if ($path === $script || str_starts_with($path, $script . '/')) {
        $_SERVER['SCRIPT_NAME'] = $script;
        $_SERVER['PHP_SELF'] = $script;
        $_SERVER['PATH_INFO'] = substr($path, strlen($script));
        require __DIR__ . '/../../../..' . $script;
        return;
    }
}
http_response_code(404);
