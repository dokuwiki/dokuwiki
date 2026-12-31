<?php

namespace dokuwiki\Menu\Item;

/**
 * Class Authtoken
 *
 * Open the auth tokens of the user. The profile links to them, so the item is shown only without the profile.
 */
class Authtoken extends AbstractItem
{
    /** @inheritdoc */
    public function __construct()
    {
        global $INPUT;
        parent::__construct();

        if (!$INPUT->server->str('REMOTE_USER')) {
            throw new \RuntimeException("authtoken is only for logged in users");
        }
        if (actionOK('profile')) {
            throw new \RuntimeException("authtoken is linked from the profile");
        }

        $this->svg = DOKU_INC . 'lib/images/menu/key-variant.svg';
    }
}
