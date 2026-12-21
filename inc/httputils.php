<?php

/**
 * Utilities for handling HTTP related tasks
 *
 * @license    GPL 2 (http://www.gnu.org/licenses/gpl.html)
 * @author     Andreas Gohr <andi@splitbrain.org>
 */

define('HTTP_MULTIPART_BOUNDARY', 'D0KuW1K1B0uNDARY');
define('HTTP_HEADER_LF', "\r\n");
define('HTTP_CHUNK_SIZE', 16 * 1024);

/**
 * Checks and sets HTTP headers for conditional HTTP requests
 *
 * @param int $timestamp lastmodified time of the cache file
 * @returns  void or exits with previously header() commands executed
 * @link     http://simonwillison.net/2003/Apr/23/conditionalGet/
 *
 * @author   Simon Willison <swillison@gmail.com>
 */
function http_conditionalRequest($timestamp)
{
    global $INPUT;

    // A PHP implementation of conditional get, see
    //   http://fishbowl.pastiche.org/2002/10/21/http_conditional_get_for_rss_hackers/
    $last_modified = substr(gmdate('r', $timestamp), 0, -5) . 'GMT';
    $etag = '"' . md5($last_modified) . '"';
    // Send the headers
    header("Last-Modified: $last_modified");
    header("ETag: $etag");
    // See if the client has provided the required headers
    $if_modified_since = $INPUT->server->filter('stripslashes')->str('HTTP_IF_MODIFIED_SINCE', false);
    $if_none_match = $INPUT->server->filter('stripslashes')->str('HTTP_IF_NONE_MATCH', false);

    if (!$if_modified_since && !$if_none_match) {
        return;
    }

    // At least one of the headers is there - check them
    if ($if_none_match && $if_none_match != $etag) {
        return; // etag is there but doesn't match
    }

    if ($if_modified_since && $if_modified_since != $last_modified) {
        return; // if-modified-since is there but doesn't match
    }

    // Nothing has changed since their last request - serve a 304 and exit
    http_status(304);

    // don't produce output, even if compression is on
    @ob_end_clean();
    exit;
}

/**
 * Let the webserver send the given file via x-sendfile method
 *
 * @param string $file absolute path of file to send
 * @returns  void or exits with previous header() commands executed
 * @author Chris Smith <chris@jalakai.co.uk>
 *
 */
function http_sendfile($file)
{
    global $conf;

    //use x-sendfile header to pass the delivery to compatible web servers
    if ($conf['xsendfile'] == 1) {
        header("X-LIGHTTPD-send-file: $file");
        ob_end_clean();
        exit;
    }
    if ($conf['xsendfile'] == 2) {
        header("X-Sendfile: $file");
        ob_end_clean();
        exit;
    }
    if ($conf['xsendfile'] == 3) {
        // FS#2388, #2895 nginx needs an internal redirect URL, not a file path.
        header("X-Accel-Redirect: " . http_xaccel_url($file));
        ob_end_clean();
        exit;
    }
}

/**
 * Build the internal redirect URL for nginx's X-Accel-Redirect header
 *
 * Construct a request path from a given file path that nginx can resolve to the file through an `internal` location.
 * A. Files inside the DokuWiki installation are returned as relative paths.
 * B. Standard data directory paths are returned as /data/* paths regardless of their actual location (reconfigured
 *    savedir or mediadir).
 * C. Paths outside the DokuWiki installation are returned with a /_x_accel_redirect/ prefix
 *
 * Nginx admins need to configure appropriate internal location mappings.
 *
 * @param string $file absolute path of the file to send
 * @return string the relative URL for the X-Accel-Redirect header
 */
function http_xaccel_url($file)
{
    global $conf;

    $file = fullpath($file);
    // DOKU_INC and savedir may carry uncanonicalized segments (the lib/exe entry points define
    // DOKU_INC as __DIR__.'/../../', savedir defaults to the relative './data'); canonicalize both
    // sides so the prefix comparisons against the canonicalized $file actually match
    $dokuinc = fullpath(DOKU_INC) . '/';

    if (str_starts_with($file, $dokuinc)) {
        // A. files inside the DokuWiki directory: keep their path relative to the root
        $path = substr($file, strlen($dokuinc));
    } else {
        // C. files outside DokuWiki and its data dirs: add prefix (overridden below if a root matches)
        $path = '_x_accel_redirect/' . ltrim($file, '/');

        // B. files in a relocated data directory: map back to their default URL below data/
        $roots = [
            fullpath($conf['mediadir'])    => 'data/media/',
            fullpath($conf['mediaolddir']) => 'data/media_attic/',
            fullpath($conf['cachedir'])    => 'data/cache/',
            fullpath($conf['savedir'])     => 'data/',
        ];
        // match the most specific (longest) root first so nested directories win
        uksort($roots, fn($a, $b) => strlen($b) - strlen($a));

        foreach ($roots as $root => $logical) {
            if (str_starts_with($file, $root . '/')) {
                $path = $logical . substr($file, strlen($root) + 1);
                break;
            }
        }
    }

    // URL-encode each segment (nginx URL-decodes the redirect target before resolving it)
    return DOKU_REL . implode('/', array_map(rawurlencode(...), explode('/', $path)));
}

