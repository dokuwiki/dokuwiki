<?php

namespace dokuwiki\plugin\usermanager\test;

use admin_plugin_usermanager;

/**
 * The user manager without password mails, with access to the CSV import
 */
class QuietUsermanager extends admin_plugin_usermanager
{
    /** @var string[] users that would have been notified */
    public array $notified = [];

    public function getPluginName()
    {
        return 'usermanager';
    }

    /**
     * @return array<int, array{error: string, user: string[], orig: string}>
     */
    public function getImportFailures(): array
    {
        return $this->import_failures;
    }

    public function import(): bool
    {
        return $this->importCSV();
    }

    protected function notifyUser($user, $password, $status_alert = true)
    {
        $this->notified[] = $user;
        return true;
    }

    /** the files in the tests are not real uploads */
    protected function isUploadedFile($file)
    {
        return file_exists($file);
    }
}
