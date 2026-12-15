<?php

// Autoloading and the constants that inc/init.php and _test/bootstrap.php set up at runtime
if (!defined('DOKU_INC')) define('DOKU_INC', dirname(__DIR__) . '/');
if (!defined('DOKU_UNITTEST')) define('DOKU_UNITTEST', __DIR__ . '/');
if (!defined('TMP_DIR')) define('TMP_DIR', sys_get_temp_dir() . '/dwtests');
if (!defined('SIMPLE_TEST')) define('SIMPLE_TEST', true);
if (!defined('DOKU_E_LEVEL')) define('DOKU_E_LEVEL', E_ALL ^ E_NOTICE);
require_once DOKU_INC . 'vendor/autoload.php';
require_once DOKU_UNITTEST . 'vendor/autoload.php';
require_once DOKU_INC . 'inc/load.php';
// test base classes, so that the DokuWiki autoloader can load plugin test classes at analysis time
foreach (['DokuWikiTest', 'TestRequest', 'TestResponse', 'TestUtils'] as $class) {
    require_once DOKU_UNITTEST . "core/$class.php";
}
