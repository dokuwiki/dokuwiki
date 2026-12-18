<?php

// Added to conf/ of wiki-e2e with DOKUWIKI_EXTENSIONS=1.
$conf['remote'] = 1;        // the mcp plugin serves the remote API
$conf['remoteuser'] = '';

// Each Playwright project picks its template with this request header.
$e2eTemplate = $_SERVER['HTTP_X_E2E_TEMPLATE'] ?? '';
if (in_array($e2eTemplate, ['dokuwiki', 'bootstrap3', 'white'], true)) {
    $conf['template'] = $e2eTemplate;
}
