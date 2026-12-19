<?php

namespace dokuwiki\test\Ui;

/**
 * Writes a page with a fixed revision history, so the dates in rendered views are predictable.
 */
trait PageHistoryTrait
{
    /**
     * @param string $id page id
     * @param array<int, array{0: string, 1: string, 2?: string, 3?: string}> $revisions
     *        date => [type, text, summary, user], oldest first; the last one is the current page
     */
    protected function writePageHistory(string $id, array $revisions): void
    {
        $log = '';
        $size = 0;
        $type = DOKU_CHANGE_TYPE_CREATE;
        $text = '';
        $date = time();
        foreach ($revisions as $date => $revision) {
            [$type, $text] = $revision;
            $summary = $revision[2] ?? '';
            $user = $revision[3] ?? 'jane';
            if ($type !== DOKU_CHANGE_TYPE_DELETE) {
                io_saveFile(wikiFN($id, $date), $text);
            }
            $sizechange = strlen($text) - $size;
            $size = strlen($text);
            $log .= implode("\t", [$date, '127.0.0.1', $type, $id, $user, $summary, '', $sizechange]) . "\n";
        }

        $file = wikiFN($id);
        if ($type === DOKU_CHANGE_TYPE_DELETE) {
            if (file_exists($file)) unlink($file);
        } else {
            io_saveFile($file, $text);
            touch($file, $date);
        }
        io_saveFile(metaFN($id, '.changes'), $log);
        clearstatcache();
    }
}
