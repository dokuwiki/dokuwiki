<?php

namespace dokuwiki\Auth;

/**
 * Manages one data directory per user
 *
 * Each user has a directory named by the MD5 hash of the cleaned login name, below a directory named by the first
 * character of the hash. The file "user" in the user directory contains the cleaned login name.
 */
class UserStore
{
    /** @var int number of user directories that one cleanup run processes */
    public const CLEANUP_BATCH = 100;

    /** @var int seconds between the end of a cleanup pass and the start of the next one */
    public const CLEANUP_PAUSE = 86400;

    /** @var string format of user directory names */
    protected const DIR_PATTERN = '/^[0-9a-f]{32}$/';

    /** @var string the base directory of the user directories */
    protected string $dir;

    /**
     * @param string|null $dir the base directory, null for the configured user directory
     */
    public function __construct(?string $dir = null)
    {
        global $conf;
        $this->dir = $dir ?? $conf['userdir'];
    }

    /**
     * Get the directory of a user
     *
     * @param string $user the user name
     * @return string
     */
    public function getUserDir(string $user): string
    {
        $hash = md5(User::cleanLogin($user));
        return $this->dir . '/' . $hash[0] . '/' . $hash;
    }

    /**
     * Delete the directory of a user with all its data
     *
     * @param string $user the user name
     * @return void
     */
    public function deleteUser(string $user): void
    {
        $dir = $this->getUserDir($user);
        if (is_dir($dir)) io_rmdir($dir, true);
    }

    /**
     * Remove outdated data and empty user directories
     *
     * The task runner calls the method. One run processes a batch of user directories in sorted order and stores the
     * name of the last one. After the last directory, the stored name is empty, and the next pass starts after a
     * pause. A user directory is empty when it contains nothing except the file "user". Data in a directory without
     * the file "user" is kept.
     *
     * @return bool true when user directories were processed
     */
    public function cleanup(): bool
    {
        $stateFile = $this->dir . '/cleanup';
        $last = '';
        if (is_file($stateFile)) {
            $last = trim((string)file_get_contents($stateFile));
            if ($last === '' && filemtime($stateFile) > time() - self::CLEANUP_PAUSE) return false;
        }

        $count = 0;
        foreach (str_split('0123456789abcdef') as $prefix) {
            if ($last !== '' && $prefix < $last[0]) continue;
            if (!is_dir("$this->dir/$prefix")) continue;

            foreach (scandir("$this->dir/$prefix") as $name) {
                if (!preg_match(self::DIR_PATTERN, $name) || strcmp($name, $last) <= 0) continue;

                $dir = "$this->dir/$prefix/$name";
                $user = (string)@file_get_contents("$dir/user");
                if ($user !== '') $this->cleanupUserDir($user);
                if (!array_diff(scandir($dir), ['.', '..', 'user'])) io_rmdir($dir, true);

                if (++$count >= self::CLEANUP_BATCH) {
                    io_saveFile($stateFile, $name);
                    return true;
                }
            }
        }

        io_saveFile($stateFile, '');
        return $count > 0;
    }

    /**
     * Get the full path of a file in the directory of a user
     *
     * Use saveUserFile() to write the file.
     *
     * @param string $user the user name
     * @param string $file the file name relative to the user directory
     * @return string
     */
    protected function getUserFile(string $user, string $file): string
    {
        return $this->getUserDir($user) . '/' . $file;
    }

    /**
     * Write a file in the directory of a user
     *
     * The directory and its file "user" are created when needed.
     *
     * @param string $user the user name
     * @param string $file the file name relative to the user directory
     * @param string $content
     * @return void
     * @throws \Exception when a file cannot be written
     */
    protected function saveUserFile(string $user, string $file, string $content): void
    {
        $userFile = $this->getUserFile($user, 'user');
        if (!is_file($userFile) && !io_saveFile($userFile, User::cleanLogin($user))) {
            throw new \Exception('Writing the user file failed');
        }
        if (!io_saveFile($this->getUserFile($user, $file), $content)) {
            throw new \Exception("Writing the file $file failed");
        }
    }

    /**
     * Remove outdated data from one user directory during the cleanup
     *
     * Does nothing by default. Subclasses can override the method to remove their own data.
     *
     * @param string $user the user name
     * @return void
     */
    protected function cleanupUserDir(string $user): void
    {
    }
}
