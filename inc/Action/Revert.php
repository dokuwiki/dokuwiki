<?php

namespace dokuwiki\Action;

use dokuwiki\Action\Exception\ActionAbort;
use dokuwiki\Action\Exception\ActionException;

/**
 * Class Revert
 *
 * Quick revert to an old revision
 *
 * @package dokuwiki\Action
 */
class Revert extends AbstractUserAction
{
    /**
     * Requires edit permission for an existing page and create permission for a page that does not exist
     *
     * $INFO['exists'] is true for a deleted page when the request names one of its old revisions.
     *
     * @inheritdoc
     */
    public function minimumPermission()
    {
        global $ID;
        if (page_exists($ID)) {
            return AUTH_EDIT;
        }
        return AUTH_CREATE;
    }

    /**
     *
     * @inheritdoc
     * @throws ActionAbort
     * @throws ActionException
     * @todo check for writability of the current page ($INFO might do it wrong and check the attic version)
     */
    public function preProcess()
    {
        if (!checkSecurityToken()) throw new ActionException();

        global $ID;
        global $REV;
        global $lang;

        // when no revision is given, delete current one
        // FIXME this feature is not exposed in the GUI currently
        $text = '';
        $sum = $lang['deleted'];
        if ($REV) {
            $text = rawWiki($ID, $REV);
            if (!$text) throw new ActionException(); //something went wrong
            $sum = sprintf($lang['restored'], dformat($REV));
        }

        // spam check
        if (checkwordblock($text)) {
            msg($lang['wordblock'], -1);
            throw new ActionException('edit');
        }

        saveWikiText($ID, $text, $sum, false);
        msg($sum, 1);
        $REV = '';

        // continue with draftdel -> redirect -> show
        throw new ActionAbort('draftdel');
    }
}
