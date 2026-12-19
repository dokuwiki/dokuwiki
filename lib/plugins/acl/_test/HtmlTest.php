<?php

namespace dokuwiki\plugin\acl\test;

use PHPUnit\Framework\Attributes\Group;

/**
 * The complete HTML of the ACL manager
 *
 * The ids of the permission boxes are numbered across the whole request, so they are replaced by "pboxN".
 */
#[Group('plugin_acl')]
#[Group('plugins')]
class HtmlTest extends AclTestCase
{
    /**
     * @param array<string, string> $request
     */
    private function html(array $request): string
    {
        global $ID;
        $ID = 'wiki:syntax';
        $acl = $this->handle($request);
        return (string)preg_replace('/pbox\d+/', 'pboxN', $this->render($acl->html(...)));
    }

    private function lang(string $key): string
    {
        return (new \admin_plugin_acl())->getLang($key);
    }

    /**
     * The radio buttons for one permission, as makeCheckboxes() prints them.
     *
     * @param int[] $disabled
     */
    private function boxes(string $name, int $checked, array $disabled = []): string
    {
        $html = '';
        $labels = [0 => 'acl_perm0', 1 => 'acl_perm1', 2 => 'acl_perm2', 4 => 'acl_perm4', 8 => 'acl_perm8',
            16 => 'acl_perm16'];
        foreach ($labels as $value => $key) {
            $off = in_array($value, $disabled, true);
            $html .= '<label for="pboxN"' . ($off ? ' class="disabled"' : '') . '>'
                . '<input type="radio" id="pboxN" name="' . $name . '" value="' . $value . '"'
                . ($value === $checked ? ' checked="checked"' : '') . ($off ? ' disabled="disabled"' : '') . ' />'
                . '&#160;' . $this->lang($key) . '</label>';
        }
        return $html;
    }

    public function testDetailForAUserOnAPage(): void
    {
        global $lang;
        $html = $this->html(['acl_t' => '__u__', 'acl_w' => 'jane']);
        $sectok = getSecurityToken();

        $this->assertStringContainsString(
            '<div id="acl__detail"><form action="' . wl() . '" method="post" accept-charset="utf-8"><div class="no">'
            . '<div id="acl__user">' . $this->lang('acl_perms') . ' <select name="acl_t" class="edit">'
            . '  <option value="__g__" class="aclgroup">' . $this->lang('acl_group') . '</option>'
            . '  <option value="__u__"  class="acluser">' . $this->lang('acl_user') . '</option>'
            . '  <optgroup label="&#160;">  <option value="@ALL" class="aclgroup">@ALL</option>'
            . '  <option value="@user" class="aclgroup">@user</option>  <option value="boss" class="acluser">'
            . 'boss</option>'
            . '  </optgroup>  <optgroup label="&#160;">  <option value="@editors" class="aclgroup">@editors</option>'
            . '  <option value="jane" class="acluser" selected="selected">jane</option>'
            . '  <option value="john.doe" class="acluser">john.doe</option>  </optgroup></select>'
            . '<input type="text" name="acl_w" class="edit" value="" /><button type="submit">'
            . $this->lang('btn_select') . '</button></div>'
            . '<div id="acl__info"><p>'
            . sprintf($this->lang('p_user_id'), 'jane', 'wiki:syntax', $this->lang('acl_perm1') . ', '
            . $this->lang('acl_perm2')) . '</p>'
            . '<fieldset><legend>' . $this->lang('acl_mod') . '</legend>' . $this->boxes('acl', 2, [4, 8, 16])
            . '<button type="submit" name="cmd[save]">' . $lang['btn_update'] . '</button>'
            . '<button type="submit" name="cmd[del]">' . $lang['btn_delete'] . '</button></fieldset></div>'
            . '<input type="hidden" name="ns" value="" /><input type="hidden" name="id" value="wiki:syntax" />'
            . '<input type="hidden" name="do" value="admin" /><input type="hidden" name="page" value="acl" />'
            . '<input type="hidden" name="sectok" value="' . $sectok . '" /></div></form></div>',
            $html
        );
    }

    public function testDetailForANewGroupInANamespace(): void
    {
        global $lang;
        $html = $this->html(['ns' => 'wiki', 'acl_t' => '__g__', 'acl_w' => 'newgroup']);

        $this->assertStringContainsString(
            '<input type="text" name="acl_w" class="edit" value="newgroup" /><button type="submit">'
                . $this->lang('btn_select') . '</button></div>'
            . '<div id="acl__info"><p>'
            . sprintf($this->lang('p_group_ns'), 'newgroup', 'wiki', $this->lang('acl_perm1')) . '</p>'
            . '<p>' . $this->lang('p_inherited') . '</p>'
            . '<fieldset><legend>' . $this->lang('acl_new') . '</legend>' . $this->boxes('acl', -1)
            . '<button type="submit" name="cmd[save]">' . $lang['btn_save'] . '</button></fieldset></div>'
            . '<input type="hidden" name="ns" value="wiki" /><input type="hidden" name="id" value="wiki:syntax" />',
            $html
        );
    }

