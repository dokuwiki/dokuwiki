<?php

/**
 * Stands in for the documentation wiki in DocumentationTest, run by dokuwiki\test\mock\LocalHttpServer
 *
 * Pages listed in pages.txt exist, every other page answers like a missing DokuWiki page.
 */

$uri = $_SERVER['REQUEST_URI'] ?? '';
$page = ltrim(rawurldecode((string)parse_url(is_string($uri) ? $uri : '', PHP_URL_PATH)), '/');
$pages = file(__DIR__ . '/pages.txt', FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES) ?: [];

header('Content-Type: text/html; charset=utf-8');
if (in_array($page, $pages, true)) {
    echo "<html><body><h1>$page</h1></body></html>";
} else {
    http_response_code(404);
    echo '<html><body><h1>This topic does not exist yet</h1></body></html>';
}
