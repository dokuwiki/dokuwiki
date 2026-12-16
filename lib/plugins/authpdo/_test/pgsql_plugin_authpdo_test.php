<?php

use PHPUnit\Framework\Attributes\Group;

/**
 * pgsql tests for the authpdo plugin
 */
#[Group('plugin_authpdo')]
#[Group('plugins')]
class pgsql_plugin_authpdo_test extends mysql_plugin_authpdo_test {

    protected static $driver = 'pgsql';

}