/**
 * Send file contents supporting rangeRequests
 *
 * This function exits the running script
 *
 * @param resource $fh - file handle for an already open file
 * @param int $size - size of the whole file
 * @param int $mime - MIME type of the file
 *
 * @author Andreas Gohr <andi@splitbrain.org>
 */
function http_rangeRequest($fh, $size, $mime)
{
    global $INPUT, $conf;

    $ranges = [];
    $isrange = false;

    // drop stray buffered output (e.g. a UTF-8 BOM in a config file), it would break the Content-Length.
    // Skip buffers that would start compressing when cleaned: ob_gzhandler, and zlib after init.php tried it
    $handler = ob_get_length() ? ob_get_status()['name'] : '';
    if (
        $handler === 'default output handler' ||
        ($handler === 'zlib output compression' && (empty($conf['gzip_output']) || defined('DOKU_DISABLE_GZIP_OUTPUT')))
    ) {
        ob_clean();
    }

    header('Accept-Ranges: bytes');

    if (!$INPUT->server->has('HTTP_RANGE')) {
        // no range requested - send the whole file
        $ranges[] = [0, $size, $size];
    } else {
        $t = explode('=', $INPUT->server->str('HTTP_RANGE'));
        if (!$t[0] == 'bytes') {
            // we only understand byte ranges - send the whole file
            $ranges[] = [0, $size, $size];
        } else {
            $isrange = true;
            // handle multiple ranges
            $r = explode(',', $t[1]);
            foreach ($r as $x) {
                $p = explode('-', $x);
                $start = (int)$p[0];
                $end = (int)$p[1];
                if (!$end) $end = $size - 1;
                if ($start > $end || $start > $size || $end > $size) {
                    http_status(416);
                    echo 'Bad Range Request!';
                    exit;
                }
                $len = $end - $start + 1;
                $ranges[] = [$start, $end, $len];
            }
        }
    }
    $parts = count($ranges);

    // now send the type and length headers
    if (!$isrange) {
        header("Content-Type: $mime", true);
    } else {
        http_status(206);
        if ($parts == 1) {
            header("Content-Type: $mime", true);
        } else {
            header('Content-Type: multipart/byteranges; boundary=' . HTTP_MULTIPART_BOUNDARY, true);
        }
    }

    // send all ranges
    for ($i = 0; $i < $parts; $i++) {
        [$start, $end, $len] = $ranges[$i];

        // multipart or normal headers
        if ($parts > 1) {
            echo HTTP_HEADER_LF . '--' . HTTP_MULTIPART_BOUNDARY . HTTP_HEADER_LF;
            echo "Content-Type: $mime" . HTTP_HEADER_LF;
            echo "Content-Range: bytes $start-$end/$size" . HTTP_HEADER_LF;
            echo HTTP_HEADER_LF;
        } else {
            header("Content-Length: $len");
            if ($isrange) {
                header("Content-Range: bytes $start-$end/$size");
            }
        }

        // send file content
        fseek($fh, $start); //seek to start of range
        $chunk = ($len > HTTP_CHUNK_SIZE) ? HTTP_CHUNK_SIZE : $len;
        while (!feof($fh) && $chunk > 0) {
            @set_time_limit(30); // large files can take a lot of time
            echo fread($fh, $chunk);
            flush();
            $len -= $chunk;
            $chunk = ($len > HTTP_CHUNK_SIZE) ? HTTP_CHUNK_SIZE : $len;
        }
    }
    if ($parts > 1) {
        echo HTTP_HEADER_LF . '--' . HTTP_MULTIPART_BOUNDARY . '--' . HTTP_HEADER_LF;
    }

    // everything should be done here, exit (or return if testing)
    if (defined('SIMPLE_TEST')) return;
    exit;
}

/**
 * Check for a gzipped version and create if necessary
 *
 * return true if there exists a gzip version of the uncompressed file
 * (samepath/samefilename.sameext.gz) created after the uncompressed file
 *
 * @param string $uncompressed_file
 * @return bool
 * @author Chris Smith <chris.eureka@jalakai.co.uk>
 *
 */
function http_gzip_valid($uncompressed_file)
{
    if (!DOKU_HAS_GZIP) return false;

    $gzip = $uncompressed_file . '.gz';
    if (filemtime($gzip) < filemtime($uncompressed_file)) {    // filemtime returns false (0) if file doesn't exist
        return copy($uncompressed_file, 'compress.zlib://' . $gzip);
    }

    return true;
}

