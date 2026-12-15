<?php declare(strict_types = 1);

$ignoreErrors = [];
$ignoreErrors[] = [
	'message' => '#^If condition is always false\\.$#',
	'identifier' => 'if.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Method PageCLI\\:\\:clearLock\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Method PageCLI\\:\\:commandCheckout\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Method PageCLI\\:\\:commandCommit\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Method PageCLI\\:\\:deleteLock\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Method PageCLI\\:\\:obtainLock\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function stristr expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$text of function saveWikiText expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$message of method PageCLI\\:\\:commandCommit\\(\\) expects string, array\\<string\\>\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$minor of method PageCLI\\:\\:commandCommit\\(\\) expects bool, array\\<string\\>\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Property PageCLI\\:\\:\\$force has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Property PageCLI\\:\\:\\$username has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../bin/dwpage.php',
];
$ignoreErrors[] = [
	'message' => '#^Method GitToolCLI\\:\\:cmdClone\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Method GitToolCLI\\:\\:cmdClone\\(\\) has parameter \\$extensions with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Method GitToolCLI\\:\\:cmdGit\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Method GitToolCLI\\:\\:cmdGit\\(\\) has parameter \\$arg with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Method GitToolCLI\\:\\:cmdGit\\(\\) has parameter \\$cmd with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Method GitToolCLI\\:\\:cmdInstall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Method GitToolCLI\\:\\:cmdInstall\\(\\) has parameter \\$extensions with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Method GitToolCLI\\:\\:cmdRepos\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Method GitToolCLI\\:\\:findRepos\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Method GitToolCLI\\:\\:httpsToSshUrl\\(\\) has parameter \\$url with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 2 might not exist on array\\{0\\: non\\-falsy\\-string, 1\\: non\\-empty\\-string, 2\\?\\: non\\-empty\\-string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$preferHttps of method GitToolCLI\\:\\:cmdClone\\(\\) expects bool, array\\<string\\>\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$preferHttps of method GitToolCLI\\:\\:cmdInstall\\(\\) expects bool, array\\<string\\>\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$short of method splitbrain\\\\phpcli\\\\Options\\:\\:registerOption\\(\\) expects string\\|null, false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\.\\.\\.\\$arrays of function array_merge expects array, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/gittool.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IndexerCLI\\:\\:clearindex\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IndexerCLI\\:\\:index\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IndexerCLI\\:\\:update\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$func of function search expects callback, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property IndexerCLI\\:\\:\\$clear has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../bin/indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property IndexerCLI\\:\\:\\$quiet has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../bin/indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method PluginCLI\\:\\:listPlugins\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method PluginCLI\\:\\:loadPlugin\\(\\) should return dokuwiki\\\\Extension\\\\CLIPlugin\\|null but returns object\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$columns of method splitbrain\\\\phpcli\\\\TableFormatter\\:\\:format\\(\\) expects array\\<int\\>, array\\<int, int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class DokuCLI_Exception not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../bin/render.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @throws with type DokuCLI_Exception is not subtype of Throwable$#',
	'identifier' => 'throws.notThrowable',
	'count' => 1,
	'path' => __DIR__ . '/../bin/render.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$mode of function p_render expects string, array\\<string\\>\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/render.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$renderer \\(array\\<string\\>\\|bool\\|string\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../bin/render.php',
];
$ignoreErrors[] = [
	'message' => '#^Throwing object of an unknown class DokuCLI_Exception\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../bin/render.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method close\\(\\) on Directory\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../bin/striplangs.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method read\\(\\) on Directory\\|false\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../bin/striplangs.php',
];
$ignoreErrors[] = [
	'message' => '#^Method StripLangsCLI\\:\\:processExtensions\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/striplangs.php',
];
$ignoreErrors[] = [
	'message' => '#^Method StripLangsCLI\\:\\:processExtensions\\(\\) has parameter \\$keep_langs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../bin/striplangs.php',
];
$ignoreErrors[] = [
	'message' => '#^Method StripLangsCLI\\:\\:stripDirLangs\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/striplangs.php',
];
$ignoreErrors[] = [
	'message' => '#^Method StripLangsCLI\\:\\:stripDirLangs\\(\\) has parameter \\$keep_langs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../bin/striplangs.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$path of method StripLangsCLI\\:\\:processExtensions\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../bin/striplangs.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$path of method StripLangsCLI\\:\\:stripDirLangs\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/striplangs.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, array\\<string\\>\\|string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/striplangs.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class DokuCLI_Exception not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WantedPagesCLI\\:\\:getPages\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WantedPagesCLI\\:\\:internalLinks\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WantedPagesCLI\\:\\:internalLinks\\(\\) has parameter \\$page with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @throws with type DokuCLI_Exception is not subtype of Throwable$#',
	'identifier' => 'throws.notThrowable',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dir_handle of function closedir expects resource\\|null, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dir_handle of function readdir expects resource\\|null, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of function p_get_instructions expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Property WantedPagesCLI\\:\\:\\$result has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Property WantedPagesCLI\\:\\:\\$skip has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Property WantedPagesCLI\\:\\:\\$sort has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Throwing object of an unknown class DokuCLI_Exception\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../bin/wantedpages.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dt of function dformat expects int\\|null, bool\\|int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../doku.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_starts_with expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../doku.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../doku.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between non\\-empty\\-string and false will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../doku.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/../doku.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$lang might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../doku.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$INPUT might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/../feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$depends might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../feed.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\AbstractAction\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/AbstractAction.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Admin\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$plugin in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Backlink\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Backlink.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Conflict\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Conflict.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Denied\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Denied.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method show\\(\\) on array\\|dokuwiki\\\\Ui\\\\PageDiff\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Diff\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Draft\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Edit\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Exception\\\\ActionException\\:\\:displayToUser\\(\\) should return bool but returns bool\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Exception/ActionException.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\'\\|non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Export.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'headers\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Export.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'output\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Export.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$val \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Export.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Index\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Locked\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Locked.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Login\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Media\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Media.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Plugin\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Action\\\\AbstractAction\\:\\:\\$actionname \\(string\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Preview\\:\\:savedraft\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Preview.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Preview\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Preview.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Profile\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Profile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Recent\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Action\\\\Recent\\:\\:\\$showType \\(string\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Redirect\\:\\:redirect\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Redirect.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Redirect\\:\\:redirect\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Redirect.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Register\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Register.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Resendpwd\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Resendpwd.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$foruser of function auth_pwgen expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Resendpwd.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of function auth_sendPassword expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Resendpwd.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Revisions\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Revisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Search\\:\\:adjustGlobalQuery\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Search\\:\\:execute\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Search\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Action\\\\Search\\:\\:\\$fullTextResults has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Action\\\\Search\\:\\:\\$highlight has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Action\\\\Search\\:\\:\\$pageLookupResults has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Show\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Show.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$timestamp of function http_conditionalRequest expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Sitemap.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Source\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Source.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'action\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'style\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'target\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Subscribe\\:\\:handlePostData\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Subscribe\\:\\:handlePostData\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Subscribe\\:\\:handleSubscribeData\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Action\\\\Subscribe\\:\\:tplContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function prettyprint_id expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:add\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:remove\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$style of method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:add\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$style of method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:remove\\(\\) expects array\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$action \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Action/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between dokuwiki\\\\ActionRouter and dokuwiki\\\\ActionRouter will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ActionRouter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ActionRouter\\:\\:checkAction\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ActionRouter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ActionRouter\\:\\:handleFatalException\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ActionRouter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ActionRouter\\:\\:loadAction\\(\\) should return dokuwiki\\\\Action\\\\AbstractAction but returns object\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ActionRouter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ActionRouter\\:\\:setupAction\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ActionRouter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ActionRouter\\:\\:transitionAction\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ActionRouter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$actionname of class dokuwiki\\\\Action\\\\Plugin constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ActionRouter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$actionname of method dokuwiki\\\\ActionRouter\\:\\:loadAction\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ActionRouter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ActionRouter.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter &\\$actionname by\\-ref type of method dokuwiki\\\\ActionRouter\\:\\:setupAction\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'parameterByRef.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ActionRouter.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'error\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tmp_name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method show\\(\\) on array\\|dokuwiki\\\\Ui\\\\MediaDiff\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callDraftdel\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callIndex\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callLinkwiz\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callLock\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callMediadetails\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callMediadiff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callMedialist\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callMedians\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callMediaupload\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callQsearch\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ajax\\:\\:callSuggestions\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_contains expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$raw_id of function cleanID expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$file of function media_upload expects array\\|bool, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$func of function search expects callback, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Ajax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:__get\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:__get\\(\\) has parameter \\$name with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:__set\\(\\) has parameter \\$name with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:__set\\(\\) has parameter \\$value with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:addDependencies\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:deprecatePublicProperty\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:getEvent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:getTime\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:removeCache\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:retrieveCache\\(\\) should return string but returns bool\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:setEvent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:setEvent\\(\\) has parameter \\$event with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\Cache\\:\\:useCache\\(\\) has parameter \\$depends with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$success of method dokuwiki\\\\Cache\\\\Cache\\:\\:stats\\(\\) expects bool, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$length of function substr expects int\\|null, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Cache\\\\Cache\\:\\:\\$_event has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Cache\\\\Cache\\:\\:\\$_nocache has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Cache\\\\Cache\\:\\:\\$_time has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Cache\\\\Cache\\:\\:\\$cache has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Cache\\\\Cache\\:\\:\\$depends has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Cache\\\\Cache\\:\\:\\$ext has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Cache\\\\Cache\\:\\:\\$key has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/Cache.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\CacheImageMod\\:\\:addDependencies\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheImageMod.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\CacheInstructions\\:\\:retrieveCache\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheInstructions.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\CacheInstructions\\:\\:retrieveCache\\(\\) should return array but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheInstructions.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\CacheInstructions\\:\\:storeCache\\(\\) has parameter \\$instructions with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheInstructions.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of function unserialize expects string, string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheInstructions.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$instructions \\(array\\) of method dokuwiki\\\\Cache\\\\CacheInstructions\\:\\:storeCache\\(\\) should be compatible with parameter \\$data \\(string\\) of method dokuwiki\\\\Cache\\\\Cache\\:\\:storeCache\\(\\)$#',
	'identifier' => 'method.childParameterType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheInstructions.php',
];
$ignoreErrors[] = [
	'message' => '#^Return type \\(array\\) of method dokuwiki\\\\Cache\\\\CacheInstructions\\:\\:retrieveCache\\(\\) should be compatible with return type \\(string\\) of method dokuwiki\\\\Cache\\\\Cache\\:\\:retrieveCache\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheInstructions.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\CacheParser\\:\\:addDependencies\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Cache\\\\CacheParser\\:\\:\\$file has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Cache\\\\CacheParser\\:\\:\\$mode has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Cache\\\\CacheParser\\:\\:\\$page has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheRenderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'age\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheRenderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'references\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheRenderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'relation\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheRenderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Cache\\\\CacheRenderer\\:\\:addDependencies\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheRenderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function page_exists expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Cache/CacheRenderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'date\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot use array destructuring on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonArray',
	'count' => 2,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\=\\= between 0 and 0 will always evaluate to true\\.$#',
	'identifier' => 'equal.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:addLogEntry\\(\\) has parameter \\$info with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:addLogEntry\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:buildLogLine\\(\\) has parameter \\$info with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getCurrentRevisionInfo\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getLastRevisionAt\\(\\) should return string but returns false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getLastRevisionAt\\(\\) should return string but returns int\\<min, \\-1\\>\\|int\\<1, max\\>\\|true\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getNewlinepointer\\(\\) should return int but returns int\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getRevisionInfo\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getRevisions\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getRevisionsAround\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:parseAndCacheLogLine\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:parseLogLine\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:persistCurrentRevisionInfo\\(\\) has parameter \\$revInfo with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:readAdjacentChunk\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:readChunk\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:readloglines\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:repairExternalMtime\\(\\) has parameter \\$revInfo with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:retrieveRevisionsAround\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:saveExternalAttic\\(\\) has parameter \\$revInfo with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:setChunkSize\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:synthesizeExternalCreate\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:synthesizeExternalDeletion\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:synthesizeExternalEdit\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:traceCurrentRevision\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:writeGlobalLogEntry\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:writeLogEntry\\(\\) has parameter \\$info with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:writeLogEntry\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$line of method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:parseLogLine\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rev of method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getRelativeRevision\\(\\) expects int, float\\|int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rev of method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getRevisionInfo\\(\\) expects int, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rev of method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:isLastRevision\\(\\) expects int\\|null, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rev of method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:retrieveRevisionsAround\\(\\) expects int, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$length of function fread expects int\\<1, max\\>, int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$tail of method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:readChunk\\(\\) expects int, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:\\$cache type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:\\$currentRevision \\(int\\|false\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 3,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_numeric\\(\\) with int will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLogTrait.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/ChangeLogTrait.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\MediaChangeLog\\:\\:saveExternalAttic\\(\\) has parameter \\$revInfo with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/MediaChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rev of method dokuwiki\\\\ChangeLog\\\\MediaChangeLog\\:\\:getFilename\\(\\) expects int\\|string, int\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/MediaChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\PageChangeLog\\:\\:saveExternalAttic\\(\\) has parameter \\$revInfo with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/PageChangeLog.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\<a href\\="\' and array\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\<a href\\="\' and non\\-empty\\-array\\|non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\RevisionInfo\\:\\:__construct\\(\\) has parameter \\$info with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\RevisionInfo\\:\\:append\\(\\) has parameter \\$info with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\RevisionInfo\\:\\:showFileIcon\\(\\) should return string but return statement is missing\\.$#',
	'identifier' => 'return.missing',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ChangeLog\\\\RevisionInfo\\:\\:showFileName\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dt of function dformat expects int\\|null, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dt of function dformat expects int\\|null, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$filename of function media_printicon expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of class dokuwiki\\\\ChangeLog\\\\MediaChangeLog constructor expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getNS expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function mediaFN expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function ml expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function p_get_first_heading expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function page_exists expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function wl expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 5,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function abs expects float\\|int, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$size of function filesize_h expects int, float\\|int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of function mediaFN expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of function page_exists expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\ChangeLog\\\\RevisionInfo\\:\\:\\$info has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between string\\|null and false will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$display_name might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$exists might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$href might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/../inc/ChangeLog/RevisionInfo.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \' \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' in \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' is deprecated\\. It…\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'alternative\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'called\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'caller\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'file\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'line\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between dokuwiki\\\\Extension\\\\EventHandler and dokuwiki\\\\Extension\\\\EventHandler will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Debug\\\\DebugHelper\\:\\:dbgCustomDeprecationEvent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Debug\\\\DebugHelper\\:\\:dbgDeprecatedFunction\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Debug\\\\DebugHelper\\:\\:dbgDeprecatedProperty\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Debug\\\\DebugHelper\\:\\:formatCall\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Debug\\\\DebugHelper\\:\\:triggerDeprecationEvent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Debug\\\\DebugHelper\\:\\:triggerDeprecationEvent\\(\\) has parameter \\$backtrace with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'class\' might not exist on array\\{function\\: string, line\\?\\: int, file\\?\\: string, class\\?\\: class\\-string, type\\?\\: \'\\-\\>\'\\|\'\\:\\:\', args\\?\\: list\\<mixed\\>, object\\?\\: object\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'file\' might not exist on array\\{function\\: string, line\\?\\: int, file\\?\\: string, class\\?\\: class\\-string, type\\?\\: \'\\-\\>\'\\|\'\\:\\:\', args\\?\\: list\\<mixed\\>, object\\?\\: object\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'line\' might not exist on array\\{function\\: string, line\\?\\: int, file\\?\\: string, class\\?\\: class\\-string, type\\?\\: \'\\-\\>\'\\|\'\\:\\:\', args\\?\\: list\\<mixed\\>, object\\?\\: object\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/DebugHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Ternary operator condition is always false\\.$#',
	'identifier' => 'ternary.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Debug/PropertyDeprecationHelper.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property Diff3\\:\\:\\$_edits\\.$#',
	'identifier' => 'property.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property _Diff3_BlockBuilder\\:\\:\\$final1\\.$#',
	'identifier' => 'property.notFound',
	'count' => 4,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property _Diff3_BlockBuilder\\:\\:\\$final2\\.$#',
	'identifier' => 'property.notFound',
	'count' => 4,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to an undefined property _Diff3_BlockBuilder\\:\\:\\$orig\\.$#',
	'identifier' => 'property.notFound',
	'count' => 4,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always false\\.$#',
	'identifier' => 'if.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff3\\:\\:__construct\\(\\) has parameter \\$final1 with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff3\\:\\:__construct\\(\\) has parameter \\$final2 with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff3\\:\\:__construct\\(\\) has parameter \\$orig with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff3\\:\\:_diff3\\(\\) has parameter \\$edits1 with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff3\\:\\:_diff3\\(\\) has parameter \\$edits2 with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff3\\:\\:_diff3\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff3\\:\\:mergedOutput\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff\\:\\:__construct\\(\\) has parameter \\$from_lines with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff\\:\\:__construct\\(\\) has parameter \\$to_lines with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff\\:\\:_check\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff\\:\\:closing\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Diff\\:\\:orig\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_added\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_added\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_block\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_block\\(\\) has parameter \\$edits with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_changed\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_changed\\(\\) has parameter \\$closing with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_changed\\(\\) has parameter \\$orig with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_context\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_context\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_deleted\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_deleted\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_end_block\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_end_diff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_escape\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_lines\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_lines\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_lines\\(\\) has parameter \\$prefix with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_start_block\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DiffFormatter\\:\\:_start_diff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_added\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_added\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_changed\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_changed\\(\\) has parameter \\$closing with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_changed\\(\\) has parameter \\$orig with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_context\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_context\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_deleted\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_deleted\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_end_block\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_escape\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_lines\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_lines\\(\\) has parameter \\$color with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_lines\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_lines\\(\\) has parameter \\$prefix with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_pre\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_pre\\(\\) has parameter \\$text with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:_start_block\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineDiffFormatter\\:\\:format\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineWordLevelDiff\\:\\:__construct\\(\\) has parameter \\$closing_lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineWordLevelDiff\\:\\:__construct\\(\\) has parameter \\$orig_lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineWordLevelDiff\\:\\:_split\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineWordLevelDiff\\:\\:_split\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method InlineWordLevelDiff\\:\\:inline\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_added\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_added\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_addedLines\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_addedLines\\(\\) has parameter \\$escaped with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_addedLines\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_changed\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_changed\\(\\) has parameter \\$closing with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_changed\\(\\) has parameter \\$orig with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_context\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_context\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_deleted\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_deleted\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_end_block\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_escape\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_lines\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_lines\\(\\) has parameter \\$color with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_lines\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_lines\\(\\) has parameter \\$prefix with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_pre\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_pre\\(\\) has parameter \\$text with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:_start_block\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:addedLine\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:addedLine\\(\\) has parameter \\$escaped with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:addedLine\\(\\) has parameter \\$line with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:contextLine\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:contextLine\\(\\) has parameter \\$line with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:deletedLine\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:deletedLine\\(\\) has parameter \\$escaped with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:deletedLine\\(\\) has parameter \\$line with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:emptyLine\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method TableDiffFormatter\\:\\:format\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method UnifiedDiffFormatter\\:\\:__construct\\(\\) has parameter \\$context_lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method UnifiedDiffFormatter\\:\\:_added\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method UnifiedDiffFormatter\\:\\:_added\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method UnifiedDiffFormatter\\:\\:_changed\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method UnifiedDiffFormatter\\:\\:_changed\\(\\) has parameter \\$final with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method UnifiedDiffFormatter\\:\\:_changed\\(\\) has parameter \\$orig with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method UnifiedDiffFormatter\\:\\:_deleted\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method UnifiedDiffFormatter\\:\\:_deleted\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WordLevelDiff\\:\\:__construct\\(\\) has parameter \\$closing_lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WordLevelDiff\\:\\:__construct\\(\\) has parameter \\$orig_lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WordLevelDiff\\:\\:_split\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WordLevelDiff\\:\\:_split\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WordLevelDiff\\:\\:closing\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method WordLevelDiff\\:\\:orig\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:_append\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:_append\\(\\) has parameter \\$array with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:_append\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:_init\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:finish\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:input\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:input\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:isEmpty\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:out1\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:out1\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:out2\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_BlockBuilder\\:\\:out2\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_Op\\:\\:__construct\\(\\) has parameter \\$final1 with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_Op\\:\\:__construct\\(\\) has parameter \\$final2 with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_Op\\:\\:__construct\\(\\) has parameter \\$orig with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_Op\\:\\:isConflict\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_Op\\:\\:merged\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_Op_copy\\:\\:__construct\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_Op_copy\\:\\:isConflict\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _Diff3_Op_copy\\:\\:merged\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffEngine\\:\\:_compareseq\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffEngine\\:\\:_diag\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffEngine\\:\\:_lcs_pos\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffEngine\\:\\:_lcs_pos\\(\\) has parameter \\$ypos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffEngine\\:\\:_shift_boundaries\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffEngine\\:\\:_shift_boundaries\\(\\) has parameter \\$changed with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffEngine\\:\\:_shift_boundaries\\(\\) has parameter \\$lines with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffEngine\\:\\:_shift_boundaries\\(\\) has parameter \\$other_changed with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffEngine\\:\\:diff\\(\\) has parameter \\$from_lines with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffEngine\\:\\:diff\\(\\) has parameter \\$to_lines with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffOp\\:\\:nclosing\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffOp\\:\\:norig\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffOp_Add\\:\\:__construct\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffOp_Change\\:\\:__construct\\(\\) has parameter \\$closing with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffOp_Change\\:\\:__construct\\(\\) has parameter \\$orig with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffOp_Copy\\:\\:__construct\\(\\) has parameter \\$closing with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffOp_Copy\\:\\:__construct\\(\\) has parameter \\$orig with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _DiffOp_Delete\\:\\:__construct\\(\\) has parameter \\$lines with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _HWLDF_WordAccumulator\\:\\:_escape\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _HWLDF_WordAccumulator\\:\\:_escape\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _HWLDF_WordAccumulator\\:\\:_flushGroup\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _HWLDF_WordAccumulator\\:\\:_flushGroup\\(\\) has parameter \\$new_tag with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _HWLDF_WordAccumulator\\:\\:_flushLine\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _HWLDF_WordAccumulator\\:\\:addWords\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _HWLDF_WordAccumulator\\:\\:addWords\\(\\) has parameter \\$tag with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _HWLDF_WordAccumulator\\:\\:addWords\\(\\) has parameter \\$words with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Method _HWLDF_WordAccumulator\\:\\:getLines\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Diff\\:\\:\\$edits has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property DiffFormatter\\:\\:\\$leading_context_lines has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property DiffFormatter\\:\\:\\$trailing_context_lines has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property HTMLDiff\\:\\:\\$styles has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property InlineDiffFormatter\\:\\:\\$colspan has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property TableDiffFormatter\\:\\:\\$colspan has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffEngine\\:\\:\\$in_seq has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffEngine\\:\\:\\$lcs has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffEngine\\:\\:\\$seq has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffEngine\\:\\:\\$xchanged has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffEngine\\:\\:\\$xind has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffEngine\\:\\:\\$xv has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffEngine\\:\\:\\$ychanged has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffEngine\\:\\:\\$yind has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffEngine\\:\\:\\$yv has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffOp\\:\\:\\$closing has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffOp\\:\\:\\$orig has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffOp\\:\\:\\$type has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffOp_Add\\:\\:\\$type has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffOp_Change\\:\\:\\$type has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffOp_Copy\\:\\:\\$type has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _DiffOp_Delete\\:\\:\\$type has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Property _HWLDF_WordAccumulator\\:\\:\\$_lines type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$norig might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../inc/DifferenceEngine.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'cname\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'errors\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'hasBeenSaved\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'prefix\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'suffix\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'text\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Draft\\:\\:deleteDraft\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Draft\\:\\:getDraftDate\\(\\) should return int but returns int\\<0, max\\>\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Draft\\:\\:getErrors\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of function unserialize expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dt of function dformat expects int\\|null, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function io_saveFile expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$pre of function con expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$text of function con expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$suf of function con expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Draft\\:\\:\\$client has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Draft\\:\\:\\$cname has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Draft\\:\\:\\$errors has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Draft\\:\\:\\$id has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Draft.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ErrorHandler\\:\\:fatalException\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ErrorHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ErrorHandler\\:\\:fatalShutdown\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ErrorHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ErrorHandler\\:\\:register\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ErrorHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\ErrorHandler\\:\\:showExceptionMsg\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/ErrorHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\ActionPlugin\\:\\:register\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/ActionPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'hasAccess\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Extension/AdminPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AdminPlugin\\:\\:getTOC\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AdminPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AdminPlugin\\:\\:handle\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AdminPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AdminPlugin\\:\\:html\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AdminPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AdminPlugin\\:\\:isAccessibleByCurrentUser\\(\\) should return bool but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AdminPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'auth\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'modification_result\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'params\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'time\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:createUser\\(\\) has parameter \\$grps with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:deleteUsers\\(\\) has parameter \\$users with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:getCapabilities\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:getUserCount\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:getUserData\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:logOff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:modifyUser\\(\\) has parameter \\$changes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:retrieveGroups\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:retrieveUsers\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:retrieveUsers\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:triggerUserMod\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:triggerUserMod\\(\\) should return bool\\|int\\|null but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:trustExternal\\(\\) should return bool but return statement is missing\\.$#',
	'identifier' => 'return.missing',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$args of function call_user_func_array expects array\\<int\\|string, mixed\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:\\$cando has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\AuthPlugin\\:\\:\\$success has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Right side of \\|\\| is always false\\.$#',
	'identifier' => 'booleanOr.rightAlwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/AuthPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\CLIPlugin\\:\\:getInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/CLIPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\CLIPlugin\\:\\:loadConfig\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/CLIPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\CLIPlugin\\:\\:locale_xhtml\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/CLIPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\CLIPlugin\\:\\:readDefaultSettings\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/CLIPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\CLIPlugin\\:\\:setupLocale\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/CLIPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$target \\(0\\|0\\.0\\|array\\{\\}\\|string\\|false\\|null\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/CLIPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\CLIPlugin\\:\\:\\$conf has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/CLIPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\CLIPlugin\\:\\:\\$configloaded has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/CLIPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\CLIPlugin\\:\\:\\$lang has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/CLIPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\CLIPlugin\\:\\:\\$localised has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/CLIPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\Event\\:\\:advise_after\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Event.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\Event\\:\\:preventDefault\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Event.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\Event\\:\\:stopPropagation\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Event.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @param references unknown parameter\\: \\$enablePreventDefault$#',
	'identifier' => 'parameter.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Event.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between null and null will always evaluate to false\\.$#',
	'identifier' => 'notIdentical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Event.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method dokuwiki\\\\Extension\\\\PluginInterface\\:\\:register\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/EventHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\EventHandler\\:\\:getEventHandlers\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/EventHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\EventHandler\\:\\:process_event\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/EventHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\EventHandler\\:\\:register_hook\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/EventHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var with type dokuwiki\\\\Extension\\\\ActionPlugin is not subtype of native type null\\.$#',
	'identifier' => 'varTag.nativeType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/EventHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\EventHandler\\:\\:\\$hooks has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/EventHandler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\Plugin\\:\\:getInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\Plugin\\:\\:loadConfig\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\Plugin\\:\\:locale_xhtml\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\Plugin\\:\\:readDefaultSettings\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\Plugin\\:\\:setupLocale\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$target \\(0\\|0\\.0\\|array\\{\\}\\|string\\|false\\|null\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\Plugin\\:\\:\\$conf has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\Plugin\\:\\:\\$configloaded has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\Plugin\\:\\:\\$lang has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\Plugin\\:\\:\\$localised has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant dokuwiki\\\\Extension\\\\PluginController\\:\\:PLUGIN_TYPES type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:checkRequire\\(\\) has parameter \\$files with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:checkRequire\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:getCascade\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:getList\\(\\) has parameter \\$all with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:getList\\(\\) has parameter \\$type with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:getList\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:getListByType\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:initAutoloaders\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:load\\(\\) has parameter \\$disabled with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:load\\(\\) has parameter \\$name with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:load\\(\\) has parameter \\$new with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:load\\(\\) has parameter \\$type with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:load\\(\\) should return dokuwiki\\\\Extension\\\\PluginInterface\\|null but returns object\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:load\\(\\) should return dokuwiki\\\\Extension\\\\PluginInterface\\|null but returns object\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:loadConfig\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:populateMasterList\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:rebuildLocal\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginController\\:\\:splitName\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\PluginController\\:\\:\\$lastLocalConfigFile has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\PluginController\\:\\:\\$listByType has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\PluginController\\:\\:\\$masterList type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Extension\\\\PluginController\\:\\:\\$pluginCascade has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginController.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginInterface\\:\\:getInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginInterface.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginInterface\\:\\:loadConfig\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginInterface.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\PluginInterface\\:\\:setupLocale\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/PluginInterface.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\RemotePlugin\\:\\:_getMethods\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/RemotePlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\SyntaxPlugin\\:\\:getAllowedTypes\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/SyntaxPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\SyntaxPlugin\\:\\:handle\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/SyntaxPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Extension\\\\SyntaxPlugin\\:\\:render\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Extension/SyntaxPlugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'data\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 4,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedCreator\\:\\:createAndAddItem\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedCreator\\:\\:fetchItemsFromNamespace\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedCreator\\:\\:fetchItemsFromPlugin\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedCreator\\:\\:fetchItemsFromPlugin\\(\\) should return array but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedCreator\\:\\:fetchItemsFromRecentChanges\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedCreator\\:\\:fetchItemsFromSearch\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$content of method dokuwiki\\\\Feed\\\\FeedPageProcessor\\:\\:getBody\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of method dokuwiki\\\\Feed\\\\FeedCreator\\:\\:createAndAddItem\\(\\) expects array\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$linkto of method dokuwiki\\\\Feed\\\\FeedPageProcessor\\:\\:getURL\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$query of method dokuwiki\\\\Search\\\\FulltextSearch\\:\\:pageSearch\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$raw_id of function cleanID expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$num of function getRecents expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$func of function search expects callback, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$ns of function getRecents expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Property FeedCreator\\:\\:\\$description \\(string\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreator.php',
];
$ignoreErrors[] = [
	'message' => '#^Invalid array key type array\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Feed/FeedCreatorOptions.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedCreatorOptions\\:\\:__construct\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreatorOptions.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array\\<string\\>, array\\<array\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreatorOptions.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Feed\\\\FeedCreatorOptions\\:\\:\\$options \\(array\\<array\\>\\) does not accept array\\<array\\|bool\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreatorOptions.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Feed\\\\FeedCreatorOptions\\:\\:\\$options \\(array\\<array\\>\\) does not accept array\\<array\\|float\\|int\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreatorOptions.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Feed\\\\FeedCreatorOptions\\:\\:\\$options \\(array\\<array\\>\\) does not accept array\\<array\\|string\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreatorOptions.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Feed\\\\FeedCreatorOptions\\:\\:\\$options \\(array\\<array\\>\\) does not accept default value of type array\\<string, int\\|string\\|false\\>\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreatorOptions.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Feed\\\\FeedCreatorOptions\\:\\:\\$options type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreatorOptions.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Feed\\\\FeedCreatorOptions\\:\\:\\$types type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedCreatorOptions.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_REL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedItemProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedItemProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedItemProcessor\\:\\:__construct\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedItemProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedItemProcessor\\:\\:cleanHTML\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedItemProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Feed/FeedItemProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Feed\\\\FeedItemProcessor\\:\\:\\$data type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedItemProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedMediaProcessor\\:\\:getCategory\\(\\) should return array\\<string\\> but returns list\\<bool\\|string\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedMediaProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedMediaProcessor\\:\\:getURL\\(\\) should return string but returns array\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedMediaProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedPageProcessor\\:\\:getMetaData\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedPageProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$html of method dokuwiki\\\\Feed\\\\FeedItemProcessor\\:\\:cleanHTML\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedPageProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Feed\\\\FeedPageProcessor\\:\\:\\$meta \\(array\\<array\\>\\) does not accept array\\<mixed, mixed\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedPageProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Feed\\\\FeedPageProcessor\\:\\:\\$meta \\(array\\<array\\>\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedPageProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Feed\\\\FeedPageProcessor\\:\\:\\$meta type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedPageProcessor.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedParser\\:\\:feed_url\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Feed\\\\FeedParserFile\\:\\:get_headers\\(\\) should return array\\<non\\-empty\\-array\\<string\\>\\> but returns array\\<string, array\\<string\\>\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedParserFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of method SimplePie\\\\Item\\:\\:sanitize\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedParserItem.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between int and false will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Feed/FeedParserItem.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\MediaFile\\:\\:getDisplayDimensions\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\MediaFile\\:\\:getFileSize\\(\\) should return int but returns int\\<0, max\\>\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\MediaFile\\:\\:getIcoClass\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\MediaFile\\:\\:getLastModified\\(\\) should return int but returns int\\<0, max\\>\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\MediaFile\\:\\:initSizes\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\MediaFile\\:\\:\\$downloadable has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\MediaFile\\:\\:\\$ext has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\MediaFile\\:\\:\\$height has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\MediaFile\\:\\:\\$id has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\MediaFile\\:\\:\\$meta has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\MediaFile\\:\\:\\$mime has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\MediaFile\\:\\:\\$path has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\MediaFile\\:\\:\\$rev has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\MediaFile\\:\\:\\$width has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/MediaFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'changeInfo\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'changeType\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'contentChanged\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'newContent\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'newRevision\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'page\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'sizechange\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'summary\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\PageFile\\:\\:getPath\\(\\) has parameter \\$rev with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\PageFile\\:\\:saveOldRevision\\(\\) should return int\\|string but returns int\\<0, max\\>\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\PageFile\\:\\:saveWikiText\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\PageFile\\:\\:saveWikiText\\(\\) should return array\\|void but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\PageFile\\:\\:updateMetadata\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\File\\\\PageFile\\:\\:updateMetadata\\(\\) has parameter \\$logEntry with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$content of function io_saveFile expects string, int\\<1, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$content of function io_writeWikiPage expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\PageFile\\:\\:\\$changelog has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\PageFile\\:\\:\\$data has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\File\\\\PageFile\\:\\:\\$id has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of function page_exists expects int\\|string, int\\|string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/File/PageResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of method dokuwiki\\\\File\\\\PageResolver\\:\\:resolveAutoPlural\\(\\) expects int, int\\|string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/File/PageResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, \\$this\\(dokuwiki\\\\Form\\\\ButtonElement\\)\\|array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/ButtonElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and dokuwiki\\\\Form\\\\LabelElement\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/CheckableElement.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/CheckableElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\CheckableElement\\:\\:prefillInput\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/CheckableElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, array\\|dokuwiki\\\\Form\\\\LabelElement given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/CheckableElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method dokuwiki\\\\Form\\\\Element\\:\\:attr\\(\\) expects string\\|null, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/CheckableElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/CheckableElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'multiple\' on \\$this\\(dokuwiki\\\\Form\\\\DropdownElement\\)\\|array\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\DropdownElement\\:\\:__construct\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\DropdownElement\\:\\:addOptGroup\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\DropdownElement\\:\\:optGroups\\(\\) has parameter \\$optGroups with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\DropdownElement\\:\\:options\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\DropdownElement\\:\\:options\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_keys expects array, \\$this\\(dokuwiki\\\\Form\\\\DropdownElement\\)\\|array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$label of class dokuwiki\\\\Form\\\\OptGroup constructor expects string, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, \\$this\\(dokuwiki\\\\Form\\\\DropdownElement\\)\\|array\\|\\(ArrayAccess&dokuwiki\\\\Form\\\\DropdownElement\\) given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$options of method dokuwiki\\\\Form\\\\DropdownElement\\:\\:addOptGroup\\(\\) expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Form\\\\DropdownElement\\:\\:\\$optGroups type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/DropdownElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Element\\:\\:__construct\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Element.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Element\\:\\:attrs\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Element.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Element\\:\\:attrs\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Element.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_contains expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Element.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, \\$this\\(dokuwiki\\\\Form\\\\Element\\)\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Element.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Form\\\\Element\\:\\:\\$attributes type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Element.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\FieldsetCloseElement\\:\\:__construct\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/FieldsetCloseElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\FieldsetOpenElement\\:\\:__construct\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/FieldsetOpenElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, \\$this\\(dokuwiki\\\\Form\\\\FieldsetOpenElement\\)\\|array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/FieldsetOpenElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, \\$this\\(dokuwiki\\\\Form\\\\FieldsetOpenElement\\)\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/FieldsetOpenElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast dokuwiki\\\\Form\\\\Element\\|string to string\\.$#',
	'identifier' => 'cast.string',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:__construct\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addCheckbox\\(\\) should return dokuwiki\\\\Form\\\\CheckableElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addDropdown\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addDropdown\\(\\) should return dokuwiki\\\\Form\\\\DropdownElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addFieldsetClose\\(\\) should return dokuwiki\\\\Form\\\\TagCloseElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addFieldsetOpen\\(\\) should return dokuwiki\\\\Form\\\\FieldsetOpenElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addHTML\\(\\) should return dokuwiki\\\\Form\\\\HTMLElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addPasswordInput\\(\\) should return dokuwiki\\\\Form\\\\InputElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addRadioButton\\(\\) should return dokuwiki\\\\Form\\\\CheckableElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addTag\\(\\) should return dokuwiki\\\\Form\\\\TagElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addTagClose\\(\\) should return dokuwiki\\\\Form\\\\TagCloseElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addTagOpen\\(\\) should return dokuwiki\\\\Form\\\\TagOpenElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addTextInput\\(\\) should return dokuwiki\\\\Form\\\\InputElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:addTextarea\\(\\) should return dokuwiki\\\\Form\\\\TextareaElement but returns dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:balanceFieldsets\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:getElementPosition\\(\\) should return int\\|false but returns int\\|string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:removeElement\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\Form\\:\\:replaceElement\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$object_or_class of function is_a expects object, dokuwiki\\\\Form\\\\Element\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, \\$this\\(dokuwiki\\\\Form\\\\Form\\)\\|array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Form\\\\Form\\:\\:\\$hidden type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/Form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\HTMLElement\\:\\:toHTML\\(\\) should return string but returns \\$this\\(dokuwiki\\\\Form\\\\HTMLElement\\)\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/HTMLElement.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Form/InputElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\InputElement\\:\\:getInputName\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/InputElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\InputElement\\:\\:prefillInput\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/InputElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, \\$this\\(dokuwiki\\\\Form\\\\InputElement\\)\\|array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/InputElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, array\\|dokuwiki\\\\Form\\\\LabelElement given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/InputElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, dokuwiki\\\\Form\\\\LabelElement\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/InputElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$name \\(\\$this\\(dokuwiki\\\\Form\\\\InputElement\\)\\|string\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/InputElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/InputElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and \\$this\\(dokuwiki\\\\Form\\\\LabelElement\\)\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LabelElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, \\$this\\(dokuwiki\\\\Form\\\\LabelElement\\)\\|array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LabelElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'_elem\' on array\\|dokuwiki\\\\Form\\\\InputElement\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\CheckableElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\FieldsetOpenElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\TagElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\TagOpenElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\TextareaElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on array\\|dokuwiki\\\\Form\\\\FieldsetOpenElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on array\\|dokuwiki\\\\Form\\\\TagElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on array\\|dokuwiki\\\\Form\\\\TagOpenElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on array\\|dokuwiki\\\\Form\\\\CheckableElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on array\\|dokuwiki\\\\Form\\\\InputElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on array\\|dokuwiki\\\\Form\\\\TextareaElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on dokuwiki\\\\Form\\\\FieldsetOpenElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on dokuwiki\\\\Form\\\\TagElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on dokuwiki\\\\Form\\\\TagOpenElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method val\\(\\) on dokuwiki\\\\Form\\\\TextareaElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\LegacyForm\\:\\:parseLegacyAttr\\(\\) has parameter \\$legacy with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\LegacyForm\\:\\:parseLegacyAttr\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/LegacyForm.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/OptGroup.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to string\\.$#',
	'identifier' => 'cast.string',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Form/OptGroup.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\OptGroup\\:\\:__construct\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/OptGroup.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\OptGroup\\:\\:options\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/OptGroup.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\OptGroup\\:\\:options\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/OptGroup.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, \\$this\\(dokuwiki\\\\Form\\\\OptGroup\\)\\|array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/OptGroup.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/OptGroup.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Form\\\\OptGroup\\:\\:\\$options has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/OptGroup.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Form\\\\OptGroup\\:\\:\\$values has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/OptGroup.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\</\' and \\$this\\(dokuwiki\\\\Form\\\\TagCloseElement\\)\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagCloseElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\TagCloseElement\\:\\:__construct\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagCloseElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\TagCloseElement\\:\\:attrs\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagCloseElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\TagCloseElement\\:\\:attrs\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagCloseElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Return type \\(void\\) of method dokuwiki\\\\Form\\\\TagCloseElement\\:\\:addClass\\(\\) should be compatible with return type \\(\\$this\\(dokuwiki\\\\Form\\\\Element\\)\\) of method dokuwiki\\\\Form\\\\Element\\:\\:addClass\\(\\)$#',
	'identifier' => 'method.childReturnType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagCloseElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\<\' and \\$this\\(dokuwiki\\\\Form\\\\TagElement\\)\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\TagElement\\:\\:__construct\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, \\$this\\(dokuwiki\\\\Form\\\\TagElement\\)\\|array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\<\' and \\$this\\(dokuwiki\\\\Form\\\\TagOpenElement\\)\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagOpenElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\TagOpenElement\\:\\:__construct\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagOpenElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, \\$this\\(dokuwiki\\\\Form\\\\TagOpenElement\\)\\|array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TagOpenElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$params of function buildAttributes expects array, \\$this\\(dokuwiki\\\\Form\\\\TextareaElement\\)\\|array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TextareaElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of function formText expects string, \\$this\\(dokuwiki\\\\Form\\\\TextareaElement\\)\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/TextareaElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Form\\\\ValueElement\\:\\:__construct\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Form/ValueElement.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'data\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/DokuHTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'method\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/DokuHTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'url\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/DokuHTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\DokuHTTPClient\\:\\:sendRequest\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/DokuHTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_contains expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/DokuHTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$url of method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:sendRequest\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/DokuHTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$method of method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:sendRequest\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/DokuHTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Content\\-Type\\: \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'host\' on array\\{scheme\\?\\: string, host\\?\\: string, port\\?\\: int\\<0, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'scheme\' on array\\{scheme\\?\\: string, host\\?\\: string, port\\?\\: int\\<0, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:buildHeaders\\(\\) has parameter \\$headers with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:debug\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:debugHtml\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:debugText\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:dget\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:parseHeaders\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:post\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:postEncode\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:postMultipartEncode\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:readLine\\(\\) should return string but returns string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:sendData\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'host\' might not exist on array\\{scheme\\: \'https\', host\\?\\: string, port\\: int\\<1, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 4,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'scheme\' might not exist on array\\{scheme\\: string, host\\?\\: string, port\\?\\: int\\<0, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\|array\\{scheme\\?\\: string, host\\?\\: string, port\\: int\\<0, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function urlencode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$enable of function stream_set_blocking expects bool, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$nbytes of method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:readData\\(\\) expects int, float\\|int\\<1, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$agent has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$boundary has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$connections has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$cookies has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$debug has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$error has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$header_regexp has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$headers has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$http has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$keep_alive has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$max_bodysize has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$max_bodysize_abort has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$max_redirect has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$pass has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$proxy_except has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$proxy_host has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$proxy_pass has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$proxy_port has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$proxy_ssl has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$proxy_user has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$redirect_count has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$referer has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$resp_body has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$resp_headers has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$start has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$status has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$timeout has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:\\$user has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/HTTPClient.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\Headers\\:\\:contentSecurityPolicy\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/Headers.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\HTTP\\\\Headers\\:\\:contentSecurityPolicy\\(\\) has parameter \\$policy with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/Headers.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, Closure\\(string, string\\=\\)\\: string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/HTTP/Headers.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Info\\:\\:parseVersionString\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Info.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Input\\\\Get\\:\\:set\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Get.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Input\\\\Input\\:\\:arr\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Input\\\\Input\\:\\:arr\\(\\) should return array but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Input\\\\Input\\:\\:bool\\(\\) should return bool but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 4,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Input\\\\Input\\:\\:remove\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Input\\\\Input\\:\\:set\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Input\\\\Input\\:\\:valid\\(\\) has parameter \\$valids with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Input\\\\Input\\:\\:\\$access has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Input\\\\Input\\:\\:\\$filter \\(callable\\(\\)\\: mixed\\) does not accept \'\'\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Input\\\\Input\\:\\:\\$filter \\(callable\\(\\)\\: mixed\\) does not accept \\(callable\\(\\)\\: mixed\\)\\|string\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Input\\\\Input\\:\\:\\$get \\(dokuwiki\\\\Input\\\\Get\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Input\\\\Input\\:\\:\\$post \\(dokuwiki\\\\Input\\\\Post\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Input.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Input\\\\Post\\:\\:set\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Input/Post.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'ip\' on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'version\' on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$u64 of static method dokuwiki\\\\Ip32\\:\\:bitmask64On32\\(\\) expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/../inc/Ip.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$callback of function array_filter expects \\(callable\\(mixed\\)\\: bool\\)\\|null, Closure\\(mixed\\)\\: \\(non\\-falsy\\-string\\|false\\) given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 2 on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 3 on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 4 on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @param has invalid value \\(pow power of 2 for mask\\)\\: Unexpected token "power", expected variable at offset 80 on line 3$#',
	'identifier' => 'phpDoc.parseError',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @return has invalid value \\(64\\-char string of 1 and 0s
pow\\=1
1111111111111111111111111111111111111111111111111111111111111110
pow\\=63
1000000000000000000000000000000000000000000000000000000000000000
pow\\=64
0000000000000000000000000000000000000000000000000000000000000000\\)\\: Unexpected token "\\-char", expected TOKEN_HORIZONTAL_WS at offset 117 on line 4$#',
	'identifier' => 'phpDoc.parseError',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function bcpow expects numeric\\-string, 2 given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num1 of function bcadd expects numeric\\-string, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num1 of function bccomp expects numeric\\-string, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num1 of function bcmul expects numeric\\-string, non\\-empty\\-string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num1 of function bcmul expects numeric\\-string, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num1 of function bcsub expects numeric\\-string, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$exponent of function bcpow expects numeric\\-string, int\\<0, 63\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$num2 of function bcadd expects numeric\\-string, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$num2 of function bcmul expects numeric\\-string, non\\-empty\\-string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ip32\\:\\:\\$b32 has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ip32.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'alg\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'exp\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'iat\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'iss\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'sub\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'typ\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\JWT\\:\\:fromUser\\(\\) has parameter \\$user with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\JWT\\:\\:save\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\JWT\\:\\:validate\\(\\) has parameter \\$token with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function base64_encode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of class dokuwiki\\\\JWT constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of static method dokuwiki\\\\JWT\\:\\:getStorageFile\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$issued of class dokuwiki\\\\JWT constructor expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\JWT\\:\\:\\$issued has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\JWT\\:\\:\\$secret has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\JWT\\:\\:\\$user has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JWT.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "/" between int and bool\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 4,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with \\*NEVER\\* will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'EarliestTime\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'EarliestTimeStr\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 15,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 3,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between int\\<0, 255\\> and \\-1 will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:__construct\\(\\) has parameter \\$fileName with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_createMarkerAdobe\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_createMarkerExif\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_dispose\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_dispose\\(\\) has parameter \\$fileName with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_exifNameTags\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_exifNameTags\\(\\) has parameter \\$mode with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_exifTagNames\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_exifTagNames\\(\\) has parameter \\$mode with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_exifTagTypes\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_exifTagTypes\\(\\) has parameter \\$mode with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getByte\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getFixedString\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getFixedString\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getFixedString\\(\\) has parameter \\$length with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getFixedString\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getIFDEntries\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getNullString\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getNullString\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getNullString\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getShort\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getShort\\(\\) has parameter \\$bigEndian with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getShort\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_getShort\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_handleMarkerParsingException\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_handleMarkerParsingException\\(\\) has parameter \\$e with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_hexDump\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_hexDump\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_hexDump\\(\\) has parameter \\$length with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_hexDump\\(\\) has parameter \\$start with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_iptcNameTags\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_iptcTagNames\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_isMarkerDisabled\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_isMarkerDisabled\\(\\) has parameter \\$name with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_names2Tags\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_names2Tags\\(\\) has parameter \\$tags2Names with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_parseAll\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_parseFileInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_parseMarkerAdobe\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_parseMarkerExif\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_parseMarkerJFIF\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_parseMarkerSOF\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_parseMarkerXmp\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_parseXmpNode\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_parseXmpNode\\(\\) has parameter \\$values with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_putShort\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_putShort\\(\\) has parameter \\$bigEndian with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_putShort\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_putShort\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_putShort\\(\\) has parameter \\$val with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_putString\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_putString\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_putString\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_putString\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_readIFD\\(\\) should return int but returns false\\.$#',
	'identifier' => 'return.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_readIPTC\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_readIPTC\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_readIPTC\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_readJPEG\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_writeIFD\\(\\) has parameter \\$entries with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:_writeIPTC\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:getBasicInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:getDates\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:getField\\(\\) has parameter \\$fields with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:getRawInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:getTitle\\(\\) should return string\\|false but returns non\\-falsy\\-string\\|true\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:getTitle\\(\\) should return string\\|false but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Method JpegMeta\\:\\:parseExifDateTime\\(\\) has parameter \\$value with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'val\' on \\*NEVER\\* in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.offset',
	'count' => 2,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$character of function ord expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 8,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$character of function ord expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 14,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function wordwrap expects string, string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function intval expects array\\|bool\\|float\\|GMP\\|int\\|resource\\|SimpleXMLElement\\|string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\(mixed\\) of echo cannot be converted to string\\.$#',
	'identifier' => 'echo.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$data of function fputs expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$length of function fread expects int\\<1, max\\>, \\-1\\|int\\<1, 65533\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$pos of method JpegMeta\\:\\:_write8BIM\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$pos of method JpegMeta\\:\\:_writeIFD\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$pos of method JpegMeta\\:\\:_writeIPTCEntry\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$timestamp of function date expects int\\|null, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter &\\$data by\\-ref type of method JpegMeta\\:\\:_writeJPEGMarker\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'parameterByRef.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Property JpegMeta\\:\\:\\$_fileName has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Property JpegMeta\\:\\:\\$_fp has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Property JpegMeta\\:\\:\\$_fpout has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Property JpegMeta\\:\\:\\$_info has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Property JpegMeta\\:\\:\\$_markers has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Property JpegMeta\\:\\:\\$_type has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Static method dokuwiki\\\\ErrorHandler\\:\\:logException\\(\\) invoked with 2 parameters, 1 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$data in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$data might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$marker might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/JpegMeta.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'logfile\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'loglines\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Elseif condition is always false\\.$#',
	'identifier' => 'elseif.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Logger\\:\\:formatLogLines\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of method dokuwiki\\\\Logger\\:\\:formatLogLines\\(\\) expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$datetime of function strtotime expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$lines of method dokuwiki\\\\Logger\\:\\:writeLogLines\\(\\) expects array\\<string\\>, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fclose expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fwrite expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$logfile of method dokuwiki\\\\Logger\\:\\:writeLogLines\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$timestamp of function date expects int\\|null, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Logger\\:\\:\\$isLogging has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between int\\|string\\|false and null will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$datetime might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$details might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$file might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$line might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$message might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Logger.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between non\\-empty\\-array\\<int\\<\\-1, max\\>, \'\\=\'\\>\\|non\\-empty\\-string and \'09\'\\|\'20\' results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/MailUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<0, max\\> on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/MailUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset int\\<\\-1, max\\> might not exist on string\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/MailUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/MailUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/MailUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/MailUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Regex pattern is invalid\\: Unknown modifier \'e\' in pattern\\: /\\[\\^\\\\x09\\\\x20\\\\x21\\-\\\\x3C\\\\x3E\\-\\\\x7E\\]/e$#',
	'identifier' => 'regexp.pattern',
	'count' => 1,
	'path' => __DIR__ . '/../inc/MailUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<array\\{0\\: string, 1\\?\\: \'\'\\|non\\-falsy\\-string, 2\\?\\: non\\-empty\\-string\\}\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'headers\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 5,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:attachContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:attachFile\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:autoEmbedCallBack\\(\\) has parameter \\$matches with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:bcc\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:cc\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:cleanHeaders\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:dump\\(\\) should return string but returns false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:from\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:getCleanName\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:prepareBody\\(\\) should return string but returns false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:prepareHeaders\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:prepareTokenReplacements\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:send\\(\\) should return bool but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:setBody\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:setBody\\(\\) has parameter \\$htmlrep with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:setBody\\(\\) has parameter \\$textrep with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:setHTML\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:setHeader\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:setParameters\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:setText\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:subject\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Mailer\\:\\:to\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_contains expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$html of method Mailer\\:\\:setHTML\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$prefix of function uniqid expects string, int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function nl2br expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method Mailer\\:\\:setHeader\\(\\) expects array\\<string\\>\\|string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$line of function msg expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mailer\\:\\:\\$allowhtml has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mailer\\:\\:\\$attach has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mailer\\:\\:\\$boundary has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mailer\\:\\:\\$headers has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mailer\\:\\:\\$html has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mailer\\:\\:\\$partid has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mailer\\:\\:\\$replacements has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mailer\\:\\:\\$sendparam has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Mailer\\:\\:\\$text has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between string and false will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Mailer.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_REL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Manifest.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Manifest\\:\\:sendManifest\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Manifest.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$fn of function retrieveConfig expects callback, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Manifest.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'items\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Menu/AbstractMenu.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Menu\\\\AbstractMenu\\:\\:loadItems\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Menu/AbstractMenu.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Menu\\\\AbstractMenu\\:\\:loadItems\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Menu/AbstractMenu.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_filter expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Menu/AbstractMenu.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Menu\\\\Item\\\\AbstractItem\\:\\:getLegacyData\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Menu/Item/AbstractItem.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Menu\\\\Item\\\\AbstractItem\\:\\:getLinkAttributes\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Menu/Item/AbstractItem.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Menu\\\\Item\\\\AbstractItem\\:\\:getParams\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Menu/Item/AbstractItem.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$lang has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Menu/Item/AbstractItem.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Menu/Item/AbstractItem.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Menu\\\\Item\\\\AbstractItem\\:\\:\\$params type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Menu/Item/AbstractItem.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Menu\\\\Item\\\\Edit\\:\\:setIcon\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Menu/Item/Edit.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between dokuwiki\\\\Extension\\\\SyntaxPlugin and null will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:_addCall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:_addCall\\(\\) has parameter \\$args with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:_addCall\\(\\) has parameter \\$handler with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:_addCall\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:addCall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:addPluginCall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:base\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:base\\(\\) has parameter \\$match with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:base\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:base\\(\\) has parameter \\$state with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:finalize\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:header\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:header\\(\\) has parameter \\$match with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:header\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:header\\(\\) has parameter \\$state with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:internallink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:internallink\\(\\) has parameter \\$match with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:internallink\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:internallink\\(\\) has parameter \\$state with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:media\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:media\\(\\) has parameter \\$match with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:media\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:media\\(\\) has parameter \\$state with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:registerModeObject\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:reset\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:setCallWriter\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\:\\:setStatus\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\:\\:\\$calls type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\:\\:\\$status type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:handleListClose\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:handleListClose\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:handleListItem\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:handleListItem\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:handleListOpen\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:handleListOpen\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:levelArgs\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:listContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:listContent\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:parseMarker\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:\\$listCalls type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\AbstractListsRewriter\\:\\:\\$listStack type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractListsRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 2 on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractRewriter\\:\\:finalise\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractRewriter\\:\\:writeCall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractRewriter\\:\\:writeCall\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractRewriter\\:\\:writeCalls\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\AbstractRewriter\\:\\:writeCalls\\(\\) has parameter \\$calls with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\AbstractRewriter\\:\\:\\$calls type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/AbstractRewriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:addCall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:addCall\\(\\) has parameter \\$call with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:closeParagraph\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:openParagraph\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:openParagraph\\(\\) has parameter \\$pos with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:process\\(\\) has parameter \\$calls with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:process\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:storeCall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:storeCall\\(\\) has parameter \\$call with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:\\$blockClose has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:\\$blockOpen has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:\\$calls has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:\\$inParagraph has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:\\$skipEol has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:\\$stackClose has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:\\$stackOpen has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Block\\:\\:\\$trimNextCdataLeft has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Block.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriter\\:\\:finalise\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/CallWriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriter\\:\\:writeCall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/CallWriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriter\\:\\:writeCall\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/CallWriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriter\\:\\:writeCalls\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/CallWriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriter\\:\\:writeCalls\\(\\) has parameter \\$calls with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/CallWriter.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriterInterface\\:\\:finalise\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/CallWriterInterface.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriterInterface\\:\\:writeCall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/CallWriterInterface.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriterInterface\\:\\:writeCall\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/CallWriterInterface.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriterInterface\\:\\:writeCalls\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/CallWriterInterface.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriterInterface\\:\\:writeCalls\\(\\) has parameter \\$calls with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/CallWriterInterface.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:buildOutput\\(\\) has parameter \\$alignments with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:buildOutput\\(\\) has parameter \\$bodyRows with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:buildOutput\\(\\) has parameter \\$headerRow with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:buildOutput\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:cellText\\(\\) has parameter \\$cellCalls with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:emitFallback\\(\\) has parameter \\$rows with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:groupRows\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:padOrTruncate\\(\\) has parameter \\$row with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:padOrTruncate\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:stripBoundaryEmpty\\(\\) has parameter \\$row with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:stripBoundaryEmpty\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:trimCell\\(\\) has parameter \\$cell with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:trimCell\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:trimCellEdges\\(\\) has parameter \\$row with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:trimCellEdges\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:unescapePipes\\(\\) has parameter \\$row with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\GfmTable\\:\\:unescapePipes\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/GfmTable.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 2 on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Nest.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Nest\\:\\:addCall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Nest.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Nest\\:\\:addCall\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Nest.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Nest\\:\\:writeCall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Nest.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Nest\\:\\:writeCall\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Nest.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Nest\\:\\:writeCalls\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Nest.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Nest\\:\\:writeCalls\\(\\) has parameter \\$calls with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Nest.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Nest\\:\\:\\$closingInstruction has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Nest.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Preformatted\\:\\:\\$pos has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Preformatted.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Preformatted\\:\\:\\$text has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Preformatted.php',
];
$ignoreErrors[] = [
	'message' => '#^Interface dokuwiki\\\\Parsing\\\\Handler\\\\ReWriterInterface has PHPDoc tag @property for property \\$calls with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/ReWriterInterface.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:finalizeTable\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:isTableHeadRow\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableCell\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableCell\\(\\) has parameter \\$call with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableDefault\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableDefault\\(\\) has parameter \\$call with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableEnd\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableEnd\\(\\) has parameter \\$call with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableRowClose\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableRowClose\\(\\) has parameter \\$call with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableRowOpen\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableRowOpen\\(\\) has parameter \\$call with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableRowspan\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableRowspan\\(\\) has parameter \\$call with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableStart\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:tableStart\\(\\) has parameter \\$call with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:\\$countTableHeadRows has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:\\$currentCols has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:\\$currentRow has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:\\$firstCell has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:\\$inTableHead has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:\\$lastCellType has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:\\$maxCols has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:\\$maxRows has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Handler\\\\Table\\:\\:\\$tableCalls has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Handler/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Helpers\\\\Code\\:\\:parseAttributes\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/Code.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Helpers\\\\Code\\:\\:parseHighlightOptions\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/Code.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, bool\\|int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/Code.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Helpers\\\\Escape\\:\\:unescapeBackslashes\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/Escape.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Helpers\\\\HtmlEntity\\:\\:decode\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/HtmlEntity.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Helpers\\\\Link\\:\\:classify\\(\\) has parameter \\$label with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/Link.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Helpers\\\\Link\\:\\:classify\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/Link.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Helpers\\\\TableFinalizer\\:\\:__construct\\(\\) has parameter \\$calls with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/TableFinalizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Helpers\\\\TableFinalizer\\:\\:finalize\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/TableFinalizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Helpers\\\\TableFinalizer\\:\\:\\$calls type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/TableFinalizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Helpers\\\\TableFinalizer\\:\\:\\$cellKeys type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Helpers/TableFinalizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$pattern of function preg_match expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/CloserPattern.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with true will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:addEntryPattern\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:addExitPattern\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:addPattern\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:addSpecialPattern\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:escape\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:mapHandler\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:reduce\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$mode of method dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:decodeSpecial\\(\\) expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$mode of method dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:isModeEnd\\(\\) expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$mode of method dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:isSpecialMode\\(\\) expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:\\$handler \\(dokuwiki\\\\Parsing\\\\Handler\\) in isset\\(\\) is not nullable\\.$#',
	'identifier' => 'isset.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Lexer\\\\Lexer\\:\\:\\$mode_handlers type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between string and false will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/Lexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\ParallelRegex\\:\\:addPattern\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/ParallelRegex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\ParallelRegex\\:\\:getPatterns\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/ParallelRegex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\ParallelRegex\\:\\:split\\(\\) has parameter \\$split with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/ParallelRegex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\ParallelRegex\\:\\:split\\(\\) should return bool but returns string\\|true\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/ParallelRegex.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$pattern of function preg_match expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/ParallelRegex.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Lexer\\\\ParallelRegex\\:\\:\\$labels \\(array\\<string\\>\\) does not accept array\\<bool\\|string\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/ParallelRegex.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Lexer\\\\ParallelRegex\\:\\:\\$patterns \\(array\\<string\\>\\) does not accept array\\<mixed\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/ParallelRegex.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Lexer\\\\ParallelRegex\\:\\:\\$regex \\(string\\) does not accept null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/ParallelRegex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Lexer\\\\StateStack\\:\\:enter\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/StateStack.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\Lexer\\\\StateStack\\:\\:\\$stack has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Lexer/StateStack.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method dokuwiki\\\\Extension\\\\PluginInterface\\:\\:getSort\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method dokuwiki\\\\Extension\\\\PluginInterface\\:\\:getType\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method object\\:\\:getSort\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ModeRegistry\\:\\:getModes\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ModeRegistry\\:\\:getModes\\(\\) should return array\\<array\\> but returns array\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ModeRegistry\\:\\:sortModes\\(\\) has parameter \\$a with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ModeRegistry\\:\\:sortModes\\(\\) has parameter \\$b with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ModeRegistry\\:\\:subParserKey\\(\\) has parameter \\$excludeCategories with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ModeRegistry\\:\\:subParserKey\\(\\) has parameter \\$excludeModes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$acronyms of class dokuwiki\\\\Parsing\\\\ParserMode\\\\Acronym constructor expects array\\<string\\>, list\\<int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function usort expects array\\<array\\{sort\\: int, mode\\: string, obj\\: dokuwiki\\\\Parsing\\\\ParserMode\\\\AbstractMode\\}\\>, array\\<array\\{sort\\: int, mode\\: string, obj\\: dokuwiki\\\\Parsing\\\\ParserMode\\\\AbstractMode\\}\\>\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entities of class dokuwiki\\\\Parsing\\\\ParserMode\\\\Entity constructor expects array\\<string\\>, list\\<int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$smileys of class dokuwiki\\\\Parsing\\\\ParserMode\\\\Smiley constructor expects array\\<string\\>, list\\<int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$Mode of method dokuwiki\\\\Parsing\\\\Parser\\:\\:addMode\\(\\) expects dokuwiki\\\\Parsing\\\\ParserMode\\\\AbstractMode, object given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ModeRegistry\\:\\:\\$modes \\(array\\<array\\{sort\\: int, mode\\: string, obj\\: dokuwiki\\\\Parsing\\\\ParserMode\\\\AbstractMode\\}\\>\\|null\\) does not accept non\\-empty\\-array\\<array\\{sort\\: int, mode\\: string, obj\\: dokuwiki\\\\Parsing\\\\ParserMode\\\\AbstractMode\\}\\|array\\{sort\\: mixed, mode\\: non\\-falsy\\-string, obj\\: dokuwiki\\\\Extension\\\\PluginInterface\\}\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ModeRegistry\\:\\:\\$modes \\(array\\<array\\{sort\\: int, mode\\: string, obj\\: dokuwiki\\\\Parsing\\\\ParserMode\\\\AbstractMode\\}\\>\\|null\\) does not accept non\\-empty\\-array\\<array\\{sort\\: mixed, mode\\: string, obj\\: object\\}\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ModeRegistry.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method dokuwiki\\\\Parsing\\\\Handler\\:\\:_finalize\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function method_exists\\(\\) with dokuwiki\\\\Parsing\\\\Handler and \'finalize\' will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Parser\\:\\:addBaseMode\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Parser\\:\\:addMode\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Parser\\:\\:connectModes\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Parser\\:\\:injectDependencies\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\Parser\\:\\:parse\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/Parser.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Acronym\\:\\:\\$acronyms has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Acronym.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Acronym\\:\\:\\$pattern has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Acronym.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Entity\\:\\:\\$entities has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Entity.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Entity\\:\\:\\$pattern has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Entity.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\Externallink\\:\\:getPatterns\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Externallink.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Externallink\\:\\:\\$patterns has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Externallink.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Externallink\\:\\:\\$schemes has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Externallink.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Filelink\\:\\:\\$pattern has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Filelink.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\GfmCode\\:\\:\\$infoClass has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/GfmCode.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\GfmFile\\:\\:\\$infoClass has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/GfmFile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\GfmLink\\:\\:parseImageDescriptor\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/GfmLink.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method dokuwiki\\\\Parsing\\\\Handler\\\\CallWriterInterface\\:\\:process\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/GfmListblock.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\GfmListblock\\:\\:filterSubCalls\\(\\) has parameter \\$calls with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/GfmListblock.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\GfmListblock\\:\\:filterSubCalls\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/GfmListblock.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/GfmQuote.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\GfmQuote\\:\\:flattenForDwRendering\\(\\) has parameter \\$calls with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/GfmQuote.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\GfmQuote\\:\\:flattenForDwRendering\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/GfmQuote.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function sexplode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Internallink.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\Media\\:\\:parseMedia\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function sexplode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Media.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\Plugin\\:\\:getInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\Plugin\\:\\:loadConfig\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\Plugin\\:\\:locale_xhtml\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\Plugin\\:\\:readDefaultSettings\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\Plugin\\:\\:setupLocale\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$target \\(0\\|0\\.0\\|array\\{\\}\\|string\\|false\\|null\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Plugin\\:\\:\\$conf has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Plugin\\:\\:\\$configloaded has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Plugin\\:\\:\\$lang has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Plugin\\:\\:\\$localised has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Plugin.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between mixed and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Quotes.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between mixed and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Quotes.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function sexplode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Rss.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Smiley\\:\\:\\$pattern has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Smiley.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Smiley\\:\\:\\$smileys has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Smiley.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Windowssharelink\\:\\:\\$pattern has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Windowssharelink.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Parsing\\\\ParserMode\\\\Wordblock\\:\\:__construct\\(\\) has parameter \\$badwords with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Wordblock.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Wordblock\\:\\:\\$badwords has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Wordblock.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Parsing\\\\ParserMode\\\\Wordblock\\:\\:\\$pattern has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Parsing/ParserMode/Wordblock.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Comparison operation "\\<" between int\\<4, 31\\> and 4 is always false\\.$#',
	'identifier' => 'smaller.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Comparison operation "\\>" between int\\<4, 31\\> and 31 is always false\\.$#',
	'identifier' => 'greater.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Instantiated class dokuwiki\\\\Exception not found\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_crypt\\(\\) invoked with 3 parameters, 1\\-2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_djangomd5\\(\\) invoked with 3 parameters, 1\\-2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_djangopbkdf2\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_djangopbkdf2_sha1\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_djangopbkdf2_sha256\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_djangosha1\\(\\) invoked with 3 parameters, 1\\-2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_kmd5\\(\\) invoked with 3 parameters, 1\\-2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_lsmd5\\(\\) invoked with 3 parameters, 1\\-2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_md5\\(\\) invoked with 3 parameters, 1 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_mediawiki\\(\\) invoked with 3 parameters, 1\\-2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_my411\\(\\) invoked with 3 parameters, 1 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_mysql\\(\\) invoked with 3 parameters, 1 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_seafilepbkdf2\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_sha1\\(\\) invoked with 3 parameters, 1 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_sha2\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_sha256\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_sha256\\(\\) has parameter \\$clear with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_sha256\\(\\) has parameter \\$opts with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_sha256\\(\\) has parameter \\$salt with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_sha512\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_sha512\\(\\) has parameter \\$clear with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_sha512\\(\\) has parameter \\$opts with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_sha512\\(\\) has parameter \\$salt with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_smd5\\(\\) invoked with 3 parameters, 1\\-2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_ssha\\(\\) invoked with 3 parameters, 1\\-2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_woltlab\\(\\) has parameter \\$clear with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_woltlab\\(\\) has parameter \\$salt with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:hash_woltlab\\(\\) invoked with 3 parameters, 1\\-2 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PassHash\\:\\:init_salt\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @throws with type dokuwiki\\\\Exception is not subtype of Throwable$#',
	'identifier' => 'throws.notThrowable',
	'count' => 3,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hex2bin expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function str_pad expects string, int\\<4, 31\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$salt of function crypt expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$compute of method dokuwiki\\\\PassHash\\:\\:hash_bcrypt\\(\\) expects int, array\\<string, string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$magic of method dokuwiki\\\\PassHash\\:\\:hash_apr1\\(\\) expects string, array\\<string, string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$magic of method dokuwiki\\\\PassHash\\:\\:hash_drupal_sha512\\(\\) expects string, array\\<string, string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$magic of method dokuwiki\\\\PassHash\\:\\:hash_pmd5\\(\\) expects string, array\\<string, string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$opts of method dokuwiki\\\\PassHash\\:\\:hash_djangopbkdf2\\(\\) expects array, array\\<string, string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$opts of method dokuwiki\\\\PassHash\\:\\:hash_seafilepbkdf2\\(\\) expects array, array\\<string, string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$opts of method dokuwiki\\\\PassHash\\:\\:hash_sha2\\(\\) expects array, array\\<string, string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$salt of function hash_pbkdf2 expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$salt of function hash_pbkdf2 expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$iterations of function hash_pbkdf2 expects int\\<1, max\\>, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of \\|\\| is always false\\.$#',
	'identifier' => 'booleanOr.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Right side of && is always true\\.$#',
	'identifier' => 'booleanAnd.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between 1 and 1 will always evaluate to false\\.$#',
	'identifier' => 'notIdentical.alwaysFalse',
	'count' => 3,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Throwing object of an unknown class dokuwiki\\\\Exception\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PassHash.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_REL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PrefCookie.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PrefCookie\\:\\:decodeData\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PrefCookie.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\PrefCookie\\:\\:encodeData\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PrefCookie.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rawdata of method dokuwiki\\\\PrefCookie\\:\\:decodeData\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/PrefCookie.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\Api\\:\\:call\\(\\) has parameter \\$args with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Api.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between array and null will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Api.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\ApiCall\\:\\:__construct\\(\\) has parameter \\$method with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCall.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\ApiCall\\:\\:__invoke\\(\\) has parameter \\$args with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCall.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\ApiCall\\:\\:getArgs\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCall.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\ApiCall\\:\\:getReturn\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCall.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\ApiCall\\:\\:namedArgsToPositional\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCall.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\ApiCall\\:\\:namedArgsToPositional\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCall.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$function of class ReflectionFunction constructor expects Closure\\|string, callable\\(\\)\\: mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCall.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\|null supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with string will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'ip\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'sizechange\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'sum\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'user\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between dokuwiki\\\\Extension\\\\AuthPlugin and dokuwiki\\\\Extension\\\\AuthPlugin will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\ApiCore\\:\\:getAllPages\\(\\) has parameter \\$hash with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\ApiCore\\:\\:getMethods\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\ApiCore\\:\\:login\\(\\) should return int but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$method of class dokuwiki\\\\Remote\\\\ApiCall constructor expects array\\|string, Closure given\\.$#',
	'identifier' => 'argument.type',
	'count' => 28,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function base64_encode expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$snippet of class dokuwiki\\\\Remote\\\\Response\\\\PageHit constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$func of function search expects callback, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$title of class dokuwiki\\\\Remote\\\\Response\\\\PageHit constructor expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/ApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\IXR\\\\Client\\:\\:__construct\\(\\) has parameter \\$path with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/IXR/Client.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\IXR\\\\Client\\:\\:__construct\\(\\) has parameter \\$port with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/IXR/Client.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\IXR\\\\Client\\:\\:__construct\\(\\) has parameter \\$server with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/IXR/Client.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\IXR\\\\Client\\:\\:__construct\\(\\) has parameter \\$timeout with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/IXR/Client.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\IXR\\\\Client\\:\\:__construct\\(\\) has parameter \\$timeout_io with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/IXR/Client.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\IXR\\\\Client\\:\\:query\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/IXR/Client.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\IXR\\\\Client\\:\\:query\\(\\) has parameter \\$args with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/IXR/Client.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\JsonRpcServer\\:\\:addErrorData\\(\\) has parameter \\$response with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/JsonRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\JsonRpcServer\\:\\:call\\(\\) has parameter \\$args with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/JsonRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\JsonRpcServer\\:\\:createResponse\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/JsonRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\JsonRpcServer\\:\\:createResponse\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/JsonRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\JsonRpcServer\\:\\:returnError\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/JsonRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of method dokuwiki\\\\Remote\\\\JsonRpcServer\\:\\:createResponse\\(\\) expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/JsonRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$json of function json_decode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/JsonRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\JsonRpcServer\\:\\:\\$remote has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/JsonRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method canDo\\(\\) on an unknown class dokuwiki\\\\Remote\\\\AuthPlugin\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method cleanUser\\(\\) on an unknown class dokuwiki\\\\Remote\\\\AuthPlugin\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method getPluginName\\(\\) on an unknown class dokuwiki\\\\Remote\\\\AuthPlugin\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method triggerUserMod\\(\\) on an unknown class dokuwiki\\\\Remote\\\\AuthPlugin\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'href\' on dokuwiki\\\\Remote\\\\Response\\\\Link\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'page\' on dokuwiki\\\\Remote\\\\Response\\\\Link\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on dokuwiki\\\\Remote\\\\Response\\\\Link\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Expression on left side of \\?\\? is not nullable\\.$#',
	'identifier' => 'nullCoalesce.expr',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:getMethods\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyAclCheck\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyAclCheck\\(\\) has parameter \\$groups with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyAclCheck\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyAclCheck\\(\\) has parameter \\$user with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyAppendPage\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyAppendPage\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyAppendPage\\(\\) has parameter \\$params with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyAppendPage\\(\\) has parameter \\$text with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyCreateUser\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyCreateUser\\(\\) has parameter \\$userStruct with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyDeleteAttachment\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyDeleteAttachment\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyDeleteUsers\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyDeleteUsers\\(\\) has parameter \\$usernames with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetAllPages\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetAttachment\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetAttachment\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetAttachments\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetAttachments\\(\\) has parameter \\$ns with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetAttachments\\(\\) has parameter \\$options with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetBackLinks\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetBackLinks\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPage\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPage\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageHTML\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageHTML\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageHTMLVersion\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageHTMLVersion\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageHTMLVersion\\(\\) has parameter \\$rev with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageInfo\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageInfoVersion\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageInfoVersion\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageInfoVersion\\(\\) has parameter \\$rev with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageVersion\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageVersion\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageVersion\\(\\) has parameter \\$rev with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageVersions\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageVersions\\(\\) has parameter \\$first with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPageVersions\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPagelist\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPagelist\\(\\) has parameter \\$ns with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetPagelist\\(\\) has parameter \\$opts with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetRPCVersionSupported\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetRecentChanges\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetRecentChanges\\(\\) has parameter \\$timestamp with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetRecentMediaChanges\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetRecentMediaChanges\\(\\) has parameter \\$timestamp with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetTime\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetTitle\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetVersion\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyGetXMLRPCAPIVersion\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyListLinks\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyListLinks\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyLogin\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyLogin\\(\\) has parameter \\$pass with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyLogin\\(\\) has parameter \\$user with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyLogoff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyPutAttachment\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyPutAttachment\\(\\) has parameter \\$file with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyPutAttachment\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyPutAttachment\\(\\) has parameter \\$params with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyPutPage\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyPutPage\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyPutPage\\(\\) has parameter \\$params with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacyPutPage\\(\\) has parameter \\$text with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacySearch\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacySearch\\(\\) has parameter \\$query with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacySetLocks\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacySetLocks\\(\\) has parameter \\$set with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacygetAttachmentInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\LegacyApiCore\\:\\:legacygetAttachmentInfo\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$auth contains unknown class dokuwiki\\\\Remote\\\\AuthPlugin\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$method of class dokuwiki\\\\Remote\\\\ApiCall constructor expects array\\|string, Closure given\\.$#',
	'identifier' => 'argument.type',
	'count' => 32,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$groups of method dokuwiki\\\\Remote\\\\ApiCore\\:\\:aclCheck\\(\\) expects array\\<string\\>, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/LegacyApiCore.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\ClassResolver\\:\\:getClassUses\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/ClassResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\ClassResolver\\:\\:readSource\\(\\) has parameter \\$file with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/ClassResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\ClassResolver\\:\\:readSource\\(\\) has parameter \\$startline with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/ClassResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\ClassResolver\\:\\:tokenizeSource\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/ClassResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$objectOrClass of class ReflectionClass constructor expects class\\-string\\<T of object\\>\\|T of object, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/ClassResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fclose expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/ClassResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function feof expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/ClassResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fgets expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/ClassResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\OpenApiDoc\\\\ClassResolver\\:\\:\\$classDocs has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/ClassResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\OpenApiDoc\\\\ClassResolver\\:\\:\\$classUses has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/ClassResolver.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Reflector\\:\\:getDeclaringClass\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlock.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Reflector\\:\\:getDocComment\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlock.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\DocBlock\\:\\:getTag\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlock.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\DocBlock\\:\\:getTags\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlock.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\DocBlock\\:\\:getTags\\(\\) should return array but returns string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlock.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset string on string in isset\\(\\) does not exist\\.$#',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlock.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function sexplode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlock.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\OpenApiDoc\\\\DocBlock\\:\\:\\$tags \\(string\\) does not accept array\\<string, list\\<string\\>\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlock.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\OpenApiDoc\\\\DocBlock\\:\\:\\$tags \\(string\\) does not accept default value of type array\\.$#',
	'identifier' => 'property.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlock.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlock.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Reflector\\:\\:getMethods\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockClass.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Reflector\\:\\:getName\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockClass.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Reflector\\:\\:getProperties\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockClass.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\DocBlockClass\\:\\:__construct\\(\\) has parameter \\$reflector with generic class ReflectionClass but does not specify its types\\: T$#',
	'identifier' => 'missingType.generics',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockClass.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Reflector\\:\\:getParameters\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockMethod.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Reflector\\:\\:getReturnType\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockMethod.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot assign offset \'param\' to string\\.$#',
	'identifier' => 'offsetAssign.dimType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockMethod.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot assign offset \'return\' to string\\.$#',
	'identifier' => 'offsetAssign.dimType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockMethod.php',
];
$ignoreErrors[] = [
	'message' => '#^Empty array passed to foreach\\.$#',
	'identifier' => 'foreach.emptyArray',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockMethod.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\DocBlockMethod\\:\\:getContext\\(\\) should return string but returns null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockMethod.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\DocBlockMethod\\:\\:getParameters\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockMethod.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\DocBlockMethod\\:\\:getReturn\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockMethod.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'param\' on string on left side of \\?\\? does not exist\\.$#',
	'identifier' => 'nullCoalesce.offset',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockMethod.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'return\' on string on left side of \\?\\? does not exist\\.$#',
	'identifier' => 'nullCoalesce.offset',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockMethod.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method Reflector\\:\\:getType\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockProperty.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'var\' on string in isset\\(\\) does not exist\\.$#',
	'identifier' => 'isset.offset',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockProperty.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/DocBlockProperty.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between "\\\\n\\\\n\\* " and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\OpenAPIGenerator\\:\\:generate\\(\\) should return string but returns string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\OpenAPIGenerator\\:\\:generateLink\\(\\) has parameter \\$url with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\OpenAPIGenerator\\:\\:getErrorCodes\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\OpenAPIGenerator\\:\\:getMethodArguments\\(\\) has parameter \\$args with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\OpenAPIGenerator\\:\\:getMethodArguments\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\OpenAPIGenerator\\:\\:getMethodDefinition\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\OpenAPIGenerator\\:\\:typeToSchema\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$objectOrClass of class ReflectionClass constructor expects class\\-string\\<T of object\\>\\|T of object, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\OpenApiDoc\\\\OpenAPIGenerator\\:\\:\\$documentation type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/OpenAPIGenerator.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\OpenApiDoc\\\\Type\\:\\:getBaseType\\(\\) invoked with 1 parameter, 0 required\\.$#',
	'identifier' => 'arguments.count',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/Type.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @param references unknown parameter\\: \\$typehint$#',
	'identifier' => 'parameter.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/Type.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\OpenApiDoc\\\\Type\\:\\:\\$context has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/Type.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\OpenApiDoc\\\\Type\\:\\:\\$typehint has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/OpenApiDoc/Type.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\Response\\\\Media\\:\\:__construct\\(\\) has parameter \\$author with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Media.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\Response\\\\Media\\:\\:calculateHash\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Media.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\Response\\\\Media\\:\\:retrieveAuthor\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function md5 expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Media.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\Response\\\\Media\\:\\:\\$revision \\(int\\) does not accept int\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Media.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\Response\\\\Media\\:\\:\\$size \\(int\\) does not accept int\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Media.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\Response\\\\Page\\:\\:calculateHash\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Page.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\Response\\\\Page\\:\\:retrieveAuthor\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Page.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Page.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\Response\\\\Page\\:\\:\\$revision \\(int\\) does not accept int\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Page.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\Response\\\\Page\\:\\:\\$size \\(int\\) does not accept int\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/Response/Page.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\XmlRpcServer\\:\\:__construct\\(\\) has parameter \\$wait with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/XmlRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\XmlRpcServer\\:\\:call\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/XmlRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\XmlRpcServer\\:\\:call\\(\\) has parameter \\$args with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/XmlRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\XmlRpcServer\\:\\:call\\(\\) has parameter \\$methodname with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/XmlRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\XmlRpcServer\\:\\:serve\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/XmlRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Remote\\\\XmlRpcServer\\:\\:serve\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/XmlRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Remote\\\\XmlRpcServer\\:\\:\\$remote has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Remote/XmlRpcServer.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SafeFN\\:\\:decode\\(\\) should return string but returns string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SafeFN\\:\\:safeToUnicode\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SafeFN\\:\\:unicodeToSafe\\(\\) has parameter \\$unicode with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SafeFN\\:\\:validatePrintableUtf8\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SafeFN\\:\\:validatePrintableUtf8\\(\\) has parameter \\$printable_utf8 with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SafeFN\\:\\:validateSafe\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Method SafeFN\\:\\:validateSafe\\(\\) has parameter \\$safe with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @param has invalid value \\(array  int    \\$unicode    an array of unicode codepoints\\)\\: Unexpected token "int", expected variable at offset 109 on line 4$#',
	'identifier' => 'phpDoc.parseError',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SafeFN\\:\\:\\$plain has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SafeFN\\:\\:\\$post_indicator has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Property SafeFN\\:\\:\\$pre_indicator has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/SafeFN.class.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method dokuwiki\\\\Search\\\\Index\\\\AbstractIndex\\:\\:accessCachedValue\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\AbstractCollection\\:\\:countTokens\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\AbstractCollection\\:\\:formatReverseRecord\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\AbstractCollection\\:\\:getReverseAssignments\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\AbstractCollection\\:\\:parseReverseRecord\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\AbstractCollection\\:\\:resolveTokenFrequencies\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\AbstractCollection\\:\\:resolveTokens\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\AbstractCollection\\:\\:saveReverseAssignments\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\AbstractCollection\\:\\:updateIndexes\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of static method dokuwiki\\\\Search\\\\Index\\\\TupleOps\\:\\:aggregateTupleCounts\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$record of static method dokuwiki\\\\Search\\\\Index\\\\TupleOps\\:\\:parseTuples\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/AbstractCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rids of method dokuwiki\\\\Search\\\\Index\\\\AbstractIndex\\:\\:retrieveRows\\(\\) expects array\\<int\\>, list\\<int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/CollectionSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$tokenValue of method dokuwiki\\\\Search\\\\Collection\\\\Term\\:\\:matches\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/CollectionSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$tokenName of method dokuwiki\\\\Search\\\\Collection\\\\Term\\:\\:addMatch\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/CollectionSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/CollectionSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method dokuwiki\\\\Search\\\\Index\\\\AbstractIndex\\:\\:accessCachedValue\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Search/Collection/DirectCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\DirectCollection\\:\\:countTokens\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/DirectCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\DirectCollection\\:\\:resolveTokenFrequencies\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/DirectCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rids of method dokuwiki\\\\Search\\\\Index\\\\AbstractIndex\\:\\:retrieveRows\\(\\) expects array\\<int\\>, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/DirectCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/DirectCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Search/Collection/DirectCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\FrequencyCollection\\:\\:countTokens\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/FrequencyCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Collection\\\\LookupCollection\\:\\:countTokens\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/LookupCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/PageMetaCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Collection/PageMetaCollection.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Exception\\\\IndexLockException\\:\\:__construct\\(\\) has parameter \\$code with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Exception/IndexLockException.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Exception\\\\IndexLockException\\:\\:__construct\\(\\) has parameter \\$message with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Exception/IndexLockException.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'snippet\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always false\\.$#',
	'identifier' => 'if.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\FulltextSearch\\:\\:pageSearch\\(\\) has parameter \\$highlight with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\FulltextSearch\\:\\:pageSearch\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\FulltextSearch\\:\\:pageSearch\\(\\) should return array but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\FulltextSearch\\:\\:pageSearchCallBack\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\FulltextSearch\\:\\:pageSearchCallBack\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\FulltextSearch\\:\\:snippet\\(\\) has parameter \\$highlight with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_filter expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of static method dokuwiki\\\\Utf8\\\\Clean\\:\\:correctIdx\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of static method dokuwiki\\\\Utf8\\\\PhpString\\:\\:substr\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of static method dokuwiki\\\\Utf8\\\\PhpString\\:\\:strlen\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, array\\<int\\<\\-1, max\\>, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/FulltextSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/AbstractIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Class dokuwiki\\\\Search\\\\Index\\\\AbstractIndex implements generic interface IteratorAggregate but does not specify its types\\: TKey, TValue$#',
	'identifier' => 'missingType.generics',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/AbstractIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\AbstractIndex\\:\\:changeRow\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/AbstractIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\AbstractIndex\\:\\:getRowIDs\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/AbstractIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\AbstractIndex\\:\\:retrieveRows\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/AbstractIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\AbstractIndex\\:\\:search\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/AbstractIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\FileIndex\\:\\:accessCachedValue\\(\\) should return int but returns int\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/FileIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\FileIndex\\:\\:getRowIDs\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/FileIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\FileIndex\\:\\:retrieveRows\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/FileIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\FileIndex\\:\\:search\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/FileIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Search\\\\Index\\\\FileIndex\\:\\:\\$ridCache type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/FileIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\MemoryIndex\\:\\:getIterator\\(\\) return type with generic class ArrayIterator does not specify its types\\: TKey, TValue$#',
	'identifier' => 'missingType.generics',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/MemoryIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\MemoryIndex\\:\\:getRowIDs\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/MemoryIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\MemoryIndex\\:\\:retrieveRows\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/MemoryIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\MemoryIndex\\:\\:search\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/MemoryIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\MemoryIndex\\:\\:search\\(\\) should return array but returns array\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/MemoryIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Search\\\\Index\\\\MemoryIndex\\:\\:\\$data \\(array\\<string\\>\\) does not accept list\\<string\\>\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/MemoryIndex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\TupleOps\\:\\:parseTuples\\(\\) has parameter \\$filtermap with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/TupleOps.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\TupleOps\\:\\:parseTuples\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/TupleOps.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Index\\\\TupleOps\\:\\:updateTuple\\(\\) should return string but returns int\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/TupleOps.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Index/TupleOps.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\+\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'body\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'dokuwiki\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'internal_index\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'metadata\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'page\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 8,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'title\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Indexer\\:\\:getAllPages\\(\\) should return array\\<string\\> but returns array\\<mixed\\>\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_keys expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function ksort expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entity of method dokuwiki\\\\Search\\\\Collection\\\\AbstractCollection\\:\\:addEntity\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$entity of method dokuwiki\\\\Search\\\\Collection\\\\DirectCollection\\:\\:addEntity\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function metaFN expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function page_exists expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function rawWiki expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$keys of method dokuwiki\\\\Search\\\\Indexer\\:\\:updateMetadataRegistry\\(\\) expects array\\<string\\>, list\\<int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rid of method dokuwiki\\\\Search\\\\Index\\\\FileIndex\\:\\:changeRow\\(\\) expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$subject of class dokuwiki\\\\Search\\\\Collection\\\\PageMetaCollection constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of static method dokuwiki\\\\Search\\\\Tokenizer\\:\\:getWords\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$content of function io_saveFile expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$tokens of method dokuwiki\\\\Search\\\\Collection\\\\AbstractCollection\\:\\:addEntity\\(\\) expects array\\<string\\>, array\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$tokens of method dokuwiki\\\\Search\\\\Collection\\\\DirectCollection\\:\\:addEntity\\(\\) expects array\\<string\\>, array\\<int, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$data\\[\'page\'\\] \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Search/Indexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\LegacyIndexer\\:\\:__call\\(\\) has parameter \\$args with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/LegacyIndexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\LegacyIndexer\\:\\:lookup\\(\\) has parameter \\$tokens with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/LegacyIndexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\LegacyIndexer\\:\\:lookup\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/LegacyIndexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\LegacyIndexer\\:\\:lookupKey\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/LegacyIndexer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\MetadataSearch\\:\\:filterPages\\(\\) has parameter \\$pages with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/MetadataSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\MetadataSearch\\:\\:filterPages\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/MetadataSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\MetadataSearch\\:\\:lookupKey\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/MetadataSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\MetadataSearch\\:\\:pageLookup\\(\\) should return array\\<string\\> but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/MetadataSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\MetadataSearch\\:\\:pageLookupCallBack\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/MetadataSearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'text\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryEvaluator.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of static method dokuwiki\\\\Utf8\\\\PhpString\\:\\:strtolower\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryEvaluator.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Query\\\\QueryParser\\:\\:convert\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Query\\\\QueryParser\\:\\:revert\\(\\) has parameter \\$and with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Query\\\\QueryParser\\:\\:revert\\(\\) has parameter \\$not with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Query\\\\QueryParser\\:\\:revert\\(\\) has parameter \\$notns with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Query\\\\QueryParser\\:\\:revert\\(\\) has parameter \\$ns with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Query\\\\QueryParser\\:\\:revert\\(\\) has parameter \\$phrases with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 2 might not exist on non\\-empty\\-string\\|null\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array \\(list\\<non\\-empty\\-string\\|null\\>\\) of array_values is already a list, call has no effect\\.$#',
	'identifier' => 'arrayValues.list',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_split expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/../inc/Search/Query/QueryParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Tokenizer\\:\\:getStopwords\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Tokenizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Search\\\\Tokenizer\\:\\:getWords\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Tokenizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function strtr expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Tokenizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of static method dokuwiki\\\\Utf8\\\\Asian\\:\\:separateAsianWords\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Tokenizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Tokenizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Search\\\\Tokenizer\\:\\:\\$Stopwords type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Tokenizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Static property dokuwiki\\\\Search\\\\Tokenizer\\:\\:\\$Stopwords \\(array\\) does not accept list\\<string\\>\\|false\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Search/Tokenizer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Sitemap\\\\Item\\:\\:__construct\\(\\) has parameter \\$priority with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Item.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Sitemap\\\\Item\\:\\:createFromID\\(\\) should return dokuwiki\\\\Sitemap\\\\Item but returns null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Item.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Sitemap\\\\Item\\:\\:\\$changefreq has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Item.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Sitemap\\\\Item\\:\\:\\$lastmod has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Item.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Sitemap\\\\Item\\:\\:\\$priority has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Item.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Sitemap\\\\Item\\:\\:\\$url has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Item.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Mapper.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'ping_urls\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Mapper.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between dokuwiki\\\\Sitemap\\\\Item and dokuwiki\\\\Sitemap\\\\Item will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Mapper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Sitemap\\\\Mapper\\:\\:generate\\(\\) should return bool but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Mapper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Sitemap\\\\Mapper\\:\\:getXML\\(\\) has parameter \\$items with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Mapper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Sitemap\\\\Mapper\\:\\:getXML\\(\\) should return string but returns string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Mapper.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function io_saveFile expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Mapper.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$url of method dokuwiki\\\\HTTP\\\\HTTPClient\\:\\:get\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Mapper.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$name \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Sitemap/Mapper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\StyleUtils\\:\\:cssFixreplacementurls\\(\\) has parameter \\$replacements with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/StyleUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\StyleUtils\\:\\:cssFixreplacementurls\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/StyleUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\StyleUtils\\:\\:cssStyleini\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/StyleUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\StyleUtils\\:\\:getValidatedStyles\\(\\) has parameter \\$stylesheets with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/StyleUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/StyleUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$mode of method dokuwiki\\\\StyleUtils\\:\\:getValidatedStyles\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/StyleUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\StyleUtils\\:\\:\\$defaultReplacements type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/StyleUtils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'last_change\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/BulkSubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\BulkSubscriptionSender\\:\\:sendList\\(\\) has parameter \\$ids with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/BulkSubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$ns of function getRecentsSince expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/BulkSubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$data of method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:add\\(\\) expects string, int\\<1, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/BulkSubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\MediaSubscriptionSender\\:\\:sendMediaDiff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/MediaSubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$size of function filesize_h expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/MediaSubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of method dokuwiki\\\\Subscriptions\\\\SubscriptionSender\\:\\:getMessageID\\(\\) expects string\\|null, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/MediaSubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of method dokuwiki\\\\Subscriptions\\\\SubscriptionSender\\:\\:getMessageID\\(\\) expects string\\|null, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/MediaSubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of method dokuwiki\\\\Subscriptions\\\\SubscriptionSender\\:\\:getMessageID\\(\\) expects string\\|null, int\\<min, \\-1\\>\\|int\\<1, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/PageSubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$server on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:notifyAddresses\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:notifyAddresses\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:remove\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:remove\\(\\) has parameter \\$style with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:remove\\(\\) has parameter \\$user with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:subscribers\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:subscribers\\(\\) has parameter \\$style with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:subscribers\\(\\) has parameter \\$user with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:subscribers\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberManager\\:\\:userSubscription\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$INPUT contains unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function rawurldecode expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberManager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberRegexBuilder\\:\\:buildRegex\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberRegexBuilder.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberRegexBuilder\\:\\:buildRegex\\(\\) has parameter \\$style with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberRegexBuilder.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriberRegexBuilder\\:\\:buildRegex\\(\\) has parameter \\$user with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriberRegexBuilder.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriptionSender\\:\\:send\\(\\) has parameter \\$headers with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriptionSender\\:\\:send\\(\\) has parameter \\$hrep with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Subscriptions\\\\SubscriptionSender\\:\\:send\\(\\) has parameter \\$trep with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Subscriptions\\\\SubscriptionSender\\:\\:\\$mailer has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Subscriptions/SubscriptionSender.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'date\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/TaskRunner.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'trimmedChangelogLines\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TaskRunner.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<0, max\\> on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/TaskRunner.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\TaskRunner\\:\\:run\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TaskRunner.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\TaskRunner\\:\\:runIndexer\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TaskRunner.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\TaskRunner\\:\\:runSitemapper\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TaskRunner.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\TaskRunner\\:\\:sendDigest\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TaskRunner.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\TaskRunner\\:\\:sendGIF\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TaskRunner.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/TaskRunner.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/TaskRunner.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_callable\\(\\) with callable\\(\\)\\: mixed will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/../inc/TreeBuilder/AbstractBuilder.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 2,
	'path' => __DIR__ . '/../inc/TreeBuilder/AbstractBuilder.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @param references unknown parameter\\: \\$flags$#',
	'identifier' => 'parameter.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TreeBuilder/ControlPageBuilder.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getChildren\\(\\) on dokuwiki\\\\TreeBuilder\\\\Node\\\\AbstractNode\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TreeBuilder/Node/AbstractNode.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\TreeBuilder\\\\Node\\\\AbstractNode\\:\\:getNs\\(\\) should return string but returns string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TreeBuilder/Node/AbstractNode.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\TreeBuilder\\\\Node\\\\AbstractNode\\:\\:\\$properties type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TreeBuilder/Node/AbstractNode.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/../inc/TreeBuilder/PageTreeBuilder.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\TreeBuilder\\\\PageTreeBuilder\\:\\:\\$startpages type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TreeBuilder/PageTreeBuilder.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TreeBuilder/TreeSort.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str1 of static method dokuwiki\\\\Utf8\\\\Sort\\:\\:strcmp\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TreeBuilder/TreeSort.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$str2 of static method dokuwiki\\\\Utf8\\\\Sort\\:\\:strcmp\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/TreeBuilder/TreeSort.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Admin\\:\\:getPluginList\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Admin\\:\\:menuSort\\(\\) has parameter \\$a with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Admin\\:\\:menuSort\\(\\) has parameter \\$b with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Admin\\:\\:showMenu\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Admin\\:\\:showMenuItem\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Admin\\:\\:showMenuItem\\(\\) has parameter \\$item with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Admin\\:\\:showSecurityCheck\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Admin\\:\\:showVersion\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Admin\\:\\:\\$forAdmins has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Admin\\:\\:\\$forManagers has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Admin\\:\\:\\$menu type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Diff\\:\\:preProcess\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Diff\\:\\:preference\\(\\) has parameter \\$prefs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Diff\\:\\:preference\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Diff\\:\\:setChangeLog\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Diff\\:\\:\\$changelog has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Diff\\:\\:\\$id has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Diff\\:\\:\\$preference has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Diff\\:\\:\\$rev1 has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Diff\\:\\:\\$rev2 has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Diff.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'intro_locale\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'media_manager\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'target\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\CheckableElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\TagOpenElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\TextareaElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on dokuwiki\\\\Form\\\\LabelElement\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attrs\\(\\) on dokuwiki\\\\Form\\\\Element\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getLabel\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on array\\|dokuwiki\\\\Form\\\\Element\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on array\\|dokuwiki\\\\Form\\\\InputElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on dokuwiki\\\\Form\\\\TextareaElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method val\\(\\) on array\\|dokuwiki\\\\Form\\\\TextareaElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Editor\\:\\:addTextarea\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function p_locale_xhtml expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method dokuwiki\\\\Form\\\\Form\\:\\:setHiddenField\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Editor.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Index\\:\\:formatListItem\\(\\) has parameter \\$item with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Index\\:\\:tagListItem\\(\\) has parameter \\$item with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$func of function search expects callback, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Index\\:\\:\\$ns has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on dokuwiki\\\\Form\\\\LabelElement\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getLabel\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method val\\(\\) on dokuwiki\\\\Form\\\\CheckableElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Login\\:\\:\\$showIcon has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Login.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Media\\\\Display\\:\\:relativeDisplay\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Media/Display.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Media\\\\Display\\:\\:scrollIntoView\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Media/Display.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Media\\\\Display\\:\\:\\$relativeDisplay \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Media/Display.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Media\\\\DisplayRow\\:\\:show\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Media/DisplayRow.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Media\\\\DisplayRow\\:\\:showDetails\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Media/DisplayRow.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of static method dokuwiki\\\\Utf8\\\\PhpString\\:\\:substr\\(\\) expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Media/DisplayRow.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Media/DisplayRow.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/Media/DisplayRow.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of static method dokuwiki\\\\Utf8\\\\PhpString\\:\\:strlen\\(\\) expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Media/DisplayRow.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Media\\\\DisplayTile\\:\\:show\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Media/DisplayTile.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Media\\\\DisplayTile\\:\\:\\$mmUrl \\(string\\) does not accept array\\|string\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Media/DisplayTile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\MediaDiff\\:\\:preProcess\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\MediaDiff\\:\\:setChangeLog\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\MediaDiff\\:\\:showDiffViewSelector\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\MediaDiff\\:\\:showFileDiff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\MediaDiff\\:\\:showImageDiff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dt of function dformat expects int\\|null, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of class dokuwiki\\\\File\\\\MediaFile constructor expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method dokuwiki\\\\Form\\\\Form\\:\\:setHiddenField\\(\\) expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method dokuwiki\\\\Form\\\\Form\\:\\:setHiddenField\\(\\) expects string, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\MediaDiff\\:\\:\\$RevInfo1 has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\MediaDiff\\:\\:\\$RevInfo2 has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\MediaDiff\\:\\:\\$changelog has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\MediaDiff\\:\\:\\$is_img has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$id in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on dokuwiki\\\\Form\\\\CheckableElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaRevisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\MediaRevisions\\:\\:setChangeLog\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaRevisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\MediaRevisions\\:\\:\\$changelog has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaRevisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between int and null will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/MediaRevisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method show\\(\\) on array\\|dokuwiki\\\\Ui\\\\PageDiff\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageConflict.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\PageConflict\\:\\:\\$summary has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageConflict.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\PageConflict\\:\\:\\$text has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageConflict.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\+" between int\\|string and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between int\\<1, max\\>\\|string and 1 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on array\\<string\\>\\|dokuwiki\\\\Form\\\\DropdownElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageDiff\\:\\:buildDropdownSelector\\(\\) has parameter \\$options with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageDiff\\:\\:buildDropdownSelector\\(\\) has parameter \\$side with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageDiff\\:\\:buildRevisionOptions\\(\\) has parameter \\$revs with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageDiff\\:\\:buildRevisionOptions\\(\\) has parameter \\$side with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageDiff\\:\\:buildRevisionOptions\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageDiff\\:\\:insertSoftbreaks\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageDiff\\:\\:preProcess\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageDiff\\:\\:setChangeLog\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageDiff\\:\\:showDiffViewSelector\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of method dokuwiki\\\\Form\\\\DropdownElement\\:\\:val\\(\\) expects array\\<string\\>\\|string\\|null, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$callback of function preg_replace_callback expects callable\\(array\\<string\\>\\)\\: string, Closure\\(mixed\\)\\: \\(non\\-falsy\\-string\\|null\\) given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of function rawWiki expects int\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method dokuwiki\\\\Form\\\\Form\\:\\:setHiddenField\\(\\) expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\PageDiff\\:\\:\\$RevInfo1 has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\PageDiff\\:\\:\\$RevInfo2 has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\PageDiff\\:\\:\\$changelog has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\PageDiff\\:\\:\\$text has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between int and false will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDiff.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method show\\(\\) on array\\|dokuwiki\\\\Ui\\\\PageDiff\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDraft.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method dokuwiki\\\\Form\\\\Form\\:\\:setHiddenField\\(\\) expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageDraft.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on dokuwiki\\\\Form\\\\CheckableElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/PageRevisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageRevisions\\:\\:setChangeLog\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageRevisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\PageRevisions\\:\\:\\$changelog has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageRevisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between int and null will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageRevisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\PageView\\:\\:showrev\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of function html_secedit expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/PageView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of function p_wiki_xhtml expects int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageView.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$date_at of function p_wiki_xhtml expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageView.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\PageView\\:\\:\\$text has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/PageView.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on non\\-empty\\-array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on array\\<string\\>\\|dokuwiki\\\\Form\\\\DropdownElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Recent\\:\\:checkCurrentRevision\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Recent\\:\\:checkCurrentRevision\\(\\) has parameter \\$info with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Recent\\:\\:getRecents\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method dokuwiki\\\\Form\\\\Form\\:\\:setHiddenField\\(\\) expects string, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$ns of function getRecents expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Recent\\:\\:\\$first has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Recent\\:\\:\\$show_changes has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Recent.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Revisions\\:\\:getRevisions\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Revisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Revisions\\:\\:setChangeLog\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Revisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Revisions\\:\\:\\$changelog has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Revisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Revisions\\:\\:\\$id has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Revisions.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'class\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'listItemContent\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'resultBody\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'resultHeader\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on dokuwiki\\\\Form\\\\TagOpenElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method useInput\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:__construct\\(\\) has parameter \\$fullTextResults with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:__construct\\(\\) has parameter \\$highlight with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:__construct\\(\\) has parameter \\$pageLookupResults with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:addDateSelector\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:addFragmentBehaviorLinks\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:addNamespaceSelector\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:addSearchAssistanceElements\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:addSortTool\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:buildPageResultRow\\(\\) has parameter \\$eventData with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:createPagenameFromQuery\\(\\) has parameter \\$parsedQuery with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:getAdditionalNamespacesFromResults\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:getFulltextResultsHTML\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:getFulltextResultsHTML\\(\\) has parameter \\$highlight with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:getPageLookupHTML\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:isFragmentAssistanceAvailable\\(\\) has parameter \\$parsedQuery with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\Search\\:\\:isNamespaceAssistanceAvailable\\(\\) has parameter \\$parsedQuery with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'and\' might not exist on array\\{label\\: mixed, and\\: array\\<string\\>, not\\: array\\<string\\>\\}\\|array\\{label\\: mixed\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'contains\'\\|\'custom\'\\|\'ends\'\\|\'exact\'\\|\'starts\' might not exist on array\\{custom\\?\\: array\\{label\\: mixed\\}, exact\\: array\\{label\\: mixed, and\\: array\\<string\\>, not\\: array\\<string\\>\\}, starts\\: array\\{label\\: mixed, and\\: array\\<non\\-falsy\\-string\\>, not\\: array\\<non\\-falsy\\-string\\>\\}, ends\\: array\\{label\\: mixed, and\\: array\\<non\\-falsy\\-string\\>, not\\: array\\<non\\-falsy\\-string\\>\\}, contains\\: array\\{label\\: mixed, and\\: array\\<non\\-falsy\\-string\\>, not\\: array\\<non\\-falsy\\-string\\>\\}\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'not\' might not exist on array\\{label\\: mixed, and\\: array\\<string\\>, not\\: array\\<string\\>\\}\\|array\\{label\\: mixed\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dt of function dformat expects int\\|null, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$int_date of function date_iso8601 expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$class \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$htmlContent \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Search\\:\\:\\$fullTextResults has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Search\\:\\:\\$highlight has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Search\\:\\:\\$pageLookupResults has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Search\\:\\:\\$parsedQuery has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Search\\:\\:\\$query has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\Search\\:\\:\\$searchState has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/Search.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\SearchState\\:\\:__construct\\(\\) has parameter \\$parsedQuery with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/SearchState.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\SearchState\\:\\:getSearchLink\\(\\) has parameter \\$label with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/SearchState.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\SearchState\\:\\:withFragments\\(\\) has parameter \\$and with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/SearchState.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\SearchState\\:\\:withFragments\\(\\) has parameter \\$not with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/SearchState.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\SearchState\\:\\:withFragments\\(\\) has parameter \\$phrases with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/SearchState.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\SearchState\\:\\:withNamespace\\(\\) has parameter \\$notns with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/SearchState.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\SearchState\\:\\:withSorting\\(\\) has parameter \\$sort with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/SearchState.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\SearchState\\:\\:withTimeLimitations\\(\\) has parameter \\$after with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/SearchState.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\SearchState\\:\\:withTimeLimitations\\(\\) has parameter \\$before with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/SearchState.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\Ui\\\\SearchState\\:\\:\\$parsedQuery type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/SearchState.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attrs\\(\\) on dokuwiki\\\\Form\\\\CheckableElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/Subscribe.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on array\\|dokuwiki\\\\Form\\\\InputElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 6,
	'path' => __DIR__ . '/../inc/Ui/UserProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on dokuwiki\\\\Form\\\\LabelElement\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 6,
	'path' => __DIR__ . '/../inc/Ui/UserProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getLabel\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Ui/UserProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on array\\|dokuwiki\\\\Form\\\\CheckableElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/UserProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method val\\(\\) on dokuwiki\\\\Form\\\\CheckableElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/UserProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\UserProfile\\:\\:updateProfileForm\\(\\) has parameter \\$userinfo with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/UserProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method dokuwiki\\\\Ui\\\\UserProfile\\:\\:tokenForm\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/UserProfile.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on array\\|dokuwiki\\\\Form\\\\InputElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 5,
	'path' => __DIR__ . '/../inc/Ui/UserRegister.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on dokuwiki\\\\Form\\\\LabelElement\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 5,
	'path' => __DIR__ . '/../inc/Ui/UserRegister.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getLabel\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Ui/UserRegister.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Ui/UserResendPwd.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on dokuwiki\\\\Form\\\\LabelElement\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Ui/UserResendPwd.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Ui\\\\UserResendPwd\\:\\:formSetNewPassword\\(\\) has parameter \\$token with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Ui/UserResendPwd.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Asian\\:\\:splitAsianWords\\(\\) should return array\\<string\\> but returns list\\<string\\>\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Asian.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Clean\\:\\:replaceBadBytes\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Clean.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Clean\\:\\:stripspecials\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Clean.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Conversion\\:\\:decodeAnyEntity\\(\\) should return string but returns string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Conversion\\:\\:decodeNumericEntity\\(\\) has parameter \\$ent with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Conversion\\:\\:fromHtml\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Conversion\\:\\:fromLatin1\\(\\) has parameter \\$string with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Conversion\\:\\:fromLatin1\\(\\) should return string but returns array\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$arr of static method dokuwiki\\\\Utf8\\\\Unicode\\:\\:toUtf8\\(\\) expects array, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$codepoint of function chr expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$num of function dechex expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$callback of function preg_replace_callback expects callable\\(array\\<string\\>\\)\\: string, Closure\\(mixed\\)\\: \\(string\\|false\\) given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$callback of function preg_replace_callback expects callable\\(array\\<string\\>\\)\\: string, Closure\\(string\\)\\: string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Part \\$cp \\(mixed\\) of encapsed string cannot be cast to string\\.$#',
	'identifier' => 'encapsedStringPart.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Utf8/Conversion.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 4,
	'path' => __DIR__ . '/../inc/Utf8/PhpString.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\PhpString\\:\\:ltrim\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/PhpString.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\PhpString\\:\\:rtrim\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/PhpString.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\PhpString\\:\\:strpos\\(\\) should return int but returns false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/PhpString.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\PhpString\\:\\:strtolower\\(\\) should return string but returns string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/PhpString.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\PhpString\\:\\:ucwords\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/PhpString.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 1 might not exist on array\\{\\}\\|array\\{non\\-empty\\-string, non\\-empty\\-string, string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/PhpString.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 2 might not exist on array\\{\\}\\|array\\{non\\-empty\\-string, non\\-empty\\-string, string\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/PhpString.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between string and null will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/PhpString.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 4,
	'path' => __DIR__ . '/../inc/Utf8/PhpString.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Sort\\:\\:asort\\(\\) has parameter \\$array with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Sort\\:\\:asortFN\\(\\) has parameter \\$array with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Sort\\:\\:getCollator\\(\\) should return Collator but returns null\\.$#',
	'identifier' => 'return.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Sort\\:\\:ksort\\(\\) has parameter \\$array with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Sort\\:\\:sort\\(\\) has parameter \\$array with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Sort\\:\\:strcmp\\(\\) should return int but returns int\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Sort\\:\\:useIntl\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$callback of function uasort expects callable\\(mixed, mixed\\)\\: int, Closure\\(mixed, mixed\\)\\: \\(int\\|false\\) given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$callback of function uksort expects callable\\(int\\|string, int\\|string\\)\\: int, Closure\\(string, string\\)\\: \\(int\\|false\\) given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 5,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$collator in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 5,
	'path' => __DIR__ . '/../inc/Utf8/Sort.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Table\\:\\:lowerAccents\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Table\\:\\:lowerCaseToUpperCase\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Table\\:\\:romanization\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Table\\:\\:upperAccents\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Table\\:\\:upperCaseToLowerCase\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Table.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "&" between mixed and 63 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Utf8/Unicode.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Utf8/Unicode.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\>\\>" between mixed and 12 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/Utf8/Unicode.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\>\\>" between mixed and 18 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Unicode.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\>\\>" between mixed and 6 results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 3,
	'path' => __DIR__ . '/../inc/Utf8/Unicode.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Unicode.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\Utf8\\\\Unicode\\:\\:toUtf8\\(\\) has parameter \\$arr with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Unicode.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$codepoint of function chr expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/Utf8/Unicode.php',
];
$ignoreErrors[] = [
	'message' => '#^Function act_clean\\(\\) has parameter \\$act with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/actions.php',
];
$ignoreErrors[] = [
	'message' => '#^Function act_clean\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/actions.php',
];
$ignoreErrors[] = [
	'message' => '#^Function act_dispatch\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/actions.php',
];
$ignoreErrors[] = [
	'message' => '#^Function act_sendheaders\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/actions.php',
];
$ignoreErrors[] = [
	'message' => '#^Function act_sendheaders\\(\\) has parameter \\$headers with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/actions.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between \\(int\\|string\\) and null will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/actions.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between mixed and \'\'\\|\'b\'\\|\'c\'\\|\'d\'\\|\'f\'\\|\'g\'\\|\'h\'\\|\'j\'\\|\'k\'\\|\'l\'\\|\'m\'\\|\'n\'\\|\'p\'\\|\'r\'\\|\'s\'\\|\'t\'\\|\'v\'\\|\'w\'\\|\'z\' results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'auth\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 7,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'bc\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'buid\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'info\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'mail\' on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'pass\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'password\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'time\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'token\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'user\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot use array destructuring on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonArray',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_REL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_aclcheck\\(\\) has parameter \\$groups with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_aclcheck\\(\\) should return int but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_aclcheck_cb\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_cookiesalt\\(\\) should return string but returns string\\|true\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_cryptPassword\\(\\) should return string but returns false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_getCookie\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_isMember\\(\\) has parameter \\$groups with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_isadmin\\(\\) has parameter \\$groups with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_ismanager\\(\\) has parameter \\$groups with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_loadACL\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_login_wrapper\\(\\) has parameter \\$evdata with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_logoff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_nameencode_callback\\(\\) has parameter \\$matches with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function auth_pwgen\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Function updateprofile\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, Closure\\(string\\)\\: string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$foruser of function auth_pwgen expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function getNS expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$length of function random_bytes expects int\\<1, max\\>, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of function auth_sendPassword expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$pass of function auth_login expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function sexplode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$groups of function auth_aclcheck expects array\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$length of function substr expects int\\|null, float\\|int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Right side of && is always true\\.$#',
	'identifier' => 'booleanAnd.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between string and null will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$id on left side of \\?\\? always exists and is not nullable\\.$#',
	'identifier' => 'nullCoalesce.variable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$server on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'date\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'date\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 7,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'mode\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'perms\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'type\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _handleRecentLogLine\\(\\) has parameter \\$seen with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _handleRecentLogLine\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Function addLogEntry\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Function addLogEntry\\(\\) has parameter \\$flags with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Function addMediaLogEntry\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Function addMediaLogEntry\\(\\) has parameter \\$flags with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getRecents\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getRecentsSince\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Function parseChangelogLine\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$INPUT contains unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$media_rec might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$rec might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../inc/changelog.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$server on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 5,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\?\' and array\\<string\\>\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\?\' and non\\-empty\\-array\\<string\\>\\|non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'_detail\\?\'\\|\'_media\\?\'\\|\'lib/exe/detail\\.php\\?\'\\|\'lib/exe/fetch\\.php\\?\' and non\\-empty\\-array\\<string\\>\\|non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between mixed and \' interwiki iw_user\' results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between mixed and string results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with non\\-empty\\-list\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_null\\(\\) with Doku_Renderer_xhtml will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 2,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method str\\(\\) on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to static method getRunning\\(\\) on an unknown class TestRequest\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'addresslist\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'bc\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'class\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'date\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'doreplace\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'ip\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'last_change\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'link\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'msg\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 7,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'rel\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'sum\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'textonly\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tpl\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tplfile\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'url\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'user\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'userlink\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'username\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 3,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Default value of the parameter \\#7 \\$current_rev \\(false\\) of function notify\\(\\) is incompatible with type int\\|string\\.$#',
	'identifier' => 'parameter.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function basicinfo\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function blank\\(\\) has parameter \\$in with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function breadcrumbs\\(\\) should return array\\<string\\> but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function buildAttributes\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function buildURLparams\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function checkwordblock\\(\\) should return bool but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function cleanText\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function exportlink\\(\\) has parameter \\$urlParameters with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getGoogleQuery\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getGoogleQuery\\(\\) should return array\\|string but returns list\\<string\\>\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function jsinfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function lock\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function mediainfo\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function pageTemplate\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function pageinfo\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function parsePageTemplate\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function parsePageTemplate\\(\\) should return string but returns array\\<string\\>\\|string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function rawLocale\\(\\) should return string but returns bool\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function saveWikiText\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function send_redirect\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function set_doku_pref\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function sexplode\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function stripctl\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function stripsourcemaps\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function userlink\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Function wl\\(\\) has parameter \\$urlParameters with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between dokuwiki\\\\Extension\\\\AuthPlugin and dokuwiki\\\\Extension\\\\AuthPlugin will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$INPUT contains unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 3,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var with type Doku_Renderer_xhtml is not subtype of native type null\\.$#',
	'identifier' => 'varTag.nativeType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_shift expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of function parsePageTemplate expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function io_readFile expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$link of method Doku_Renderer_xhtml\\:\\:_formatLink\\(\\) expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rev of method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getRevisionInfo\\(\\) expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$separator of function explode expects non\\-empty\\-string, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of static method dokuwiki\\\\Utf8\\\\Clean\\:\\:isUtf8\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, array\\<mixed\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$subscriber_mail of method dokuwiki\\\\Subscriptions\\\\PageSubscriptionSender\\:\\:sendPageDiff\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function array_key_exists expects array, array\\<string, int\\|string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$offset of static method dokuwiki\\\\Utf8\\\\PhpString\\:\\:substr\\(\\) expects int, float given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, array\\<int, mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function sexplode expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match_all expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$w of function media_get_token expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$w of function media_get_token expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$h of function media_get_token expects int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$h of function media_get_token expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$length of function substr expects int\\|null, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$length of static method dokuwiki\\\\Utf8\\\\PhpString\\:\\:substr\\(\\) expects int\\|null, float given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$rev of method dokuwiki\\\\Subscriptions\\\\PageSubscriptionSender\\:\\:sendPageDiff\\(\\) expects int\\|null, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#6 \\$current_rev of method dokuwiki\\\\Subscriptions\\\\PageSubscriptionSender\\:\\:sendPageDiff\\(\\) expects int\\|null, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter &\\$text by\\-ref type of function stripsourcemaps\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'parameterByRef.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$doreplace in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$id in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$id might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 7,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$info in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$text on left side of \\?\\? always exists and is not nullable\\.$#',
	'identifier' => 'nullCoalesce.variable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$tpl in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$tpl might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$tplfile in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/common.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with string will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/../inc/compatibility.php',
];
$ignoreErrors[] = [
	'message' => '#^Function gzopen64 not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/compatibility.php',
];
$ignoreErrors[] = [
	'message' => '#^Function gzseek64 not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/compatibility.php',
];
$ignoreErrors[] = [
	'message' => '#^Function gztell64 not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/compatibility.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$config_cascade might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/config_cascade.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access an offset on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Default value of the parameter \\#4 \\$combine \\(string\\) of function retrieveConfig\\(\\) is incompatible with type callback\\.$#',
	'identifier' => 'parameter.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function actionOK\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function array_merge_with_removal\\(\\) has parameter \\$current with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function array_merge_with_removal\\(\\) has parameter \\$new with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function array_merge_with_removal\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function confToHash\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function conf_decodeString\\(\\) should return string but returns string\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getAcronyms\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getCdnUrls\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getCdnUrls\\(\\) should return array but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getConfigFiles\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getEntities\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getInterwiki\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getMimeTypes\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getSchemes\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getSmileys\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getWordblocks\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function jsonToArray\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function jsonToArray\\(\\) should return array but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function linesToHash\\(\\) has parameter \\$lines with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function linesToHash\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function mimetype\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function retrieveConfig\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function retrieveConfig\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between dokuwiki\\\\Extension\\\\AuthPlugin and dokuwiki\\\\Extension\\\\AuthPlugin will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 7,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Invoking callable on an unknown class callback\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_pad expects array, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function call_user_func_array expects callable\\(\\)\\: mixed, callback given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$json of function json_decode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, array\\<string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$callback of function array_filter expects \\(callable\\(mixed\\)\\: bool\\)\\|null, Closure\\(string\\)\\: int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$fn of function retrieveConfig expects callback, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 7,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$combine of function retrieveConfig expects callback, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\$combine of function retrieveConfig\\(\\) has invalid type callback\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\$fn of function retrieveConfig\\(\\) has invalid type callback\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/confutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function Doku_Handler_Parse_Media\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function Doku_Handler_Parse_Media\\(\\) has parameter \\$match with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function ft_pageSearch\\(\\) has parameter \\$highlight with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function ft_pageSearch\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function ft_queryParser\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function ft_snippet\\(\\) has parameter \\$highlight with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function ft_snippet\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function idx_getIndex\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function idx_getIndex\\(\\) should return array but returns list\\<string\\>\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function idx_indexLengths\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function idx_indexLengths\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function idx_listIndexLengths\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function idx_lookup\\(\\) has parameter \\$words with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function idx_lookup\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function mail_isvalid\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function mail_isvalid\\(\\) has parameter \\$email with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function mail_quotedprintable_encode\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function mail_quotedprintable_encode\\(\\) has parameter \\$bEmulate_imap_8bit with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function mail_quotedprintable_encode\\(\\) has parameter \\$maxlen with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function mail_quotedprintable_encode\\(\\) has parameter \\$sText with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function obfuscate\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function obfuscate\\(\\) has parameter \\$email with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_get_parsermodes\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_sort_modes\\(\\) has parameter \\$a with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_sort_modes\\(\\) has parameter \\$b with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Function ptln\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Base64\\:\\:__construct\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Client\\:\\:__construct\\(\\) has parameter \\$path with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Client\\:\\:__construct\\(\\) has parameter \\$port with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Client\\:\\:__construct\\(\\) has parameter \\$server with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Client\\:\\:__construct\\(\\) has parameter \\$timeout with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Client\\:\\:__construct\\(\\) has parameter \\$timeout_io with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_ClientMulticall\\:\\:__construct\\(\\) has parameter \\$path with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_ClientMulticall\\:\\:__construct\\(\\) has parameter \\$port with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_ClientMulticall\\:\\:__construct\\(\\) has parameter \\$server with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Date\\:\\:__construct\\(\\) has parameter \\$time with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Error\\:\\:__construct\\(\\) has parameter \\$code with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Error\\:\\:__construct\\(\\) has parameter \\$message with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Message\\:\\:__construct\\(\\) has parameter \\$message with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Request\\:\\:__construct\\(\\) has parameter \\$args with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Request\\:\\:__construct\\(\\) has parameter \\$method with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Server\\:\\:__construct\\(\\) has parameter \\$callbacks with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Server\\:\\:__construct\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Server\\:\\:__construct\\(\\) has parameter \\$wait with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Value\\:\\:__construct\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Method IXR_Value\\:\\:__construct\\(\\) has parameter \\$type with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/deprecated.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/farm.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function parse_str expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/farm.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function rtrim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/farm.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/farm.php',
];
$ignoreErrors[] = [
	'message' => '#^Function checkFileStatus\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/fetch.functions.php',
];
$ignoreErrors[] = [
	'message' => '#^Function sendFile\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/fetch.functions.php',
];
$ignoreErrors[] = [
	'message' => '#^Function sendFile\\(\\) has parameter \\$csp with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/fetch.functions.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$timestamp of function http_conditionalRequest expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/fetch.functions.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$size of function http_rangeRequest expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/fetch.functions.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$mime of function http_rangeRequest expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/fetch.functions.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter &\\$file by\\-ref type of function checkFileStatus\\(\\) expects string, string\\|false given\\.$#',
	'identifier' => 'parameterByRef.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/fetch.functions.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'form_\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_null\\(\\) with array\\|string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 2,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_null\\(\\) with int\\|string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_null\\(\\) with string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 3,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_button\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_checkboxfield\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_closetag\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_field\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_fieldright\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_filefield\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_hidden\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_listboxfield\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeButton\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeButton\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeCheckboxField\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeCheckboxField\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeCloseTag\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeField\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeField\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeFieldRight\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeFieldRight\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeFileField\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeFileField\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeListboxField\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeListboxField\\(\\) has parameter \\$selected with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeListboxField\\(\\) has parameter \\$values with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeListboxField\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeMenuField\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeMenuField\\(\\) has parameter \\$values with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeMenuField\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeOpenTag\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeOpenTag\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makePasswordField\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makePasswordField\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeRadioField\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeRadioField\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeTag\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeTag\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeTextField\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeTextField\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeWikiText\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_makeWikiText\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_menufield\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_openfieldset\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_opentag\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_passwordfield\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_radiofield\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_tag\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_textfield\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Function form_wikitext\\(\\) has parameter \\$attrs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:addElement\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:addElement\\(\\) has parameter \\$elem with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:addHidden\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:addRadioSet\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:addRadioSet\\(\\) has parameter \\$entries with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:endFieldset\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:getElementAt\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:insertElement\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:insertElement\\(\\) has parameter \\$elem with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:printForm\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:replaceElement\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:replaceElement\\(\\) has parameter \\$elem with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Form\\:\\:startFieldset\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$offset of function array_splice expects int, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Form\\:\\:\\$_content has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Form\\:\\:\\$_hidden has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Form\\:\\:\\$_infieldset has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Form\\:\\:\\$params has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/form.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_null\\(\\) with Doku_Renderer_xhtml will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'hid\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'target\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method show\\(\\) on array\\|dokuwiki\\\\Ui\\\\PageDiff\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_TOC\\(\\) has parameter \\$toc with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_backlinks\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_buildlist\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_conflict\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_debug\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_denied\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_diff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_draft\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_edit\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_edit_form\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_edit_form\\(\\) has parameter \\$param with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_flashobject\\(\\) has parameter \\$atts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_flashobject\\(\\) has parameter \\$flashvars with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_flashobject\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_hilight\\(\\) has parameter \\$phrases with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_hilight\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_index\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_li_default\\(\\) has parameter \\$item with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_li_index\\(\\) has parameter \\$item with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_list_index\\(\\) has parameter \\$item with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_list_toc\\(\\) has parameter \\$item with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_locked\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_login\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_mktocitem\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_msgarea\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_recent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_register\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_resendpwd\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_revisions\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_secedit\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_secedit_button\\(\\) has parameter \\$matches with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_secedit_button\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_secedit_get_button\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_show\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_showrev\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_tabs\\(\\) has parameter \\$tabs with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_updateprofile\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_wikilink\\(\\) has parameter \\$search with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Function html_wikilink\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between dokuwiki\\\\Extension\\\\AuthPlugin and dokuwiki\\\\Extension\\\\AuthPlugin will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$MSG has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var with type Doku_Renderer_xhtml is not subtype of native type null\\.$#',
	'identifier' => 'varTag.nativeType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of method dokuwiki\\\\Ui\\\\Editor\\:\\:addTextarea\\(\\) expects array\\{wr\\: bool, media_manager\\: bool, target\\: string, intro_locale\\: string, form\\: dokuwiki\\\\Form\\\\Form\\}, array given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$path of function dirname expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$locale of function setlocale expects array\\|string\\|null, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$search of method Doku_Renderer_xhtml\\:\\:internallink\\(\\) expects string\\|null, array\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$MSG in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$sizechange in isset\\(\\) always exists and is not nullable\\.$#',
	'identifier' => 'isset.variable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/html.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_HAS_GZIP not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_REL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function http_cached\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function http_cached_finish\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function http_conditionalRequest\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function http_rangeRequest\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function http_sendfile\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function http_status\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_starts_with expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function ltrim expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$timestamp of function http_conditionalRequest expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/httputils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'"\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'ERROR\\(\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between mixed and non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with string will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'file\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'line\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'lvl\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'msg\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function check\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function checkUpdateMessages\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function dbg\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function dbg_backtrace\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function dbg_deprecated\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function dbglog\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function debug_guard\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function debug_guard\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getOsRelease\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getRuntimeVersions\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getVersionData\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function info_msg_allowed\\(\\) has parameter \\$msg with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function msg\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'type\' might not exist on array\\{function\\: string, line\\?\\: int, file\\?\\: string, class\\: class\\-string, type\\?\\: \'\\-\\>\'\\|\'\\:\\:\', args\\?\\: list\\<mixed\\>, object\\?\\: object\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of function zlib_decode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ini_string of function parse_ini_string expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$path of static method dokuwiki\\\\Utf8\\\\PhpString\\:\\:basename\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$locale of function setlocale expects array\\|string\\|null, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$timestamp of function date expects int\\|null, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Right side of && is always true\\.$#',
	'identifier' => 'booleanAnd.rightAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/infoutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'msg\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_SESSION_PATH not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Function getBaseURL\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Function init_creationmodes\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Function init_files\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Function init_lang\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Function init_path\\(\\) never returns bool so it can be removed from the return type\\.$#',
	'identifier' => 'return.unusedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Function init_paths\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Function init_session\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Function is_ssl\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Function nice_die\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'canonical\' does not exist on array\\{\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'compression\' does not exist on array\\{gzip_output\\: int\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'cookiedir\' does not exist on array\\{gzip_output\\: int\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'cookiedir\' on array\\{gzip_output\\: int\\} in empty\\(\\) does not exist\\.$#',
	'identifier' => 'empty.offset',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'gzip_output\' does not exist on array\\{\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'lang\' does not exist on array\\{gzip_output\\: int\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'license\' on array\\{\\} in empty\\(\\) does not exist\\.$#',
	'identifier' => 'empty.offset',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'main\' on array\\{\\} in empty\\(\\) does not exist\\.$#',
	'identifier' => 'empty.offset',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'securecookie\' does not exist on array\\{\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'template\' does not exist on array\\{\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$filename of function file_exists expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$filename of function is_writable expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_contains expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_ends_with expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$path of function dirname expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function preg_quote expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between array\\{\\} and array\\{\\} will always evaluate to true\\.$#',
	'identifier' => 'identical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 2,
	'path' => __DIR__ . '/../inc/init.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\|bool\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between array\\|string\\|true and string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with string will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access an offset on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \\(int\\|string\\) on non\\-empty\\-array\\|bool\\|string\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_HAS_BZIP not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 4,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_HAS_GZIP not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 3,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _io_readWikiPage_action\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _io_readWikiPage_action\\(\\) should return string but returns bool\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _io_writeWikiPage_action\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function bzfile\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function io_createNamespace\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function io_grep\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function io_grep\\(\\) should return array but returns false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function io_lock\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function io_makeFileDir\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function io_readFile\\(\\) should return bool\\|string but returns array\\|bool\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function io_readWikiPage\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function io_unlock\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Function io_writeWikiPage\\(\\) should return bool but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function end expects array\\|object, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$context of function inflate_add expects InflateContext, InflateContext\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$context of function inflate_get_read_len expects InflateContext, InflateContext\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$context of function inflate_get_status expects InflateContext, InflateContext\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$enable of function ignore_user_abort expects bool\\|null, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function io_readFile expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function io_saveFile expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$filename of function touch expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$prefix of function uniqid expects string, int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function gzclose expects resource, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function gzwrite expects resource, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of function cleanText expects string, array\\|string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, array\\|string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array, array\\|string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function preg_grep expects array, array\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function unpack expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$length of function substr expects int\\|null, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, array\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter &\\$output by\\-ref type of function io_exec\\(\\) expects string, \\(string\\|false\\) given\\.$#',
	'identifier' => 'parameterByRef.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between array\\|bool\\|string and null will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between false and false will always evaluate to true\\.$#',
	'identifier' => 'identical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/io.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function spl_autoload_register expects \\(callable\\(string\\)\\: void\\)\\|null, Closure\\(string\\)\\: bool given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/load.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$length of function substr expects int\\|null, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/load.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type array\\|string supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between 0 and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\<a href\\="\' and array\\|string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'data\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'del\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'error\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'ns\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'query\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'size\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tmp_name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'unl\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 2 on array\\{0\\: int\\<0, max\\>, 1\\: int\\<0, max\\>, 2\\: int, 3\\: string, mime\\: string, channels\\?\\: int, bits\\?\\: int\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\CheckableElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\TextareaElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attr\\(\\) on dokuwiki\\\\Form\\\\TextareaElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attrs\\(\\) on dokuwiki\\\\Form\\\\Element\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method attrs\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on dokuwiki\\\\Form\\\\CheckableElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method val\\(\\) on dokuwiki\\\\Form\\\\CheckableElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method val\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method val\\(\\) on dokuwiki\\\\Form\\\\TextareaElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Default value of the parameter \\#2 \\$meta \\(false\\) of function media_getTag\\(\\) is incompatible with type JpegMeta\\.$#',
	'identifier' => 'parameter.defaultValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _media_file_diff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _media_file_diff\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _media_get_display_param\\(\\) has parameter \\$values with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _media_get_display_param\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _media_upload_action\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _media_upload_action\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_alternativefiles\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_details\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_diff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_file_diff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_file_tags\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_filelist\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_filesinuse\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_filesinuse\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_getTag\\(\\) has parameter \\$tags with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_getTag\\(\\) should return string but returns string\\|true\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_getuploadsize\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_image_diff\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_image_diff\\(\\) has parameter \\$l_size with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_image_diff\\(\\) has parameter \\$r_size with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_inuse\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_managerURL\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_managerURL\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_metasave\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_notify\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_notify\\(\\) has parameter \\$current_rev with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_nstree\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_nstree_item\\(\\) has parameter \\$item with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_nstree_li\\(\\) has parameter \\$item with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_preview_buttons\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_save\\(\\) has parameter \\$file with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_save\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_save\\(\\) should return array\\|string\\|false but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_saveOldRevision\\(\\) should return int but returns int\\<0, max\\>\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_saveOldRevision\\(\\) should return int but returns string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_searchform\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_searchlist\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_tab_edit\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_tab_files\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_tab_files_options\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_tab_history\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_tab_search\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_tab_upload\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_tab_view\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_tabs_details\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_tabs_files\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_trackfiles\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_upload\\(\\) has parameter \\$file with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_upload_finish\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Function media_uploadform\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of function search expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date of function addMediaLogEntry expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dt of function dformat expects int\\|null, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function mimetype expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$fn_tmp of function media_upload_finish expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$from of function stream_copy_to_stream expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$mediaFile of class dokuwiki\\\\Ui\\\\Media\\\\DisplayRow constructor expects dokuwiki\\\\File\\\\MediaFile, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$mediaFile of class dokuwiki\\\\Ui\\\\Media\\\\DisplayTile constructor expects dokuwiki\\\\File\\\\MediaFile, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$meta of function media_file_tags expects JpegMeta, JpegMeta\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$rev of method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getRevisionInfo\\(\\) expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function preg_quote expects string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function preg_quote expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fclose expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function php_to_byte expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$fn of function media_upload_finish expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of function mediaFN expects int\\|string, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$to of function stream_copy_to_stream expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method dokuwiki\\\\Form\\\\Form\\:\\:setHiddenField\\(\\) expects string, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$value of method dokuwiki\\\\Form\\\\Form\\:\\:setHiddenField\\(\\) expects string, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$func of function search expects callback, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$id of function media_upload_finish expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$imime of function media_upload_finish expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$overwrite of function media_upload_finish expects bool, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#6 \\$move of function media_upload_finish expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#7 \\$sizechange of function addMediaLogEntry expects int\\|null, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of \\|\\| is always true\\.$#',
	'identifier' => 'booleanOr.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between 0 and 0 will always evaluate to true\\.$#',
	'identifier' => 'identical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Trying to invoke string but it might not be a callable\\.$#',
	'identifier' => 'callable.nonCallable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/media.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$server on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 10,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method str\\(\\) on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'hidden\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _isHiddenPage\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _isHiddenPage\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function cleanID\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function isHiddenPage\\(\\) should return bool but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function metaFiles\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function metaFiles\\(\\) should return array but returns array\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function resolve_mediaid\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function resolve_pageid\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function sectionID\\(\\) has parameter \\$check with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function wikiFN\\(\\) has parameter \\$clean with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function wikiFN\\(\\) has parameter \\$raw_id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function wikiFN\\(\\) has parameter \\$rev with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$INPUT contains unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date_at of method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getLastRevisionAt\\(\\) expects float\\|int, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function noNS expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function urldecode expects string, array\\|float\\|int\\|string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\!\\=\\= between string and false will always evaluate to true\\.$#',
	'identifier' => 'notIdentical.alwaysTrue',
	'count' => 3,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between string and false will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pageutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_code\\:\\:code\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/code.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_code\\:\\:document_end\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/code.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_code\\:\\:file\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/code.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_code\\:\\:\\$_codeblock has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/code.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between string and non\\-empty\\-array\\|non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with string\\|null will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:_firstimage\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:_getLinkTitle\\(\\) has parameter \\$title with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:_recordMediaUsage\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:acronym\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:apostrophe\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:camelcaselink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:cdata\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:code\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:document_end\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:document_start\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:doublequoteclosing\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:doublequoteopening\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:emaillink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:emaillink\\(\\) has parameter \\$name with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:entity\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:externallink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:externallink\\(\\) has parameter \\$name with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:externalmedia\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:file\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:footnote_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:footnote_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:header\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:hr\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:internallink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:internallink\\(\\) has parameter \\$name with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:internalmedia\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:interwikilink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:interwikilink\\(\\) has parameter \\$name with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:linebreak\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:listitem_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:listitem_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:listo_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:listu_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:locallink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:multiplyentity\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:p_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:p_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:preformatted\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:quote_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:quote_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:rss\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:rss\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:singlequoteclosing\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:singlequoteopening\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:smiley\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:toc_additem\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:windowssharelink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_metadata\\:\\:windowssharelink\\(\\) has parameter \\$name with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$default of method Doku_Renderer_metadata\\:\\:_getLinkTitle\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_metadata\\:\\:\\$headers type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_metadata\\:\\:\\$meta type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_metadata\\:\\:\\$persistent type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/metadata.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'scheme\' on array\\{scheme\\?\\: string, host\\?\\: string, port\\?\\: int\\<0, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Loose comparison using \\!\\= between dokuwiki\\\\Extension\\\\SyntaxPlugin and null will always evaluate to true\\.$#',
	'identifier' => 'notEqual.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:acronym\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:apostrophe\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:camelcaselink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:cdata\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:code\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:deleted_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:deleted_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:document_end\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:document_start\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:doublequoteclosing\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:doublequoteopening\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:emaillink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:emaillink\\(\\) has parameter \\$name with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:emphasis_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:emphasis_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:entity\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:externallink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:externallink\\(\\) has parameter \\$title with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:externalmedia\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:externalmedialink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:file\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:filelink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:filelink\\(\\) has parameter \\$title with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:footnote_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:footnote_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:header\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:hr\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:internallink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:internallink\\(\\) has parameter \\$title with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:internalmedia\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:internalmedialink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:interwikilink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:interwikilink\\(\\) has parameter \\$title with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:linebreak\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:listcontent_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:listcontent_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:listitem_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:listitem_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:listo_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:listo_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:listo_open_start\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:listu_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:listu_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:locallink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:monospace_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:monospace_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:multiplyentity\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:nest\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:nest\\(\\) has parameter \\$instructions with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:nest_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:nocache\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:notoc\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:p_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:p_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:plugin\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:preformatted\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:quote_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:quote_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:reset\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:rss\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:rss\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:section_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:section_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:singlequoteclosing\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:singlequoteopening\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:smiley\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:strong_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:strong_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:subscript_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:subscript_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:superscript_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:superscript_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:table_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:table_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tablecell_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tablecell_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tableheader_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tableheader_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tablerow_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tablerow_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tabletbody_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tabletbody_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tabletfoot_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tabletfoot_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tablethead_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:tablethead_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:toc_additem\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:underline_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:underline_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:unformatted\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:windowssharelink\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer\\:\\:windowssharelink\\(\\) has parameter \\$title with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function call_user_func_array expects callable\\(\\)\\: mixed, array\\{\\$this\\(Doku_Renderer\\), mixed\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function strtr expects string, array\\<string\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$data of method dokuwiki\\\\Extension\\\\SyntaxPlugin\\:\\:render\\(\\) expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer\\:\\:\\$acronyms type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer\\:\\:\\$entities type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer\\:\\:\\$headers \\(array\\) does not accept array\\|bool\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer\\:\\:\\$headers type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer\\:\\:\\$info type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer\\:\\:\\$interwiki type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer\\:\\:\\$smileys type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/renderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \' title\\="\' and non\\-empty\\-array\\<string\\>\\|non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with non\\-falsy\\-string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_null\\(\\) with array will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_null\\(\\) with string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get_author\\(\\) on SimplePie\\\\Item\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get_description\\(\\) on SimplePie\\\\Item\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get_local_date\\(\\) on SimplePie\\\\Item\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get_permalink\\(\\) on SimplePie\\\\Item\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method get_title\\(\\) on SimplePie\\\\Item\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:_audio\\(\\) has parameter \\$atts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:_formatLink\\(\\) has parameter \\$link with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:_getLinkTitle\\(\\) has parameter \\$title with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:_getMediaLinkConf\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:_highlight\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:_highlight\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:_imageTitle\\(\\) has parameter \\$img with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:_video\\(\\) has parameter \\$atts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:_xmlEntities\\(\\) has parameter \\$string with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:acronym\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:apostrophe\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:cdata\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:code\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:code\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:deleted_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:deleted_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:document_end\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:document_start\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:doublequoteclosing\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:doublequoteopening\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:emaillink\\(\\) has parameter \\$name with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:emphasis_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:emphasis_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:entity\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:externallink\\(\\) has parameter \\$name with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:file\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:file\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:finishSectionEdit\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:finishSectionEdit\\(\\) has parameter \\$hid with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:footnote_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:footnote_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:hr\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:interwikilink\\(\\) has parameter \\$name with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:linebreak\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:listcontent_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:listcontent_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:listitem_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:listitem_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:listo_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:listo_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:listo_open_start\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:listu_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:listu_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:monospace_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:monospace_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:multiplyentity\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:p_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:p_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:preformatted\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:quote_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:quote_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:rss\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:rss\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:section_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:section_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:singlequoteclosing\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:singlequoteopening\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:smiley\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:startSectionEdit\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:strong_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:strong_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:subscript_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:subscript_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:superscript_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:superscript_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:table_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:table_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tablecell_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tablecell_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tableheader_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tableheader_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tablerow_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tablerow_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tabletbody_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tabletbody_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tabletfoot_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tabletfoot_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tablethead_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:tablethead_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:toc_additem\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:underline_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:underline_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:unformatted\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtml\\:\\:windowssharelink\\(\\) has parameter \\$name with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var has invalid value \\(\\$fnid int takes track of seen footnotes, assures they are unique even across multiple docs FS\\#2841\\)\\: Unexpected token "\\$fnid", expected type at offset 9 on line 1$#',
	'identifier' => 'phpDoc.parseError',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$date_at of method dokuwiki\\\\ChangeLog\\\\ChangeLog\\:\\:getLastRevisionAt\\(\\) expects float\\|int, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$size of function filesize_h expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, array\\<string\\>\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function html_entity_decode expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function rawurlencode expects string, int\\<min, \\-1\\>\\|int\\<1, max\\>\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strip_tags expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$title of method Doku_Renderer_xhtml\\:\\:_getLinkTitle\\(\\) expects array\\|string, array\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$title of method Doku_Renderer_xhtml\\:\\:_getLinkTitle\\(\\) expects array\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$url of method Doku_Renderer_xhtml\\:\\:externallink\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$title of method Doku_Renderer_xhtml\\:\\:_getMediaLinkConf\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$width of function html_flashobject expects int, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$width of method Doku_Renderer_xhtml\\:\\:_video\\(\\) expects int, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$align of method Doku_Renderer_xhtml\\:\\:_getMediaLinkConf\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$height of function html_flashobject expects int, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$height of method Doku_Renderer_xhtml\\:\\:_video\\(\\) expects int, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$width of method Doku_Renderer_xhtml\\:\\:_getMediaLinkConf\\(\\) expects int, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$height of method Doku_Renderer_xhtml\\:\\:_getMediaLinkConf\\(\\) expects int, int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#6 \\$cache of method Doku_Renderer_xhtml\\:\\:_getMediaLinkConf\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer\\:\\:\\$doc \\(string\\) does not accept string\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtml\\:\\:\\$_counter type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtml\\:\\:\\$footnotes type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtml\\:\\:\\$node type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtml\\:\\:\\$schemes type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtml\\:\\:\\$sectionedits type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtml\\:\\:\\$toc type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtml.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtmlsummary\\:\\:document_end\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtmlsummary\\:\\:document_start\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtmlsummary\\:\\:p_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtmlsummary\\:\\:p_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtmlsummary\\:\\:section_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Method Doku_Renderer_xhtmlsummary\\:\\:section_open\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtmlsummary\\:\\:\\$sum_capture has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtmlsummary\\:\\:\\$sum_inSection has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtmlsummary\\:\\:\\$sum_pageTitle has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtmlsummary\\:\\:\\$sum_paragraphs has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_xhtmlsummary\\:\\:\\$sum_summary has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parser/xhtmlsummary.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method object\\:\\:nocache\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_a\\(\\) with Doku_Renderer and \'Doku_Renderer\' will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_numeric\\(\\) with int will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'current\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'html\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'id\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'persistent\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_cached_instructions\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_get_first_heading\\(\\) should return string\\|null but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_get_instructions\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_get_renderer\\(\\) should return Doku_Renderer\\|null but returns object\\.$#',
	'identifier' => 'return.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_locale_xhtml\\(\\) should return string\\|null but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_read_metadata\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_read_metadata\\(\\) should return array but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_render\\(\\) has parameter \\$info with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_render\\(\\) has parameter \\$instructions with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_render_metadata\\(\\) has parameter \\$orig with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_render_metadata\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_render_metadata\\(\\) should return array\\|null but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_save_metadata\\(\\) has parameter \\$meta with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_set_metadata\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_xhtml_cached_geshi\\(\\) has parameter \\$options with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function p_xhtml_cached_geshi\\(\\) should return string but returns bool\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Left side of && is always true\\.$#',
	'identifier' => 'booleanAnd.leftAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function call_user_func_array expects callable\\(\\)\\: mixed, array\\{Doku_Renderer, mixed\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function call_user_func_array expects callable\\(\\)\\: mixed, array\\{Doku_Renderer_metadata, mixed\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of function unserialize expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of method dokuwiki\\\\Cache\\\\Cache\\:\\:storeCache\\(\\) expects string, int\\<1, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of method dokuwiki\\\\Cache\\\\Cache\\:\\:storeCache\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$doc of method dokuwiki\\\\Parsing\\\\Parser\\:\\:parse\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of function localeFN expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$source of class GeSHi constructor expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$meta of function p_save_metadata expects array, array\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_metadata\\:\\:\\$meta \\(array\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Property Doku_Renderer_metadata\\:\\:\\$persistent \\(array\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../inc/parserutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to an undefined method dokuwiki\\\\Extension\\\\PluginInterface\\:\\:isAccessibleByCurrentUser\\(\\)\\.$#',
	'identifier' => 'method.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pluginutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function plugin_getRequestAdminPlugin\\(\\) has invalid return type Doku_Plugin_Admin\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pluginutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function plugin_getcascade\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pluginutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function plugin_list\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pluginutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function plugin_load\\(\\) has parameter \\$disabled with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pluginutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function plugin_load\\(\\) has parameter \\$name with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pluginutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function plugin_load\\(\\) has parameter \\$new with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pluginutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function plugin_load\\(\\) has parameter \\$type with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pluginutils.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var has invalid value \\(\\$admin_plugin AdminPlugin\\)\\: Unexpected token "\\$admin_plugin", expected type at offset 9 on line 1$#',
	'identifier' => 'phpDoc.parseError',
	'count' => 1,
	'path' => __DIR__ . '/../inc/pluginutils.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var has invalid value \\(\\$plugin_controller PluginController\\)\\: Unexpected token "\\$plugin_controller", expected type at offset 9 on line 1$#',
	'identifier' => 'phpDoc.parseError',
	'count' => 6,
	'path' => __DIR__ . '/../inc/pluginutils.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_allpages\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_allpages\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_index\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_index\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_list\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_list\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_media\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_media\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_mediafiles\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_mediafiles\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_namespaces\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_namespaces\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_pagename\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_pagename\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_qsearch\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_qsearch\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_universal\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function search_universal\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function sort_search_fulltext\\(\\) has parameter \\$a with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Function sort_search_fulltext\\(\\) has parameter \\$b with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function call_user_func_array expects callable\\(\\)\\: mixed, callback given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function md5 expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\$func of function search\\(\\) has invalid type callback\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/search.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$server on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 3,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\<a href\\="\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\<bdi\\>\\<a href\\="\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'\\>\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method bool\\(\\) on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method extract\\(\\) on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to method str\\(\\) on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 7,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'description\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'do\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'internal\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'items\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tableofcontents\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'toc\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\TagOpenElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method id\\(\\) on array\\|dokuwiki\\\\Form\\\\InputElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method useInput\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method val\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_REL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _tpl_img_action\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _tpl_metaheaders_action\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function _tpl_metaheaders_action\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_actiondropdown\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_favicon\\(\\) has parameter \\$types with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_flush\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_getMediaFile\\(\\) has parameter \\$imginfo with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_getMediaFile\\(\\) should return string but returns false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_get_action\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_get_action\\(\\) should return array\\|bool\\|string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_get_img_meta\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_img\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_img\\(\\) should return bool but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_img_close\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_img_getTag\\(\\) has parameter \\$tags with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_img_meta\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_includeFile\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_loadConfig\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_locale_xhtml\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_media\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_mediaContent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_mediaFileDetails\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_mediaFileList\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_mediaTree\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_subscribe\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_toolsevent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Function tpl_toolsevent\\(\\) has parameter \\$items with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$INPUT contains unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 7,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$params has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dt of function dformat expects int\\|null, true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$format of function sprintf expects string, string\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strrpos expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$toc of function html_TOC expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\(mixed\\) of echo cannot be converted to string\\.$#',
	'identifier' => 'echo.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$ns of function media_tab_edit expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$ns of function media_tab_history expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$ns of function media_tab_view expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$rev of function mediaFN expects int\\|string, true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$length of function substr expects int\\|null, int\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$rev of function media_tab_view expects int\\|string, bool given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter &\\$imginfo by\\-ref type of function tpl_getMediaFile\\(\\) expects array\\|null, array\\<int\\|string, int\\|string\\>\\|false given\\.$#',
	'identifier' => 'parameterByRef.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$fields$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$accesskey in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$accesskey might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$id in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$id might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$method in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$method might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$nofollow in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$nofollow might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$params in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$params might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$plugin in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 2,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$replacement in PHPDoc tag @var does not exist\\.$#',
	'identifier' => 'varTag.variableNotFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$replacement might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../inc/template.php',
];
$ignoreErrors[] = [
	'message' => '#^Access to property \\$server on an unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/toolbar.php',
];
$ignoreErrors[] = [
	'message' => '#^Function toolbar_JSdefines\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/toolbar.php',
];
$ignoreErrors[] = [
	'message' => '#^Function toolbar_signature\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/toolbar.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$INPUT contains unknown class Input\\.$#',
	'identifier' => 'class.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../inc/toolbar.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../inc/toolbar.php',
];
$ignoreErrors[] = [
	'message' => '#^Function unicode_to_utf8\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function unicode_to_utf8\\(\\) has parameter \\$arr with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function unicode_to_utf8\\(\\) has parameter \\$strict with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf16be_to_utf8\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf16be_to_utf8\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_bad_replace\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_bad_replace\\(\\) has parameter \\$replace with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_bad_replace\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_basename\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_basename\\(\\) has parameter \\$path with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_basename\\(\\) has parameter \\$suffix with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_check\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_check\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_correctIdx\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_correctIdx\\(\\) has parameter \\$i with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_correctIdx\\(\\) has parameter \\$next with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_correctIdx\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_deaccent\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_deaccent\\(\\) has parameter \\$case with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_deaccent\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_isASCII\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_isASCII\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_ltrim\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_ltrim\\(\\) has parameter \\$charlist with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_ltrim\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_romanize\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_romanize\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_rtrim\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_rtrim\\(\\) has parameter \\$charlist with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_rtrim\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strip\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strip\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_stripspecials\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_stripspecials\\(\\) has parameter \\$additional with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_stripspecials\\(\\) has parameter \\$repl with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_stripspecials\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strlen\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strlen\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strpos\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strpos\\(\\) has parameter \\$haystack with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strpos\\(\\) has parameter \\$needle with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strpos\\(\\) has parameter \\$offset with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strtolower\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strtolower\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strtoupper\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_strtoupper\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_substr\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_substr\\(\\) has parameter \\$length with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_substr\\(\\) has parameter \\$offset with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_substr\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_substr_replace\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_substr_replace\\(\\) has parameter \\$length with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_substr_replace\\(\\) has parameter \\$replacement with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_substr_replace\\(\\) has parameter \\$start with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_substr_replace\\(\\) has parameter \\$string with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_to_unicode\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_to_unicode\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_to_unicode\\(\\) has parameter \\$strict with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_to_utf16be\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_to_utf16be\\(\\) has parameter \\$bom with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_to_utf16be\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_tohtml\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_tohtml\\(\\) has parameter \\$all with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_tohtml\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_trim\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_trim\\(\\) has parameter \\$charlist with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_trim\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_ucfirst\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_ucfirst\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_ucwords\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_ucwords\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_unhtml\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_unhtml\\(\\) has parameter \\$enties with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Function utf8_unhtml\\(\\) has parameter \\$str with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../inc/utf8.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \\(array\\<string\\>\\|string\\) results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../index.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_split expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../index.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../index.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../index.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to string\\.$#',
	'identifier' => 'cast.string',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Function check_data\\(\\) has parameter \\$d with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Function langsel\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Function print_errors\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Function print_form\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Function print_form\\(\\) has parameter \\$d with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Function print_retry\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Function store_data\\(\\) has parameter \\$d with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Left side of && is always true\\.$#',
	'identifier' => 'booleanAnd.leftAlwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, Closure\\(string\\)\\: string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$d of function check_data expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$d of function print_form expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$d of function store_data expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_contains expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strstr expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$search of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strtolower expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$lang might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 7,
	'path' => __DIR__ . '/../install.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \' END \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'/\\* START \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between mixed and \' \\{\' results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'encapsulate\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'encapsulationPrefix\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'files\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'mediatype\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant TMP_DIR not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_applystyle\\(\\) has parameter \\$replacements with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_comment_cb\\(\\) has parameter \\$matches with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_datauri\\(\\) has parameter \\$match with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_defaultstyles\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_filetypes\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_filewrapper\\(\\) has parameter \\$files with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_filewrapper\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_interwiki\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_onelinecomment_cb\\(\\) has parameter \\$matches with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_out\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Function css_pluginstyles\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DokuCssFile\\:\\:__construct\\(\\) has parameter \\$file with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DokuCssFile\\:\\:load\\(\\) should return string but returns bool\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DokuCssFile\\:\\:load\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Method DokuCssFile\\:\\:replacements\\(\\) has parameter \\$match with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset float\\<0\\.0, max\\>\\|int\\<0, max\\> might not exist on non\\-empty\\-list\\<string\\>\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_keys expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(non\\-empty\\-string\\|false\\)\\: mixed\\)\\|null, Closure\\(string\\)\\: string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function css_loadfile expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$path of function fullpath expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$search of function str_replace expects array\\<string\\>\\|string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function base64_encode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of function stripsourcemaps expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$content of function http_cached_finish expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$location of function css_loadfile expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$offset of function stripos expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$offset of function strpos expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, int\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 11,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace_callback expects array\\<float\\|int\\|string\\>\\|string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace_callback expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type float\\|int\\<0, max\\>\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Property DokuCssFile\\:\\:\\$filepath has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Property DokuCssFile\\:\\:\\$location has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Property DokuCssFile\\:\\:\\$relative_path has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/css.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'cache\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'csp\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'download\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'file\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'ispublic\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'mime\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'orig\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'status\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'statusmessage\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$code of function http_status expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function media_crop_image expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function media_resize_image expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function sendFile expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$url of function send_redirect expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\(mixed\\) of echo cannot be converted to string\\.$#',
	'identifier' => 'echo.nonString',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$mime of function sendFile expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$text of function http_status expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$dl of function sendFile expects bool, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$cache of function sendFile expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$public of function sendFile expects bool, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#6 \\$orig of function sendFile expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#7 \\$csp of function sendFile expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$INPUT might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 5,
	'path' => __DIR__ . '/../lib/exe/fetch.php',
];
$ignoreErrors[] = [
	'message' => '#^Function jquery_out\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/jquery.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function unset\\(\\) contains undefined variable \\$lang\\.$#',
	'identifier' => 'unset.variable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_REL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Function js_load\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Function js_out\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Function js_pluginscripts\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Function js_pluginstrings\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Function js_runonstart\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Function js_templatestrings\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of function js_load expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$filename of function file_exists expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_ends_with expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_starts_with expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of function stripsourcemaps expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\.\\.\\.\\$arrays of function array_merge expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Undefined variable\\: \\$lang$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$lang in isset\\(\\) is never defined\\.$#',
	'identifier' => 'isset.variable',
	'count' => 3,
	'path' => __DIR__ . '/../lib/exe/js.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/mediamanager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'error\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/mediamanager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tmp_name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/mediamanager.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/mediamanager.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ns of function media_upload expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/exe/mediamanager.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function php_to_byte expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/mediamanager.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$REV might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/mediamanager.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../lib/exe/openapi.php',
];
$ignoreErrors[] = [
	'message' => '#^Constant DOKU_URL not found\\.$#',
	'identifier' => 'constant.notFound',
	'count' => 6,
	'path' => __DIR__ . '/../lib/exe/opensearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/../lib/exe/opensearch.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/../lib/images/fileicons/index.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/images/fileicons/svg/index.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/../lib/images/smileys/index.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method handle\\(\\) on dokuwiki\\\\Extension\\\\PluginInterface\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method isAccessibleByCurrentUser\\(\\) on dokuwiki\\\\Extension\\\\PluginInterface\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method makeTree\\(\\) on dokuwiki\\\\Extension\\\\PluginInterface\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method printInfo\\(\\) on dokuwiki\\\\Extension\\\\PluginInterface\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/action.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var has invalid value \\(\\$acl admin_plugin_acl\\)\\: Unexpected token "\\$acl", expected type at offset 9 on line 1$#',
	'identifier' => 'phpDoc.parseError',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$func of function html_buildlist expects callable\\(\\)\\: mixed, array\\{dokuwiki\\\\Extension\\\\PluginInterface\\|null, \'makeTreeItem\'\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$lifunc of function html_buildlist expects \\(callable\\(\\)\\: mixed\\)\\|null, array\\{dokuwiki\\\\Extension\\\\PluginInterface\\|null, \'makeListItem\'\\} given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 1 on non\\-empty\\-list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:addOrUpdateACL\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:addOrUpdateACL\\(\\) has parameter \\$acl_level with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:addOrUpdateACL\\(\\) has parameter \\$acl_scope with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:addOrUpdateACL\\(\\) has parameter \\$acl_user with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:deleteACL\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:deleteACL\\(\\) has parameter \\$acl_scope with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:deleteACL\\(\\) has parameter \\$acl_user with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:getExactPermisson\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:getLinkOptions\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:getLinkOptions\\(\\) has parameter \\$addopts with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:handle\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:html\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:initAclConfig\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:makeCheckboxes\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:makeCheckboxes\\(\\) has parameter \\$ispage with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:makeCheckboxes\\(\\) has parameter \\$name with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:makeCheckboxes\\(\\) has parameter \\$setperm with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:makeExplorer\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:makeListItem\\(\\) has parameter \\$item with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:makeSelect\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:makeTree\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:makeTreeItem\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:makeTreeItem\\(\\) has parameter \\$item with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:printAclEditor\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:printAclEditor\\(\\) has parameter \\$current with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:printAclTable\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:printDetail\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:printExplanation\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:printExplanation\\(\\) has parameter \\$current with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:printInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:treeSort\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:treeSort\\(\\) has parameter \\$a with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_acl\\:\\:treeSort\\(\\) has parameter \\$b with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$func of function search expects callback, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_acl\\:\\:\\$acl has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_acl\\:\\:\\$current_item has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_acl\\:\\:\\$ns has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_acl\\:\\:\\$specials has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_acl\\:\\:\\$usersgroups has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_acl\\:\\:\\$who has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between array\\{\\} and array\\{\\} will always evaluate to true\\.$#',
	'identifier' => 'identical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method remote_plugin_acl\\:\\:listAcls\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/acl/remote.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_a\\(\\) with auth_plugin_authad and \'auth_plugin_authad\' will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/authad/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'user\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/authad/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_authad\\:\\:handleAuthLoginCheck\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_authad\\:\\:handleAuthLoginCheck\\(\\) has parameter \\$param with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_authad\\:\\:handleFormLoginOutput\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_authad\\:\\:handleFormLoginOutput\\(\\) has parameter \\$param with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_authad\\:\\:register\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method auth_plugin_authad\\:\\:cleanUser\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\-" between mixed and int\\<1, max\\> results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_int\\(\\) with \\*NEVER\\* will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with string will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method authenticate\\(\\) on adLDAP\\|true\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method user\\(\\) on adLDAP\\|true\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 8,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^If condition is always true\\.$#',
	'identifier' => 'if.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:constructPattern\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:constructPattern\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:constructSearchString\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:fillGroupUserArray\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:filter\\(\\) has parameter \\$info with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:filterToString\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:getConfiguredDomains\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:getUserCount\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:getUserData\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:loadServerConfig\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:modifyUser\\(\\) has parameter \\$changes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:modifyUser\\(\\) should return bool but returns bool\\|int\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:retrieveUsers\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authad\\:\\:retrieveUsers\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$adldap of class adLDAPUtils constructor expects adLDAP, adLDAP\\|bool given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$from_encoding of function iconv expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$group of method auth_plugin_authad\\:\\:cleanGroup\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function ltrim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authad\\:\\:\\$adldap type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authad\\:\\:\\$grpsusers has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authad\\:\\:\\$opts type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authad\\:\\:\\$pattern type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authad\\:\\:\\$users type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between false and false will always evaluate to true\\.$#',
	'identifier' => 'identical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authad/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Setting LDAP Deref…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Setting LDAP…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_int\\(\\) with \\*NEVER\\* will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with string will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'cn\' on array\\|int\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'count\' on array\\<int\\|string, array\\|int\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'dn\' on array\\|int\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on array\\|int\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:constructPattern\\(\\) has parameter \\$filter with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:fetchUserData\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:fetchUserData\\(\\) should return array but returns false\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:filter\\(\\) has parameter \\$info with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:filterEscape\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:getUserData\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:ldapSearch\\(\\) has parameter \\$attributes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:ldapSearch\\(\\) should return resource but returns array\\|LDAP\\\\Result\\|false\\.$#',
	'identifier' => 'return.type',
	'count' => 3,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:makeFilter\\(\\) has parameter \\$placeholders with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:modifyUser\\(\\) has parameter \\$changes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:openLDAP\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:retrieveUsers\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authldap\\:\\:retrieveUsers\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always false\\.$#',
	'identifier' => 'booleanNot.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$filter of method auth_plugin_authldap\\:\\:makeFilter\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function strpos expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ldap of function ldap_list expects array\\|LDAP\\\\Connection, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ldap of function ldap_read expects array\\|LDAP\\\\Connection, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$ldap of function ldap_search expects array\\|LDAP\\\\Connection, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$pattern of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$result of function ldap_free_result expects LDAP\\\\Result, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function conf_decodeString expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, array\\|int\\<min, 0\\>\\|int\\<2, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$array of function implode expects array, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$base of function ldap_search expects array\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$dn of function ldap_bind expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 4,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$pass of method auth_plugin_authldap\\:\\:checkPass\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$port of function ldap_connect expects int, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$result of function ldap_get_entries expects LDAP\\\\Result, array\\|LDAP\\\\Result\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$result of function ldap_get_entries expects LDAP\\\\Result, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\.\\.\\.\\$arrays of function array_merge expects array, array\\|int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$line of function msg expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$value of function ldap_set_option expects array\\|bool\\|int\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$scope of method auth_plugin_authldap\\:\\:ldapSearch\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$attributes of method auth_plugin_authldap\\:\\:ldapSearch\\(\\) expects array\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 4,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authldap\\:\\:\\$bound has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authldap\\:\\:\\$con has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authldap\\:\\:\\$pattern has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authldap\\:\\:\\$users has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between resource and false will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authldap/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_int\\(\\) with \\*NEVER\\* will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_null\\(\\) with array will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with string will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'clear\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'grps\' on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'grps\' on array\\|true\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on array\\|bool\\|int\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset mixed on array\\|bool\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:clearGroupCache\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:createUser\\(\\) has parameter \\$grps with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:debugMsg\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:debugSQL\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:deleteUsers\\(\\) has parameter \\$users with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:getUserCount\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:getUserData\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:joinGroup\\(\\) has parameter \\$groupdata with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:joinGroup\\(\\) has parameter \\$userdata with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:leaveGroup\\(\\) has parameter \\$groupdata with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:leaveGroup\\(\\) has parameter \\$userdata with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:modifyUser\\(\\) has parameter \\$changes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:query\\(\\) has parameter \\$arguments with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:query\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:retrieveGroups\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:retrieveUsers\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:retrieveUsers\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:selectGroups\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:selectUser\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:selectUserGroups\\(\\) has parameter \\$userdata with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authpdo\\:\\:selectUserGroups\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'line\' might not exist on array\\{function\\: string, line\\?\\: int, file\\?\\: string, class\\?\\: class\\-string, type\\?\\: \'\\-\\>\'\\|\'\\:\\:\', args\\?\\: list\\<mixed\\>, object\\?\\: object\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_keys expects array, array\\|bool given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_shift expects array, array\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$dsn of class PDO constructor expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$object_or_class of function is_a expects object, Exception\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$sql of method auth_plugin_authpdo\\:\\:query\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 14,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function conf_decodeString expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of method PDO\\:\\:quote\\(\\) expects string, bool given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of method PDO\\:\\:quote\\(\\) expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$userdata of method auth_plugin_authpdo\\:\\:selectUserGroups\\(\\) expects array, array\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, array\\|int\\<min, \\-1\\>\\|int\\<1, max\\>\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, array\\|int\\|true given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$username of class PDO constructor expects string\\|null, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$line of function msg expects string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authpdo\\:\\:\\$groupcache type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between false and false will always evaluate to true\\.$#',
	'identifier' => 'identical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/authpdo/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_int\\(\\) with \\*NEVER\\* will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with string will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:constructPattern\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:constructPattern\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:createUser\\(\\) has parameter \\$grps with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:createUserLine\\(\\) has parameter \\$grps with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:deleteUsers\\(\\) has parameter \\$users with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:filter\\(\\) has parameter \\$info with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:getUserCount\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:getUserData\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:loadUserData\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:modifyUser\\(\\) has parameter \\$changes with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:readUserFile\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:retrieveGroups\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:retrieveUsers\\(\\) has parameter \\$filter with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Method auth_plugin_authplain\\:\\:retrieveUsers\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_pad expects array, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$clear of function auth_cryptPassword expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function preg_quote expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$user of method auth_plugin_authplain\\:\\:createUserLine\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, array\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Possibly invalid array key type mixed\\.$#',
	'identifier' => 'offsetAccess.invalidOffset',
	'count' => 3,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authplain\\:\\:\\$pattern type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Property auth_plugin_authplain\\:\\:\\$users type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Result of && is always false\\.$#',
	'identifier' => 'booleanAnd.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/authplain/auth.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'allowdebug\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/config/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Function settingNaturalComparison not found\\.$#',
	'identifier' => 'function.notFound',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Inner named functions are not supported by PHPStan\\. Consider refactoring to an anonymous function, class method, or a top\\-level\\-defined function\\. See issue \\#165 \\(https\\://github\\.com/phpstan/phpstan/issues/165\\) for more details\\.$#',
	'identifier' => 'function.inner',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_config\\:\\:addLang\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_config\\:\\:getTOC\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_config\\:\\:handle\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_config\\:\\:html\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_config\\:\\:printH1\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_config\\:\\:setupLocale\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\ConfigParser\\:\\:parse\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/ConfigParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function strtr expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/ConfigParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/ConfigParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between string and null will always evaluate to false\\.$#',
	'identifier' => 'identical.alwaysFalse',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/ConfigParser.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_string\\(\\) with string will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Left side of && is always true\\.$#',
	'identifier' => 'booleanAnd.leftAlwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:getLangs\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:initSettings\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:instantiateClass\\(\\) should return dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\Setting but returns object\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:save\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:touch\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:updateSettings\\(\\) has parameter \\$input with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:\\$default type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:\\$local type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:\\$metadata type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:\\$protected type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Configuration\\:\\:\\$settings \\(array\\<dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\Setting\\>\\) does not accept array\\<object\\>\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Configuration.php',
];
$ignoreErrors[] = [
	'message' => '#^Empty array passed to foreach\\.$#',
	'identifier' => 'foreach.emptyArray',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Loader\\:\\:loadConfigs\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Loader\\:\\:loadDefaults\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Loader\\:\\:loadExtensionConf\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Loader\\:\\:loadExtensionLang\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Loader\\:\\:loadExtensionMeta\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Loader\\:\\:loadLangs\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Loader\\:\\:loadLocal\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Loader\\:\\:loadMeta\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Loader\\:\\:loadProtected\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Loader\\:\\:\\$plugins \\(array\\<string\\>\\) does not accept mixed\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Strict comparison using \\=\\=\\= between array\\{\\} and array\\{\\} will always evaluate to true\\.$#',
	'identifier' => 'identical.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Unreachable statement \\- code above always terminates\\.$#',
	'identifier' => 'deadCode.unreachable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Loader.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\Setting\\:\\:__construct\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\Setting\\:\\:initialize\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function array_map expects \\(callable\\(mixed\\)\\: mixed\\)\\|null, Closure\\(string\\)\\: string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\Setting\\:\\:escape\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$text of function formText expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\Setting\\:\\:\\$caution has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\Setting\\:\\:\\$error has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\Setting\\:\\:\\$input has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\Setting\\:\\:\\$pattern has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\Setting\\:\\:\\$validCautions type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/Setting.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_null\\(\\) with string will always evaluate to false\\.$#',
	'identifier' => 'function.impossibleType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingArray.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingArray\\:\\:fromArray\\(\\) has parameter \\$array with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingArray.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingArray\\:\\:fromString\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingArray.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingArray\\:\\:fromArray\\(\\) expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingArray.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Cannot create Auth…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingAuthtype.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'Cannot load Auth…\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingAuthtype.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingAuthtype\\:\\:initialize\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingAuthtype.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var has invalid value \\(\\$plugin_controller \\\\dokuwiki\\\\Extension\\\\PluginController\\)\\: Unexpected token "\\$plugin_controller", expected type at offset 9 on line 1$#',
	'identifier' => 'phpDoc.parseError',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingAuthtype.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingCompression\\:\\:initialize\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingCompression.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingCompression\\:\\:\\$choices has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingCompression.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingDirchoice\\:\\:initialize\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingDirchoice.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$filename of function is_dir expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingDirchoice.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingDirchoice\\:\\:\\$dir has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingDirchoice.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$email of static method dokuwiki\\\\MailUtils\\:\\:isValid\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function explode expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function str_replace expects array\\<string\\>\\|string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingEmail\\:\\:\\$multiple has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingEmail\\:\\:\\$placeholders has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingEmail.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingImConvert.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingLicense\\:\\:initialize\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingLicense.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingLicense\\:\\:\\$choices has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingLicense.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingMulticheckbox\\:\\:array2str\\(\\) has parameter \\$input with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingMulticheckbox.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingMulticheckbox\\:\\:str2array\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingMulticheckbox.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$input of method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingMulticheckbox\\:\\:array2str\\(\\) expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingMulticheckbox.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingMulticheckbox\\:\\:str2array\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingMulticheckbox.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingMulticheckbox\\:\\:\\$choices has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingMulticheckbox.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingMulticheckbox\\:\\:\\$combine has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingMulticheckbox.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingMulticheckbox\\:\\:\\$other has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingMulticheckbox.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingMultichoice\\:\\:\\$choices has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingMultichoice.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingMultichoice\\:\\:\\$lang has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingMultichoice.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingNoClass\\:\\:\\$errorMessage has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingNoClass.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingNoDefault\\:\\:\\$errorMessage has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingNoDefault.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingNoKnownClass\\:\\:\\$errorMessage has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingNoKnownClass.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'return \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingNumeric.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between non\\-falsy\\-string and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingNumeric.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingNumeric\\:\\:\\$max has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingNumeric.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingNumeric\\:\\:\\$min has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingNumeric.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingNumeric\\:\\:\\$pattern has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingNumeric.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingNumericopt\\:\\:\\$pattern has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingNumericopt.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$str of function conf_encodeString expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingPassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingPassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingPassword\\:\\:\\$code has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingPassword.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingRegex\\:\\:\\$delimiter has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingRegex.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingRegex\\:\\:\\$pregflags has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingRegex.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingRenderer\\:\\:initialize\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingRenderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingRenderer\\:\\:\\$format has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingRenderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingRenderer\\:\\:\\$prompts has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingRenderer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$path of function init_path expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingSavedir.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingSepchar\\:\\:__construct\\(\\) has parameter \\$param with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingSepchar.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function htmlspecialchars expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingString.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\config\\\\core\\\\Setting\\\\SettingUndefined\\:\\:\\$errorMessage has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Setting/SettingUndefined.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \' \\* Run for user\\: \' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Writer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Writer\\:\\:opcacheUpdate\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Writer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Writer\\:\\:save\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Writer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\config\\\\core\\\\Writer\\:\\:touch\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Writer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$callback of function set_error_handler expects \\(callable\\(int, string, string, int\\)\\: bool\\)\\|null, Closure\\(mixed, mixed\\)\\: void given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/config/core/Writer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getLang\\(\\) on dokuwiki\\\\Extension\\\\PluginInterface\\|null\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Exception.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Exception\\:\\:__construct\\(\\) has parameter \\$context with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Exception.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot cast mixed to float\\.$#',
	'identifier' => 'cast.double',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:createFromRemoteData\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:disable\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:enable\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getAuthor\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getBugtrackerURL\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getCompatibleVersions\\(\\) should return array\\<array\\<string\\>\\> but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getComponentTypes\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getComponentTypes\\(\\) should return array but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getConflictList\\(\\) should return array\\<string\\> but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getDependencyList\\(\\) should return array\\<string\\> but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getDescription\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getDisplayName\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getDonationURL\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getDownloadURL\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getInstallDir\\(\\) should return string but returns bool\\|string\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getLastUpdate\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getMaximumPHPVersion\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getMinimumPHPVersion\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getScreenshotURL\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getSecurityIssue\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getSecurityWarning\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getSimilarList\\(\\) should return array\\<string\\> but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getSourcerepoURL\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getTags\\(\\) should return array\\<string\\> but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getThumbnailURL\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getURL\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:getUpdateMessage\\(\\) should return string but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:idToTypeBase\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:initFromDirectory\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:initFromDirectory\\(\\) has parameter \\$base with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:initFromDirectory\\(\\) has parameter \\$dir with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:initFromDirectory\\(\\) has parameter \\$type with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:initFromId\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:initFromId\\(\\) has parameter \\$id with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:initFromRemoteData\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:initFromRemoteData\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:installOrUpdate\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:loadRemoteInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:readLocalInfo\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:setBase\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:uninstall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$code of function token_get_all expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:\\$currentDir \\(string\\) does not accept bool\\|string\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:\\$localInfo type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:\\$remoteInfo type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Extension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Gui\\:\\:getLang\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Gui.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Gui\\:\\:getLang\\(\\) has parameter \\$msg with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Gui.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Gui\\:\\:tabURL\\(\\) has parameter \\$params with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Gui.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Gui\\:\\:\\$helper has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Gui.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Gui\\:\\:\\$tabs has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Gui.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\GuiAdmin\\:\\:render\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/GuiAdmin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\GuiAdmin\\:\\:tabNavigation\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/GuiAdmin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'host\' on array\\{scheme\\?\\: string, host\\?\\: string, port\\?\\: int\\<0, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/GuiExtension.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'path\' on array\\{scheme\\?\\: string, host\\?\\: string, port\\?\\: int\\<0, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/GuiExtension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\GuiExtension\\:\\:linkExtensions\\(\\) has parameter \\$extensions with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/GuiExtension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\GuiExtension\\:\\:prepareLinkAttributes\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/GuiExtension.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\GuiExtension\\:\\:render\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/GuiExtension.php',
];
$ignoreErrors[] = [
	'message' => '#^Negated boolean expression is always true\\.$#',
	'identifier' => 'booleanNot.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/GuiExtension.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'error\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tmp_name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset 0 on list\\<string\\>\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getFilename\\(\\) on mixed\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method getPath\\(\\) on mixed\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:cleanUp\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:dircopy\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:disable\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:enable\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:ensurePermissions\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:ensurePhpCompatibility\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:extractArchive\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:extractArchive\\(\\) has parameter \\$archive with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:extractArchive\\(\\) has parameter \\$target with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:fileToBase\\(\\) should return string but returns string\\|null\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:findExtensions\\(\\) has parameter \\$base with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:getProcessed\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:installExtension\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:installFromArchive\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:installFromId\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:installFromUpload\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:installFromUrl\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:purgeCache\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:removeDeletedFiles\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:uninstall\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:fileToBase\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$from of function move_uploaded_file expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_starts_with expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$src of method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:dircopy\\(\\) expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$base of method dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:installFromUrl\\(\\) expects null, string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$mtime of function touch expects int\\|null, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Installer\\:\\:\\$processed has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Installer.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Local.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'host\' on array\\{scheme\\?\\: string, host\\?\\: string, port\\?\\: int\\<0, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Manager.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'scheme\' on array\\{scheme\\?\\: string, host\\?\\: string, port\\?\\: int\\<0, 65535\\>, user\\?\\: string, pass\\?\\: string, path\\?\\: string, query\\?\\: string, fragment\\?\\: string\\}\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Manager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Manager\\:\\:readFile\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Manager.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Manager\\:\\:storeUpdate\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Manager.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$string of function sexplode expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Manager.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Manager\\:\\:\\$data type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Manager.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset 0 on \'E\'\\|\'I\'\\|\'S\'\\|\'W\' on left side of \\?\\? always exists and is not nullable\\.$#',
	'identifier' => 'nullCoalesce.offset',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Notice.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$path of function basename expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Notice.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Notice\\:\\:\\$helper \\(helper_plugin_extension\\) does not accept dokuwiki\\\\Extension\\\\PluginInterface\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Notice.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Notice\\:\\:\\$notices has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Notice.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'plugin\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:fetchExtensions\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:getExtensionData\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:parseQuery\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:retrieveCache\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:retrieveCache\\(\\) should return array\\|null but returns mixed\\.$#',
	'identifier' => 'return.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:revokeAccess\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:storeCache\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Method dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:storeCache\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$data of static method dokuwiki\\\\plugin\\\\extension\\\\Extension\\:\\:createFromRemoteData\\(\\) expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$id of method dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:storeCache\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$arrays of function array_diff expects an array of values castable to string, list\\<mixed\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$data of method dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:storeCache\\(\\) expects array, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:\\$hasAccess has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Property dokuwiki\\\\plugin\\\\extension\\\\Repository\\:\\:\\$instance has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/Repository.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_extension\\:\\:handleAjaxToggle\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_extension\\:\\:handleAjaxToggle\\(\\) has parameter \\$param with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'error\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_extension\\:\\:handle\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_extension\\:\\:html\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method cli_plugin_extension\\:\\:cmdUpgrade\\(\\) has parameter \\$gitOverwrite with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Method cli_plugin_extension\\:\\:listExtensions\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$columns of method splitbrain\\\\phpcli\\\\TableFormatter\\:\\:format\\(\\) expects array\\<int\\>, array\\<int, int\\|string\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 3,
	'path' => __DIR__ . '/../lib/plugins/extension/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$showdetails of method cli_plugin_extension\\:\\:cmdList\\(\\) expects bool, array\\<string\\>\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$default of method splitbrain\\\\phpcli\\\\Options\\:\\:getOpt\\(\\) expects bool\\|string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$filter of method cli_plugin_extension\\:\\:cmdList\\(\\) expects string, array\\<string\\>\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$showdetails of method cli_plugin_extension\\:\\:cmdSearch\\(\\) expects bool, array\\<string\\>\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/extension/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Method syntax_plugin_info\\:\\:handle\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/info/syntax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method syntax_plugin_info\\:\\:render\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/info/syntax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method syntax_plugin_info\\:\\:renderHelperMethods\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/info/syntax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method syntax_plugin_info\\:\\:renderHooks\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/info/syntax.php',
];
$ignoreErrors[] = [
	'message' => '#^Method syntax_plugin_info\\:\\:renderPlugins\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/info/syntax.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_logviewer\\:\\:register\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function array_slice expects array, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type list\\<string\\>\\|false supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method val\\(\\) on dokuwiki\\\\Form\\\\InputElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_logviewer\\:\\:displayLog\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_logviewer\\:\\:displayTabs\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_logviewer\\:\\:getFacilities\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_logviewer\\:\\:getLogLines\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_logviewer\\:\\:handle\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_logviewer\\:\\:html\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_logviewer\\:\\:printLogLines\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_logviewer\\:\\:printLogLines\\(\\) has parameter \\$lines with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$length of function fread expects int\\<1, max\\>, int\\<0, 1048576\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_logviewer\\:\\:\\$date has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_logviewer\\:\\:\\$facilities has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_logviewer\\:\\:\\$facility has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/logviewer/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_popularity\\:\\:autosubmit\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_popularity\\:\\:autosubmit\\(\\) has parameter \\$param with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_popularity\\:\\:isTooEarlyToSubmit\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_popularity\\:\\:register\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Property action_plugin_popularity\\:\\:\\$helper \\(helper_plugin_popularity\\) does not accept dokuwiki\\\\Extension\\\\PluginInterface\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method addClass\\(\\) on array\\|dokuwiki\\\\Form\\\\TextareaElement\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot call method useInput\\(\\) on dokuwiki\\\\Form\\\\TextareaElement\\|string\\.$#',
	'identifier' => 'method.nonObject',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_popularity\\:\\:enableAutosubmit\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_popularity\\:\\:handle\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_popularity\\:\\:html\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_popularity\\:\\:\\$helper \\(helper_plugin_popularity\\) does not accept dokuwiki\\\\Extension\\\\PluginInterface\\|null\\.$#',
	'identifier' => 'assign.propertyType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_popularity\\:\\:\\$sentStatus has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Argument of an invalid type mixed supplied for foreach, only iterables are supported\\.$#',
	'identifier' => 'foreach.nonIterable',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\." between \'plugin_\' and mixed results in an error\\.$#',
	'identifier' => 'binaryOp.invalid',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method helper_plugin_popularity\\:\\:addPluginUsageData\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method helper_plugin_popularity\\:\\:addPluginUsageData\\(\\) has parameter \\$data with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method helper_plugin_popularity\\:\\:gather\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method helper_plugin_popularity\\:\\:initEmptySearchList\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method helper_plugin_popularity\\:\\:searchCountCallback\\(\\) has parameter \\$data with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method helper_plugin_popularity\\:\\:searchCountCallback\\(\\) has parameter \\$opts with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var has invalid value \\(\\$auth DokuWiki_Auth_Plugin\\)\\: Unexpected token "\\$auth", expected type at offset 9 on line 1$#',
	'identifier' => 'phpDoc.parseError',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function hsc expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function substr expects string, string\\|false\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$func of function search expects callback, Closure given\\.$#',
	'identifier' => 'argument.type',
	'count' => 6,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Property helper_plugin_popularity\\:\\:\\$autosubmitErrorFile has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Property helper_plugin_popularity\\:\\:\\$autosubmitFile has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Property helper_plugin_popularity\\:\\:\\$popularityLastSubmitFile has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Property helper_plugin_popularity\\:\\:\\$submitUrl has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/popularity/helper.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_revert\\:\\:handle\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_revert\\:\\:html\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_revert\\:\\:listEdits\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_revert\\:\\:listEdits\\(\\) has parameter \\$filter with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_revert\\:\\:printSearchForm\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_revert\\:\\:revertEdits\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_revert\\:\\:revertEdits\\(\\) has parameter \\$filter with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_revert\\:\\:revertEdits\\(\\) has parameter \\$revert with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_revert\\:\\:\\$cmd has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_revert\\:\\:\\$max_lines has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_revert\\:\\:\\$max_revs has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/revert/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_safefnrecode\\:\\:handleIndexerTasksRun\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/safefnrecode/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_safefnrecode\\:\\:handleIndexerTasksRun\\(\\) has parameter \\$param with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/safefnrecode/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_safefnrecode\\:\\:recode\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/safefnrecode/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_safefnrecode\\:\\:recode\\(\\) has parameter \\$dir with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/safefnrecode/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_safefnrecode\\:\\:register\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/safefnrecode/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$subject of function preg_match expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/safefnrecode/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Binary operation "\\.\\=" between mixed and non\\-falsy\\-string results in an error\\.$#',
	'identifier' => 'assignOp.invalid',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'href\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/styling/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'link\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 4,
	'path' => __DIR__ . '/../lib/plugins/styling/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'rel\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset int\\<0, max\\> on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 3,
	'path' => __DIR__ . '/../lib/plugins/styling/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$haystack of function str_contains expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$value of function count expects array\\|Countable, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_styling\\:\\:form\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_styling\\:\\:handle\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_styling\\:\\:html\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_styling\\:\\:replaceIni\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_styling\\:\\:runPreview\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_styling\\:\\:runReset\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_styling\\:\\:runRevert\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_styling\\:\\:runSave\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$subject of function preg_replace expects array\\<float\\|int\\|string\\>\\|string, bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_styling\\:\\:\\$ispopup has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/popup.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$lang might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/styling/popup.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_testing\\:\\:dokuwikiStarted\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/testing/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Method action_plugin_testing\\:\\:register\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/testing/action.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'error\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'size\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'tmp_name\' on mixed\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between dokuwiki\\\\Extension\\\\AuthPlugin and dokuwiki\\\\Extension\\\\AuthPlugin will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:cleanImportUser\\(\\) has parameter \\$candidate with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:cleanImportUser\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:downloadImportFailures\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:exportCSV\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:htmlFilterSettings\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:htmlImportForm\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:htmlInputField\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:htmlUserForm\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:htmlUserForm\\(\\) has parameter \\$userdata with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:importUser\\(\\) has parameter \\$user with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:pagination\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:retrieveFilter\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:retrieveUser\\(\\) return type has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:setFilter\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:setLastdisabled\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Method admin_plugin_usermanager\\:\\:validatePagination\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^PHPDoc tag @var for variable \\$grps has no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$file of method admin_plugin_usermanager\\:\\:isUploadedFile\\(\\) expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$filename of function fopen expects string, mixed given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$op of method admin_plugin_usermanager\\:\\:setFilter\\(\\) expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$param of method admin_plugin_usermanager\\:\\:editUser\\(\\) expects string, int\\|string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fclose expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fputcsv expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$stream of function fwrite expects resource, resource\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function strlen expects string, int\\<0, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$content of function io_saveFile expects string, int\\<1, max\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, \\(float\\|int\\) given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$user of method admin_plugin_usermanager\\:\\:htmlUserForm\\(\\) expects string, null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$auth has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$disabled has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$edit_user has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$edit_userdata has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$filter has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$import_failures has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$last has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$lastdisabled has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$pagesize has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$start has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Property admin_plugin_usermanager\\:\\:\\$users_total has no type specified\\.$#',
	'identifier' => 'missingType.property',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/admin.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'grps\' on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 5,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Instanceof between dokuwiki\\\\Extension\\\\AuthPlugin and dokuwiki\\\\Extension\\\\AuthPlugin will always evaluate to true\\.$#',
	'identifier' => 'instanceof.alwaysTrue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Method cli_plugin_usermanager\\:\\:cmdAdd\\(\\) has parameter \\$args with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Method cli_plugin_usermanager\\:\\:cmdAddToGroup\\(\\) has parameter \\$args with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Method cli_plugin_usermanager\\:\\:cmdDelete\\(\\) has parameter \\$args with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Method cli_plugin_usermanager\\:\\:cmdRemoveFromGroup\\(\\) has parameter \\$args with no value type specified in iterable type array\\.$#',
	'identifier' => 'missingType.iterableValue',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Method cli_plugin_usermanager\\:\\:listUsers\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Method cli_plugin_usermanager\\:\\:main\\(\\) with return type void returns int but should not return anything\\.$#',
	'identifier' => 'return.void',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Method cli_plugin_usermanager\\:\\:printErrorMessages\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Offset \'grps\' might not exist on array\\{\\}\\|array\\{grps\\: mixed\\}\\.$#',
	'identifier' => 'offsetAccess.notFound',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$notify of method cli_plugin_usermanager\\:\\:cmdAdd\\(\\) expects bool, array\\<string\\>\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$showdetails of method cli_plugin_usermanager\\:\\:cmdList\\(\\) expects bool, array\\<string\\>\\|bool\\|string given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, bool\\|int\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$replace of function str_replace expects array\\<string\\>\\|string, int given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/cli.php',
];
$ignoreErrors[] = [
	'message' => '#^Call to function is_array\\(\\) with array\\<string\\> will always evaluate to true\\.$#',
	'identifier' => 'function.alreadyNarrowedType',
	'count' => 1,
	'path' => __DIR__ . '/../lib/plugins/usermanager/remote.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$string of function trim expects string, string\\|null given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/plugins/usermanager/remote.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$ERROR might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$IMG might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$REV might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$lang might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 5,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/detail.php',
];
$ignoreErrors[] = [
	'message' => '#^Cannot access offset \'replacements\' on array\\|false\\.$#',
	'identifier' => 'offsetAccess.nonOffsetAccessible',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Function hex2rgb\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Function hex2rgb\\(\\) has parameter \\$hex with no type specified\\.$#',
	'identifier' => 'missingType.parameter',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Function imagecolorscale\\(\\) has no return type specified\\.$#',
	'identifier' => 'missingType.return',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$array of function sort expects list\\<string\\>, list\\<string\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$image of function imagealphablending expects GdImage, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$image of function imagecolorallocatealpha expects GdImage, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$image of function imagecolorat expects GdImage, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$image of function imagedestroy expects GdImage, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$image of function imagesavealpha expects GdImage, GdImage\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$image of function imagesetpixel expects GdImage, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$image of function imagesx expects GdImage, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$image of function imagesy expects GdImage, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#1 \\$img of function imagecolorscale expects resource, GdImage\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$red of function imagecolorallocatealpha expects int\\<0, 255\\>, 0\\|255\\|NAN\\|float\\<0\\.0, 255\\.0\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#2 \\$src_image of function imagecopy expects GdImage, resource given\\.$#',
	'identifier' => 'argument.type',
	'count' => 2,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#3 \\$green of function imagecolorallocatealpha expects int\\<0, 255\\>, 0\\|255\\|NAN\\|float\\<0\\.0, 255\\.0\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$blue of function imagecolorallocatealpha expects int\\<0, 255\\>, 0\\|255\\|NAN\\|float\\<0\\.0, 255\\.0\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$color of function imagefill expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#4 \\$color of function imagesetpixel expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#5 \\$alpha of function imagecolorallocatealpha expects int\\<0, 127\\>, int\\<0, 255\\> given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Parameter \\#6 \\$color of function imagefilledrectangle expects int, int\\<0, max\\>\\|false given\\.$#',
	'identifier' => 'argument.type',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/images/pagetools-build.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$ACT might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/main.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$ID might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 1,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/main.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/main.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$lang might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/main.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/mediamanager.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$lang might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/mediamanager.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 2,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/tpl_footer.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 8,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/tpl_header.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$lang might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 4,
	'path' => __DIR__ . '/../lib/tpl/dokuwiki/tpl_header.php',
];
$ignoreErrors[] = [
	'message' => '#^Variable \\$conf might not be defined\\.$#',
	'identifier' => 'variable.undefined',
	'count' => 3,
	'path' => __DIR__ . '/../lib/tpl/index.php',
];

return ['parameters' => ['ignoreErrors' => $ignoreErrors]];
