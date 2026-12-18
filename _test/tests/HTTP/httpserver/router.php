<?php

/**
 * Router for the HTTPClient tests, run by dokuwiki\test\mock\LocalHttpServer
 */

$uri = $_SERVER['REQUEST_URI'] ?? '';
$path = (string)parse_url(is_string($uri) ? $uri : '', PHP_URL_PATH);

if (preg_match('#^/redirect/(\d+)$#', $path, $match)) {
    $left = (int)$match[1];
    header('Location: ' . ($left > 1 ? '/redirect/' . ($left - 1) : '/echo'), true, 302);
    exit;
}

switch ($path) {
    case '/echo':
        /** @var array<string, array{name: string, type: string, tmp_name: string}> $files */
        $files = $_FILES;
        header('Content-Type: application/json');
        echo json_encode([
            'method' => $_SERVER['REQUEST_METHOD'] ?? '',
            'query' => $_GET,
            'post' => $_POST,
            'files' => array_map(static fn(array $file) => [
                'name' => $file['name'],
                'type' => $file['type'],
                'content' => file_get_contents($file['tmp_name']),
            ], $files),
            'body' => file_get_contents('php://input'),
            'user' => $_SERVER['PHP_AUTH_USER'] ?? '',
            'pass' => $_SERVER['PHP_AUTH_PW'] ?? '',
            'cookies' => $_COOKIE,
            'agent' => $_SERVER['HTTP_USER_AGENT'] ?? '',
            'referer' => $_SERVER['HTTP_REFERER'] ?? '',
            'custom' => $_SERVER['HTTP_X_CUSTOM'] ?? '',
        ]);
        break;
    case '/cookie':
        setcookie('flavour', 'chocolate');
        echo 'cookie set';
        break;
    case '/gzip':
        header('Content-Encoding: gzip');
        echo gzencode('unpacked text');
        break;
    case '/big':
        header('Content-Type: text/plain');
        echo str_repeat('x', 10000);
        break;
    case '/notmodified':
        http_response_code(304);
        break;
    default:
        http_response_code(404);
        echo 'not found';
}
