<?php

// phpcs:disable PSR1.Files.SideEffects.FoundWithSymbols

/**
 * Router for dokuwiki\test\mock\LocalHttpServer, stands in for the plugin repository API and download servers
 *
 * Archives are served from the directory in the EXTENSION_TEST_DIR environment variable,
 * every request is appended to requests.log there.
 */

$dir = (string)getenv('EXTENSION_TEST_DIR');
$uri = $_SERVER['REQUEST_URI'] ?? '';
$uri = is_string($uri) ? $uri : '';
$path = (string)parse_url($uri, PHP_URL_PATH);
$method = is_string($_SERVER['REQUEST_METHOD'] ?? null) ? $_SERVER['REQUEST_METHOD'] : '';
file_put_contents("$dir/requests.log", "$method $uri\n", FILE_APPEND);

$repository = [
    'dwtestalpha' => [
        'plugin' => 'dwtestalpha',
        'name' => 'Alpha Test Plugin',
        'author' => 'Alice Example',
        'emailid' => 'b4c8d0e2f1a3',
        'description' => 'The first test plugin',
        'lastupdate' => '2026-12-01',
        'downloadurl' => 'https://example.com/download/dwtestalpha.tgz',
        'bugtracker' => 'https://example.com/alpha/issues',
        'sourcerepo' => 'https://git.example.com/alpha',
        'donationurl' => 'https://example.com/donate',
        'screenshoturl' => 'https://example.com/alpha.png',
        'thumbnailurl' => 'https://example.com/alpha_thumb.png',
        'depends' => ['dwtestbeta'],
        'similar' => ['dwtestbeta'],
        'tags' => ['test', 'alpha'],
        'types' => ['Syntax', 'Action'],
        'popularity' => 0.3,
        'compatible' => ['2025-05-14' => ['label' => 'Librarian', 'implicit' => false]],
    ],
    'dwtestbeta' => [
        'plugin' => 'dwtestbeta',
        'name' => 'Beta Test Plugin',
        'author' => 'Bob Example',
        'description' => 'The second test plugin',
        'lastupdate' => '2026-10-01',
        'downloadurl' => 'https://example.com/download/dwtestbeta.zip',
        'popularity' => 0.1,
    ],
    'dwtestinsecure' => [
        'plugin' => 'dwtestinsecure',
        'name' => 'Insecure Test Plugin',
        'author' => 'Eve Example, Mallory Example, Trudy Example',
        'description' => 'A plugin with known problems',
        'lastupdate' => '2026-09-01',
        'securityissue' => 'XSS in the toolbar',
        'securitywarning' => 'Stores passwords in plain text',
        'updatemessage' => 'Read the changelog',
        'conflicts' => ['dwtestalpha', 'not a valid id!'],
        'depends' => ['dwtestmissing', 'not a valid id!'],
        'phpmin' => '99.0',
        'popularity' => 0.2,
    ],
    'template:dwtesttpl' => [
        'plugin' => 'template:dwtesttpl',
        'name' => 'Test Template',
        'author' => 'Tina Example',
        'lastupdate' => '2026-08-01',
        'downloadurl' => 'https://example.com/download/dwtesttpl.tar',
        'popularity' => 0.01,
    ],
    'dwtestnourl' => [
        'plugin' => 'dwtestnourl',
        'name' => 'Plugin Without Download',
        'sourcerepo' => 'javascript:alert(1)',
    ],
];

header('Content-Type: text/plain');
if ($path === '/api.php') {
    if (($_GET['cmd'] ?? '') === 'ping') {
        echo '1';
    } elseif (isset($_POST['ext']) && is_array($_POST['ext'])) {
        $ids = array_map(static fn($id) => is_string($id) ? $id : '', $_POST['ext']);
        echo json_encode(array_values(array_intersect_key($repository, array_flip($ids))));
    } else {
        $query = is_string($_POST['q'] ?? null) ? $_POST['q'] : '';
        $tags = is_array($_POST['tag'] ?? null) ? $_POST['tag'] : [];
        $tags = array_map(static fn($tag) => is_string($tag) ? $tag : '', $tags);
        echo json_encode(array_values(array_filter(
            $repository,
            static fn($extension) => ($query === '' || stripos(implode(' ', [
                $extension['plugin'],
                $extension['name'],
                $extension['description'] ?? '',
            ]), $query) !== false) && array_diff($tags, $extension['tags'] ?? []) === []
        )));
    }
} elseif ($path === '/badapi.php') {
    echo 'this is not what the API answers';
} elseif ($path === '/attachment') {
    header('Content-Disposition: attachment; filename="../dwtestbeta.zip"');
    readfile("$dir/dwtestbeta.zip");
} elseif (str_starts_with($path, '/download/') && is_file("$dir/" . basename($path))) {
    readfile("$dir/" . basename($path));
} else {
    http_response_code(404);
    echo 'not found';
}