/**
 * Set HTTP headers and echo cachefile, if useable
 *
 * This function handles output of cacheable resource files. It ses the needed
 * HTTP headers. If a useable cache is present, it is passed to the web server
 * and the script is terminated.
 *
 * @param string $cache cache file name
 * @param bool $cache_ok if cache can be used
 */
function http_cached($cache, $cache_ok)
{
    global $conf;

    // check cache age & handle conditional request
    // since the resource files are timestamped, we can use a long max age: 1 year
    header('Cache-Control: public, max-age=31536000');
    header('Pragma: public');
    if ($cache_ok) {
        http_conditionalRequest(filemtime($cache));
        if ($conf['allowdebug']) header("X-CacheUsed: $cache");

        // finally send output
        if ($conf['gzip_output'] && http_gzip_valid($cache)) {
            header('Vary: Accept-Encoding');
            header('Content-Encoding: gzip');
            readfile($cache . ".gz");
        } else {
            http_sendfile($cache);
            readfile($cache);
        }
        exit;
    }

    http_conditionalRequest(time());
}

/**
 * Cache content and print it
 *
 * @param string $file file name
 * @param string $content
 */
function http_cached_finish($file, $content)
{
    global $conf;

    // save cache file
    io_saveFile($file, $content);
    if (DOKU_HAS_GZIP) io_saveFile("$file.gz", $content);

    // finally send output
    if ($conf['gzip_output'] && DOKU_HAS_GZIP) {
        header('Vary: Accept-Encoding');
        header('Content-Encoding: gzip');
        echo gzencode($content, 9, FORCE_GZIP);
    } else {
        echo $content;
    }
}

/**
 * Fetches raw, unparsed POST data
 *
 * @return string
 */
function http_get_raw_post_data()
{
    static $postData = null;
    if ($postData === null) {
        $postData = file_get_contents('php://input');
    }
    return $postData;
}

/**
 * Set the HTTP response status and takes care of the used PHP SAPI
 *
 * Inspired by CodeIgniter's set_status_header function
 *
 * @param int $code
 * @param string $text
 */
function http_status($code = 200, $text = '')
{
    global $INPUT;

    // reason phrases as known to PHP itself, see main/http_status_codes.h
    static $stati = [
        100 => 'Continue',
        101 => 'Switching Protocols',
        200 => 'OK',
        201 => 'Created',
        202 => 'Accepted',
        203 => 'Non-Authoritative Information',
        204 => 'No Content',
        205 => 'Reset Content',
        206 => 'Partial Content',
        300 => 'Multiple Choices',
        301 => 'Moved Permanently',
        302 => 'Found',
        303 => 'See Other',
        304 => 'Not Modified',
        305 => 'Use Proxy',
        307 => 'Temporary Redirect',
        308 => 'Permanent Redirect',
        400 => 'Bad Request',
        401 => 'Unauthorized',
        402 => 'Payment Required',
        403 => 'Forbidden',
        404 => 'Not Found',
        405 => 'Method Not Allowed',
        406 => 'Not Acceptable',
        407 => 'Proxy Authentication Required',
        408 => 'Request Timeout',
        409 => 'Conflict',
        410 => 'Gone',
        411 => 'Length Required',
        412 => 'Precondition Failed',
        413 => 'Request Entity Too Large',
        414 => 'Request-URI Too Long',
        415 => 'Unsupported Media Type',
        416 => 'Requested Range Not Satisfiable',
        417 => 'Expectation Failed',
        426 => 'Upgrade Required',
        428 => 'Precondition Required',
        429 => 'Too Many Requests',
        431 => 'Request Header Fields Too Large',
        451 => 'Unavailable For Legal Reasons',
        500 => 'Internal Server Error',
        501 => 'Not Implemented',
        502 => 'Bad Gateway',
        503 => 'Service Unavailable',
        504 => 'Gateway Timeout',
        505 => 'HTTP Version Not Supported',
        506 => 'Variant Also Negotiates',
        511 => 'Network Authentication Required'
    ];

    if ($text == '' && isset($stati[$code])) {
        $text = $stati[$code];
    }

    // matches the cgi, cgi-fcgi and fpm-fcgi SAPIs
    if (str_contains(PHP_SAPI, 'cgi') || defined('SIMPLE_TEST')) {
        header("Status: {$code} {$text}", true, $code);
        return;
    }

    $protocol = $INPUT->server->str('SERVER_PROTOCOL');
    if ($protocol != 'HTTP/1.0') $protocol = 'HTTP/1.1';
    header("{$protocol} {$code} {$text}", true, $code);
}
