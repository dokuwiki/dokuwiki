<?php

use dokuwiki\Remote\JsonRpcServer;
use dokuwiki\Session;

if (!defined('DOKU_INC')) define('DOKU_INC', __DIR__ . '/../../');

require_once(DOKU_INC . 'inc/init.php');
Session::getInstance()->close();

header('Content-Type: application/json');

$server = new JsonRpcServer();
try {
    $result = $server->serve();
} catch (\Throwable $e) {
    $result = $server->returnError($e);
}

echo json_encode($result, JSON_THROW_ON_ERROR);
