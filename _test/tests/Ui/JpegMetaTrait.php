<?php

namespace dokuwiki\test\Ui;

use JpegMeta;

/**
 * Writes EXIF/IPTC fields into a JPEG file.
 */
trait JpegMetaTrait
{
    /**
     * @param array<string, string> $fields e.g. ['Iptc.Headline' => 'Title']
     */
    protected function writeJpegMeta(string $file, array $fields): void
    {
        $meta = new JpegMeta($file);
        foreach ($fields as $field => $value) $meta->setField($field, $value);
        // the bundled JpegMeta raises notices while writing
        set_error_handler(static fn() => true, E_NOTICE | E_WARNING);
        try {
            $meta->save();
        } finally {
            restore_error_handler();
        }
    }
}
