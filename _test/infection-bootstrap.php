<?php

// Infection reflects every mutated class, these files hold classes DokuWiki's autoloader does not know
require __DIR__ . '/phpstan-bootstrap.php';
require_once DOKU_INC . 'inc/DifferenceEngine.php';
require_once DOKU_INC . 'lib/plugins/authad/adLDAP/adLDAP.php';
