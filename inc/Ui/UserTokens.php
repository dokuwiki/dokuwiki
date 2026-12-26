<?php

namespace dokuwiki\Ui;

use dokuwiki\Auth\Token;
use dokuwiki\Auth\TokenStore;
use dokuwiki\Form\Form;

/**
 * DokuWiki Auth Token Interface
 *
 * @package dokuwiki\Ui
 */
class UserTokens extends Ui
{
    /** @var string the JWT of a newly created API token */
    protected $newToken;

    /**
     * @param string $newToken the JWT of a newly created API token
     */
    public function __construct($newToken = '')
    {
        $this->newToken = $newToken;
    }

    /**
     * Display the auth tokens of the current user and the form for a new API token
     *
     * @return void
     */
    public function show()
    {
        global $INPUT;
        global $lang;

        echo p_locale_xhtml('authtoken');
        if ($this->newToken !== '') {
            echo '<p>' . $lang['authtokennew'] . '</p>';
            $style = 'white-space: pre-wrap; word-break: break-all';
            echo '<pre class="code" style="' . $style . '">' . hsc($this->newToken) . '</pre>';
        }
        echo $this->listForm($INPUT->server->str('REMOTE_USER'))->toHTML();
        echo '<div class="centeralign">';
        echo $this->createForm()->toHTML();
        echo '</div>';
    }

    /**
     * Create the list of the unexpired auth tokens of a user with a revoke button for each token
     *
     * @param string $user
     * @return Form
     */
    protected function listForm($user)
    {
        global $lang;
        global $ID;

        $tokens = (new TokenStore())->listTokens($user);

        $form = new Form(['id' => 'dw__tokens', 'action' => wl($ID), 'method' => 'POST']);
        $form->setHiddenField('do', 'authtoken');

        if ($tokens === []) {
            $form->addHTML('<p>' . $lang['authtokennone'] . '</p>');
            return $form;
        }

        $form->addHTML('<ul>');
        foreach ($tokens as $token) {
            $type = $lang['authtokentype_api'];
            $info = hsc($token->getLabel()) . ' <code>…' . hsc($token->getEnding()) . '</code>';
            if ($token->getType() === Token::TYPE_BROWSER) {
                $type = $lang['authtokentype_browser'];
                $info = sprintf($lang['authtokenfrom'], hsc($token->getAgent()), hsc($token->getIp()));
            }
            $times = sprintf(
                $lang['authtokentimes'],
                $this->timeElement($token->getCreated()),
                $this->timeElement($token->getLastUsed())
            );

            $form->addHTML('<li><div class="li">');
            $form->addHTML('<strong>' . $type . '</strong> ' . $info . '<br>');
            $form->addHTML($times . ' ');
            $form->addButton('revoke', $lang['authtokenrevoke'])->val($token->getId())->attr('type', 'submit');
            $form->addHTML('</div></li>');
        }
        $form->addHTML('</ul>');

        return $form;
    }

    /**
     * Create the form for a new API token
     *
     * @return Form
     */
    protected function createForm()
    {
        global $lang;
        global $ID;

        $form = new Form(['id' => 'dw__tokencreate', 'action' => wl($ID), 'method' => 'POST']);
        $form->setHiddenField('do', 'authtoken');
        $form->addFieldsetOpen($lang['authtokencreate']);
        $input = $form->addTextInput('label', $lang['authtokenlabel'])
            ->attrs(['size' => '50', 'required' => 'required', 'maxlength' => '100'])
            ->useInput(false)
            ->addClass('edit');
        $input->getLabel()->attr('class', 'block');
        $form->addHTML("<br>\n");
        $form->addButton('create', $lang['authtokencreate'])->attr('type', 'submit');
        $form->addFieldsetClose();

        return $form;
    }

    /**
     * Format a time as HTML time element
     *
     * @param int $time
     * @return string
     */
    protected function timeElement($time)
    {
        return '<time datetime="' . date_iso8601($time) . '" title="' . hsc(dformat($time)) . '">'
            . hsc(dformat($time, '%f')) . '</time>';
    }
}
