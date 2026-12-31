<?php

namespace dokuwiki\Action;

use dokuwiki\Auth\Token;
use dokuwiki\Auth\TokenStore;
use dokuwiki\Ui\UserTokens;
use dokuwiki\Utf8\PhpString;

/**
 * Show the auth tokens of the current user, create API tokens and revoke auth tokens
 */
class Authtoken extends AbstractUserAction
{
    /** @var string the JWT of the newly created API token */
    protected $newToken = '';

    /** @inheritdoc */
    public function minimumPermission()
    {
        return AUTH_NONE;
    }

    /** @inheritdoc */
    public function preProcess()
    {
        global $INPUT;

        if (!$INPUT->post->has('revoke') && !$INPUT->post->has('create')) return;
        if (!checkSecurityToken()) return;

        $user = $INPUT->server->str('REMOTE_USER');
        if ($INPUT->post->has('revoke')) {
            $this->revokeToken($user, $INPUT->post->str('revoke'));
        } else {
            $this->createToken($user, $INPUT->post->str('label'));
        }
    }

    /**
     * Revoke an auth token of a user
     *
     * @param string $user the user name
     * @param string $id the token ID
     * @return void
     */
    protected function revokeToken($user, $id)
    {
        global $lang;

        $store = new TokenStore();
        $token = $store->load($user, $id);
        if ($token instanceof Token && $store->delete($token)) {
            msg($lang['authtokenrevoked'], 1);
        }
    }

    /**
     * Create an API token for a user and keep its JWT for the display
     *
     * @param string $user the user name
     * @param string $label the name that the user gave to the token
     * @return void
     */
    protected function createToken($user, $label)
    {
        global $lang;

        $label = trim(PhpString::substr(stripctl($label), 0, 100));
        if ($label === '') {
            msg($lang['authtokennolabel'], -1);
            return;
        }
        $this->newToken = (new TokenStore())->create($user, Token::TYPE_API, ['label' => $label])->toJWT();
    }

    /** @inheritdoc */
    public function tplContent()
    {
        (new UserTokens($this->newToken))->show();
    }
}
