<?php

namespace dokuwiki\test\Auth;

use dokuwiki\Auth\UserStore;

/**
 * Tests for the user directories
 */
class UserStoreTest extends \DokuWikiTest
{
    /** @var UserStore */
    protected $store;

    /** @inheritdoc */
    public function setUp(): void
    {
        global $conf;
        parent::setUp();
        io_rmdir($conf['userdir'], true);
        io_mkdir_p($conf['userdir']);
        $this->store = new UserStore();
    }

    public function testCleanup()
    {
        io_saveFile($this->store->getUserDir('empty') . '/user', 'empty');
        $this->callInaccessibleMethod($this->store, 'saveUserFile', ['data', 'other/data', 'x']);

        $this->store->cleanup();

        $this->assertDirectoryDoesNotExist($this->store->getUserDir('empty'));
        $this->assertStringEqualsFile($this->store->getUserDir('data') . '/user', 'data');
    }

    public function testCleanupBatches()
    {
        global $conf;
        for ($i = 0; $i <= UserStore::CLEANUP_BATCH; $i++) {
            io_mkdir_p($conf['userdir'] . '/a/a' . str_pad($i, 31, '0', STR_PAD_LEFT));
        }

        $this->store->cleanup();
        $this->assertCount(1, glob($conf['userdir'] . '/a/*'));
        $this->store->cleanup();
        $this->assertCount(0, glob($conf['userdir'] . '/a/*'));
    }

    public function testCleanupPause()
    {
        global $conf;
        $dir = $this->store->getUserDir('testuser');
        $this->store->cleanup();
        io_mkdir_p($dir);

        $this->store->cleanup();
        $this->assertDirectoryExists($dir);

        touch($conf['userdir'] . '/cleanup', time() - UserStore::CLEANUP_PAUSE - 1);
        $this->store->cleanup();
        $this->assertDirectoryDoesNotExist($dir);
    }
}
