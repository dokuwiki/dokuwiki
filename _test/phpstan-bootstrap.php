<?php

// Autoloading and the constants that inc/init.php sets up at runtime
if (!defined('DOKU_INC')) define('DOKU_INC', dirname(__DIR__) . '/');
require_once DOKU_INC . 'vendor/autoload.php';
require_once DOKU_INC . 'inc/load.php';
