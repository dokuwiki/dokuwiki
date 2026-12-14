<?php

/**
 * Router for PHP's built-in web server.
 *
 * The built-in server ignores .htaccess, so this denies what the bundled
 * .htaccess files deny (data/, conf/, inc/, bin/, vendor/ ...) and lets the
 * server handle everything else (PHP entry points and static assets).
 */

$path = rawurldecode(parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/');
$path = '/' . ltrim(str_replace('\\', '/', $path), '/');

$denied = '#^/(data|conf|inc|bin|vendor|_test|tests|docker|node_modules|lib/plugins/[^/]+/_test)(/|$)#';
$hidden = '#(^|/)(\.|README$|VERSION$|COPYING$|composer\.(json|lock)$)#';

if (preg_match($denied, $path) || preg_match($hidden, $path) || str_contains($path, '/../')) {
    http_response_code(404);
    header('Content-Type: text/plain');
    echo "Not Found\n";
    return true;
}

return false;
