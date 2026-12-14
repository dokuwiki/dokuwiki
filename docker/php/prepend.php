<?php

/**
 * Loaded through auto_prepend_file.
 *
 * The wiki in Docker uses the test fixtures from _test/conf, whose local.php
 * sets $conf['savedir'] = DOKU_TMP_DATA. The PHPUnit bootstrap defines that
 * constant itself; everywhere else (web server, bin/ scripts) it points to
 * the wiki's data/ directory.
 */

if (defined('DOKU_TMP_DATA')) return;
// on the command line only for DokuWiki's bin/ scripts, never for PHPUnit
// (including its separate-process children, which run code from stdin)
if (PHP_SAPI === 'cli' && !preg_match('#(^|/)bin/[^/]+\.php$#', $_SERVER['argv'][0] ?? '')) return;

define('DOKU_TMP_DATA', getenv('DOKUWIKI_DATA') ?: '/var/www/dokuwiki/data/');
