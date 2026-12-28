<?php

/**
 * XMLRPC API backend
 */

use dokuwiki\Remote\XmlRpcServer;
use dokuwiki\Session;

if (!defined('DOKU_INC')) define('DOKU_INC', __DIR__ . '/../../');

require_once(DOKU_INC . 'inc/init.php');
Session::getInstance()->close();

$server = new XmlRpcServer(true);
try {
    $server->serve();
} catch (\Throwable $e) {
    $server->error($e->getCode() ?: 1, $e->getMessage());
}
