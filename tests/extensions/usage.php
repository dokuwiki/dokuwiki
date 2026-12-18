<?php

/**
 * Counts which plugin syntax, options and plugin combinations a wiki uses.
 * Prints only syntax names, option names and counts, never page names or content.
 *
 * Usage: php usage.php <path to data/pages>
 */

$dir = $argv[1] ?? '';
if (!is_dir($dir)) {
    fwrite(STDERR, "usage: php usage.php <path to data/pages>\n");
    exit(1);
}

// plugin => [syntax => regex]; group 1, if any, holds the options
$syntax = [
    'addnewpage' => ['{{NEWPAGE}}' => '/\{\{NEWPAGE([^}]*)\}\}/'],
    'blockquote' => [
        '<blockquote>' => '/<blockquote([^>]*)>/',
        '<quote>' => '/<quote([^>]*)>/i',
        '<cite>' => '/<cite([^>]*)>/',
        '<q>' => '/<q(\s[^>]*)?>/',
    ],
    'box' => ['<box>' => '/<box([\s|][^>]*)?>/'],
    'cloud' => ['~~CLOUD~~' => '/~~(\w*CLOUD)(.*?)~~/'],
    'columns' => ['<columns>' => '/<columns([^>]*)>/', '<newcolumn>' => '/<newcolumn([^>]*)>/'],
    'dir' => ['~~DIR~~' => '/~~DIR(.*?)~~/'],
    'discussion' => ['~~DISCUSSION~~' => '/~~DISCUSSION(.*?)~~/', '{{threads>}}' => '/\{\{threads>(.+?)\}\}/'],
    'folded' => ['++ inline ++' => '/(?<!\+)\+\+(?!\+)[^\n|]*\|/', '++++ block ++++' => '/\+\+\+\+[^\n|]*\|/'],
    'gallery' => ['{{gallery>}}' => '/\{\{gallery>([^}]*)\}\}/', '<gallery>' => '/<gallery([^>]*)>/'],
    'include' => [
        '{{page>}}' => '/\{\{page>(.+?)\}\}/',
        '{{section>}}' => '/\{\{section>(.+?)\}\}/',
        '{{namespace>}}' => '/\{\{namespace>(.+?)\}\}/',
        '{{tagtopic>}}' => '/\{\{tagtopic>(.+?)\}\}/',
    ],
    'info (bundled)' => ['~~INFO~~' => '/~~INFO:(\w+)~~/'],
    'navi' => ['{{navi>}}' => '/\{\{navi>([^}]+)\}\}/'],
    'note' => ['<note>' => '/<note([^>]*)>/'],
    'nspages' => ['<nspages>' => '/<nspages([^>]*)>/'],
    'orphanswanted' => ['~~ORPHANSWANTED~~' => '/~~ORPHANSWANTED:([\w:@!-]+)~~/'],
    'pagehere' => ['{{pagehere}}' => '/\{\{pagehere\}\}/'],
    'pagelist' => ['<pagelist>' => '/<pagelist([^>]*)>/'],
    's5' => ['~~SLIDESHOW~~' => '/~~SLIDESHOW([^~]*)~~/'],
    'svgembed' => ['{{*.svg}}' => '/\{\{[^}|]+\.svg([^}]*)\}\}/i'],
    'tag' => [
        '{{tag>}}' => '/\{\{tag>(.*?)\}\}/',
        '{{topic>}}' => '/\{\{topic>(.*?)\}\}/',
        '{{count>}}' => '/\{\{count>(.*?)\}\}/',
        '{{tagpage>}}' => '/\{\{tagpage>(.*?)\}\}/',
        '{{searchtags}}' => '/\{\{searchtags(.*?)\}\}/',
    ],
    'tagfilter' => ['{{tagfilter>}}' => '/\{\{tagfilter>(.*?)\}\}/', '{{tagcompare>}}' => '/\{\{tagcompare>(.*?)\}\}/'],
    'todo' => ['<todo>' => '/<todo(\s[^>]*)?>/', '~~TODOLIST~~' => '/~~TODOLIST([^~]*)~~/', '~~NOTODO~~' => '/~~NOTODO~~/'],
    'wrap' => ['<WRAP>' => '/<(?:WRAP|block|div)(\s[^>]*)?>/', '<wrap>' => '/<(?:wrap|inline|span)(\s[^>]*)?>/'],
];

