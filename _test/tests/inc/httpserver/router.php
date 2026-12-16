<?php

/**
 * Router for dokuwiki\test\mock\LocalHttpServer, answers with fixed responses per path
 */

$uri = $_SERVER['REQUEST_URI'] ?? '';
$path = parse_url(is_string($uri) ? $uri : '', PHP_URL_PATH);

switch ($path) {
    case '/text':
        header('Content-Type: text/plain');
        echo 'downloaded text';
        break;
    case '/attachment':
        header('Content-Type: text/plain');
        header('Content-Disposition: attachment; filename="sub/report.txt"');
        echo 'attached text';
        break;
    case '/image.png':
        header('Content-Type: image/png');
        readfile(__DIR__ . '/../../../data/media/wiki/kind_zu_katze.png');
        break;
    case '/fake.png':
        header('Content-Type: image/png');
        echo 'not an image';
        break;
    case '/page.png':
        header('Content-Type: text/html');
        echo '<html></html>';
        break;
    default:
        http_response_code(404);
        echo 'not found';
}
