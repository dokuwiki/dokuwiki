<?php

// Added to conf/ of wiki-e2e with DOKUWIKI_EXTENSIONS set.
$conf['remote'] = 1;        // the mcp plugin serves the remote API
$conf['remoteuser'] = '';
// filelist refuses anything inside the wiki, so it lists the image's router.php and prepend.php
$conf['plugin']['filelist']['paths'] = '/usr/local/lib/dokuwiki/';
$conf['plugin']['filelist']['extensions'] = 'php';
$conf['plugin']['statdisplay']['accesslog'] = DOKU_INC . 'data/access.log';  // empty, from the popular set's data

// Each Playwright project picks its template with this request header.
$e2eTemplate = $_SERVER['HTTP_X_E2E_TEMPLATE'] ?? '';
if (in_array($e2eTemplate, ['dokuwiki', 'bootstrap3', 'white'], true)) {
    $conf['template'] = $e2eTemplate;
}