    public function testRulesTable(): void
    {
        global $lang;
        $html = $this->html(['acl_t' => '__u__', 'acl_w' => 'jane']);
        $sectok = getSecurityToken();
        $row = fn(string $where, string $class, string $who, string $whoClass, int $perm, array $disabled = []) =>
            '<tr><td><span class="' . $class . '">' . $where . '</span></td><td><span class="' . $whoClass . '">'
                . $who . '</span></td>'
            . '<td>' . $this->boxes("acl[$where][$who]", $perm, $disabled) . '</td>'
            . '<td class="check"><input type="checkbox" name="del[' . $where . '][]" value="' . $who . '" /></td></tr>';

        $this->assertStringContainsString(
            '<div class="clearer"></div><h2>' . $this->lang('current') . '</h2><div class="level2">'
            . '<form action="' . wl() . '" method="post" accept-charset="utf-8"><div class="no">'
            . '<input type="hidden" name="id" value="wiki:syntax" /><input type="hidden" name="acl_w" value="jane" />'
            . '<input type="hidden" name="do" value="admin" /><input type="hidden" name="page" value="acl" />'
            . '<input type="hidden" name="sectok" value="' . $sectok . '" />'
            . '<div class="table"><table class="inline"><tr><th>' . $this->lang('where') . '</th><th>'
            . $this->lang('who') . '</th>'
            . '<th>' . $this->lang('perm') . '<sup><a id="fnt__1" class="fn_top" href="#fn__1">1)</a></sup></th>'
            . '<th>' . $lang['btn_delete'] . '</th></tr>'
            . $row('*', 'aclns', '@ALL', 'aclgroup', 1)
            . $row('*', 'aclns', '@user', 'aclgroup', 8)
            . $row('start', 'aclpage', 'john.doe', 'acluser', 1, [4, 8, 16])
            . $row('wiki:*', 'aclns', '@editors', 'aclgroup', 16)
            . $row('wiki:syntax', 'aclpage', 'jane', 'acluser', 2, [4, 8, 16])
            . '<tr><th class="action" colspan="4"><button type="submit" name="cmd[update]">' . $lang['btn_update']
            . '</button></th></tr>'
            . '</table></div></div></form></div>'
            . '<div class="footnotes"><div class="fn"><sup><a id="fn__1" class="fn_bot" href="#fnt__1">1)</a></sup>'
            . '<div class="content">' . $this->lang('p_include') . '</div></div></div></div>',
            $html
        );
    }

    public function testRulesTableKeepsTheNamespace(): void
    {
        $html = $this->html(['ns' => 'wiki', 'acl_t' => '__g__', 'acl_w' => 'newgroup']);
        $this->assertStringContainsString(
            '<form action="' . wl() . '" method="post" accept-charset="utf-8"><div class="no">'
            . '<input type="hidden" name="ns" value="wiki" /><input type="hidden" name="acl_w" value="@newgroup" />',
            $html
        );
    }

    public function testExplorerTree(): void
    {
        $html = $this->html(['acl_t' => '__u__', 'acl_w' => 'jane']);
        $sectok = getSecurityToken();
        $link = static fn(array $params) => wl('', ['do' => 'admin', 'page' => 'acl', 'acl_w' => 'jane', ...$params,
            'sectok' => $sectok]);

        $this->assertStringStartsWith(
            '<div id="acl_manager"><h1>' . $this->lang('admin_acl') . '</h1><div class="level1"><div id="acl__tree">'
                . "\n"
            . '<ul class="acl">' . "\n"
            . '<li class="level0 open"><div class="li"><img src="' . DOKU_BASE . 'lib/images/minus.gif" alt="−" />'
            . '<a href="' . $link(['ns' => '*']) . '" class="idx_dir">[root]</a></div>' . "\n"
            . '<ul class="acl">' . "\n"
            . '<li class="level1 closed"><div class="li"><img src="' . DOKU_BASE . 'lib/images/plus.gif" alt="+" />'
            . '<a href="' . $link(['ns' => 'int']) . '" class="idx_dir">int</a></div></li>' . "\n"
            . '<li class="level1 open"><div class="li"><img src="' . DOKU_BASE . 'lib/images/minus.gif" alt="−" />'
            . '<a href="' . $link(['ns' => 'wiki']) . '" class="idx_dir">wiki</a></div>' . "\n"
            . '<ul class="acl">' . "\n"
            . '<li class="level2 open"><div class="li"><a href="' . $link(['id' => 'wiki:dokuwiki', 'ns' => ''])
            . '" class="wikilink1">dokuwiki</a></div></li>' . "\n"
            . '<li class="level2 open"><div class="li"><a href="' . $link(['id' => 'wiki:syntax', 'ns' => ''])
            . '" class="wikilink1 cur">syntax</a></div></li>' . "\n"
            . '</ul>' . "\n" . '</li>' . "\n",
            $html
        );
    }

    public function testExplorerMarksTheCurrentNamespace(): void
    {
        $html = $this->html(['ns' => 'wiki']);
        $this->assertStringContainsString('&amp;ns=wiki&amp;sectok=' . getSecurityToken()
            . '" class="idx_dir cur">wiki</a>', $html);
        $this->assertStringContainsString('class="wikilink1">syntax</a>', $html);
    }
}