// Option names only: flags (-exclude), keys (cols=, &sort) and words (round, important).
// Values, targets and titles (after | or >) are dropped, so no page names leak.
function options(string $raw, bool $target): array
{
    $raw = preg_replace('/\|.*$/s', '', $raw);  // title
    if ($target) {                               // page, namespace or tag list before ? or &
        $raw = preg_match('/[?&](.*)$/s', $raw, $m) ? $m[1] : '';
    }
    $found = [];
    foreach (preg_split('/[\s&?,;]+/', $raw, -1, PREG_SPLIT_NO_EMPTY) as $token) {
        if (preg_match('/^(-?[A-Za-z][A-Za-z0-9_]{0,30})(=|:)?/', $token, $m)) {
            $found[] = strtolower($m[1]) . (isset($m[2]) ? '=' : '');
        } elseif (preg_match('/^\d+(%|px|em)?$/', $token, $m)) {
            $found[] = '<number' . ($m[1] ?? '') . '>';
        }
    }
    return array_unique($found);
}

$known = '/^(?:rss|NEWPAGE|threads|gallery|page|section|namespace|tagtopic|navi|pagehere|tag|topic|count|tagpage|searchtags|tagfilter|tagcompare)$/i';
$uses = $pages = $opts = $pairs = $unknown = [];
$total = 0;

$files = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
foreach ($files as $file) {
    if (!str_ends_with($file->getFilename(), '.txt')) continue;
    $total++;
    $text = file_get_contents($file->getPathname());
    // Code, file, nowiki, html and php blocks are not parsed for plugins.
    $text = preg_replace('/<(code|file|nowiki|html|php|HTML|PHP)\b[^>]*>.*?<\/\1>|%%.*?%%|<(code|file)\b[^>]*\/>/s', '', $text);
    $text = preg_replace('/^(  |\t).*$/m', '', $text);

    $onPage = [];
    foreach ($syntax as $plugin => $patterns) {
        foreach ($patterns as $name => $regex) {
            if (!preg_match_all($regex, $text, $matches, PREG_SET_ORDER)) continue;
            $onPage[$plugin] = true;
            $uses[$plugin][$name] = ($uses[$plugin][$name] ?? 0) + count($matches);
            $pages[$plugin][$name] = ($pages[$plugin][$name] ?? 0) + 1;
            foreach ($matches as $m) {
                $target = str_starts_with($name, '{{') && str_contains($name, '>');
                foreach (options(implode(' ', array_slice($m, 1)), $target) as $o) {
                    $opts[$plugin][$name][$o] = ($opts[$plugin][$name][$o] ?? 0) + 1;
                }
            }
        }
    }
    $list = array_keys($onPage);
    sort($list);
    foreach ($list as $i => $a) {
        foreach (array_slice($list, $i + 1) as $b) {
            $pairs["$a + $b"] = ($pairs["$a + $b"] ?? 0) + 1;
        }
    }

    // Syntax that no plugin handles: plugins once used and since removed.
    if (preg_match_all('/\{\{([A-Za-z_]+)>/', $text, $m)) {
        foreach ($m[1] as $n) if (!preg_match($known, $n)) $unknown["{{{$n}>}}"] = ($unknown["{{{$n}>}}"] ?? 0) + 1;
    }
    if (preg_match_all('/~~([A-Z_]+)(?::[^~]*)?~~/', $text, $m)) {
        foreach ($m[1] as $n) {
            if (!preg_match('/^(NOTOC|NOCACHE|DISCUSSION|DIR|INFO|ORPHANSWANTED|SLIDESHOW|TODOLIST|NOTODO|\w*CLOUD)$/', $n)) {
                $unknown["~~$n~~"] = ($unknown["~~$n~~"] ?? 0) + 1;
            }
        }
    }
}

echo "# Plugin usage in $total pages\n\n";
ksort($uses);
foreach ($uses as $plugin => $names) {
    echo "## $plugin\n";
    foreach ($names as $name => $n) {
        echo "- $name: {$n}× on {$pages[$plugin][$name]} pages";
        if (!empty($opts[$plugin][$name])) {
            arsort($opts[$plugin][$name]);
            echo '; options: ' . implode(', ', array_map(
                fn($o, $c) => "$o {$c}×",
                array_keys($opts[$plugin][$name]),
                $opts[$plugin][$name]
            ));
        }
        echo "\n";
    }
}
$unused = array_diff(array_keys($syntax), array_keys($uses));
echo "\n## Not used\n" . (implode(', ', $unused) ?: '-') . "\n";
arsort($pairs);
echo "\n## Plugins on the same page\n";
foreach ($pairs as $pair => $n) echo "- $pair: $n pages\n";
arsort($unknown);
echo "\n## Syntax no installed plugin handles\n";
foreach ($unknown as $s => $n) echo "- $s: {$n}×\n";
