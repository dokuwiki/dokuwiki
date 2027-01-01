<?php

/**
 * @license    GPL 2 (http://www.gnu.org/licenses/gpl.html)
 *
 * @author snake <admin@viasnake.com>
 * @author HokkaidoPerson <dosankomali@yahoo.co.jp>
 * @author Hideaki SAWADA <chuno@live.jp>
 * @author PzF_X <jp_minecraft@yahoo.co.jp>
 * @author Satoshi Sahara <sahara.satoshi@gmail.com>
 * @author Ikuo Obataya <i.obataya@gmail.com>
 */
$lang['menu']                  = '拡張機能管理';
$lang['tab_plugins']           = 'インストール済プラグイン';
$lang['tab_templates']         = 'インストール済テンプレート';
$lang['tab_search']            = '検索とインストール';
$lang['tab_install']           = '手動インストール';
$lang['notimplemented']        = 'この機能は未実装です。';
$lang['pluginlistsaveerror']   = 'プラグイン一覧の保存中にエラーが発生しました。';
$lang['unknownauthor']         = '作者不明';
$lang['unknownversion']        = 'バージョン不明';
$lang['btn_info']              = '詳細情報を表示する';
$lang['btn_update']            = '更新';
$lang['btn_uninstall']         = 'アンインストール';
$lang['btn_enable']            = '有効化';
$lang['btn_disable']           = '無効化';
$lang['btn_install']           = 'インストール';
$lang['btn_reinstall']         = '再インストール';
$lang['js']['reallydel']       = 'この拡張機能を本当にアンインストールしますか？';
$lang['js']['display_viewoptions'] = '表示オプション： ';
$lang['js']['display_enabled'] = '有効';
$lang['js']['display_disabled'] = '無効';
$lang['js']['display_updatable'] = '更新可能';
$lang['js']['close']           = 'クリックして閉じる';
$lang['js']['filter']          = '更新可能な拡張機能のみ表示';
$lang['search_for']            = '拡張機能の検索：';
$lang['search']                = '検索';
$lang['extensionby']           = '<strong>%s</strong> 作者： %s';
$lang['screenshot']            = '%s のスクリーンショット';
$lang['popularity']            = '利用状況：%s%%';
$lang['homepage_link']         = '解説';
$lang['bugs_features']         = 'バグ';
$lang['tags']                  = 'タグ：';
$lang['author_hint']           = 'この作者で拡張機能を検索';
$lang['installed']             = 'インストール済：';
$lang['downloadurl']           = 'ダウンロード URL：';
$lang['repository']            = 'リポジトリ：';
$lang['unknown']               = '<em>不明</em>';
$lang['installed_version']     = 'インストール済バージョン：';
$lang['install_date']          = '最終更新日：';
$lang['available_version']     = '利用可能バージョン：';
$lang['compatible']            = '互換性のあるバージョン：';
$lang['depends']               = '必須プラグイン：';
$lang['similar']               = '類似しているプラグイン：';
$lang['conflicts']             = '競合するプラグイン：';
$lang['donate']                = '気に入りましたか？';
$lang['donate_action']         = '寄付先はこちら';
$lang['repo_retry']            = '再実行';
$lang['provides']              = '機能：';
$lang['status']                = '状態：';
$lang['status_installed']      = 'インストール済';
$lang['status_not_installed']  = '未インストール';
$lang['status_protected']      = '保護されています';
$lang['status_enabled']        = '有効';
$lang['status_disabled']       = '無効';
$lang['status_unmodifiable']   = '編集不可';
$lang['status_plugin']         = 'プラグイン';
$lang['status_template']       = 'テンプレート';
$lang['status_bundled']        = '同梱';
$lang['msg_enabled']           = '%s プラグインを有効化しました。';
$lang['msg_disabled']          = '%s プラグインを無効化しました。';
$lang['msg_delete_success']    = '拡張機能 %s をアンインストールしました。';
$lang['msg_delete_failed']     = '拡張機能 %s のアンインストールに失敗しました。';
$lang['msg_install_success']   = '拡張機能 %s をインストールしました';
$lang['msg_update_success']    = '拡張機能 %s を更新しました';
$lang['msg_upload_failed']     = 'ファイルのアップロードに失敗しました。';
$lang['msg_nooverwrite']       = '拡張機能 %s は既に存在するため上書きされません。上書きするには、上書きオプションにチェックを入れて下さい。';
$lang['missing_dependency']    = '依存関係が欠落または無効： %s';
$lang['found_conflict']        = 'この拡張機能は、インストール済みの以下の拡張機能と競合するとマークされています: %s';
$lang['security_issue']        = 'セキュリティ上の問題： %s';
$lang['security_warning']      = 'セキュリティ警告： %s';
$lang['update_message']        = '更新メッセージ: %s';
$lang['wrong_folder']          = 'プラグインは正しくインストールされませんでした： プラグインのディレクトリを "%s" から "%s" へ変更して下さい。';
$lang['url_change']            = 'URL が変更されました： 最後にダウンロードした後、ダウンロード URL が変更されました。拡張機能のアップデート前に新 URL が正しいかを確認して下さい。
新：%s
旧：%s';
$lang['error_badurl']          = 'URLはhttpかhttpsで始まる必要があります。';
$lang['error_dircreate']       = 'ダウンロード用の一時フォルダが作成できません。';
$lang['error_download']        = 'ファイルをダウンロードできません：%s';
$lang['error_decompress']      = 'ダウンロードしたファイルを解凍できません。ダウンロードに失敗した結果こうなったのであれば、再度試して下さい。圧縮形式が不明の場合は、手動でダウンロード・インストールしてください。';
$lang['error_findfolder']      = '拡張機能ディレクトリを認識できません。手動でダウンロード・インストールしてください。';
$lang['error_copy']            = '<em>%s</em> ディレクトリのファイルをインストールしようとした時、ファイルコピーエラーが発生しました。ディスクの空き容量が不足しているかもしれませんし、ファイルのアクセス権が正しくないかもしれません。今回の操作の結果、プラグインが一部分インストールされ、wiki が不安定になるかもしれません。';
$lang['error_copy_read']       = 'ディレクトリ %s を読み込めませんでした';
$lang['error_copy_mkdir']      = 'ディレクトリ %s を作成できませんでした';
$lang['error_copy_copy']       = '%s を %s にコピーできませんでした';
$lang['error_archive_read']    = 'アーカイブ %s を読み込み用に開けませんでした';
$lang['error_archive_extract'] = 'アーカイブ %s を展開できませんでした: %s';
$lang['error_uninstall_protected'] = '拡張機能 %s は保護されているためアンインストールできません';
$lang['error_uninstall_dependants'] = '拡張機能 %s は %s から必要とされているためアンインストールできません';
$lang['error_disable_protected'] = '拡張機能 %s は保護されているため無効化できません';
$lang['error_disable_dependants'] = '拡張機能 %s は %s から必要とされているため無効化できません';
$lang['error_nourl']           = '拡張機能 %s のダウンロードURLが見つかりませんでした';
$lang['error_notinstalled']    = '拡張機能 %s はインストールされていません';
$lang['error_alreadyenabled']  = '拡張機能 %s はすでに有効化されています';
$lang['error_alreadydisabled'] = '拡張機能 %s はすでに無効化されています';
$lang['error_minphp']          = '拡張機能 %s には PHP %s 以上が必要ですが、この Wiki は PHP %s で動作しています';
$lang['error_maxphp']          = '拡張機能 %s は PHP %s までしかサポートしていませんが、この Wiki は PHP %s で動作しています';
$lang['noperms']               = '拡張機能ディレクトリが書き込み不可です。';
$lang['notplperms']            = 'テンプレートディレクトリが書き込み不可です。';
$lang['nopluginperms']         = 'プラグインディレクトリが書き込み不可です。';
$lang['git']                   = 'この拡張機能は Git 経由でインストールされており、ここで更新すべきでないかもしれません。';
$lang['auth']                  = 'この認証プラグインは設定管理画面で有効化されていません。この画面で無効化する事もご検討頂けます。';
$lang['install_url']           = 'URL からインストール：';
$lang['install_upload']        = '拡張機能をアップロード：';
$lang['repo_badresponse']      = 'プラグインリポジトリから無効な応答が返されました。';
$lang['repo_error']            = 'プラグインのリポジトリに接続できません。サーバーが www.dokuwiki.org に接続できることやプロキシの設定を確認して下さい。';
$lang['nossl']                 = 'お使いのPHP機能がSSLをサポートしていないため、拡張機能のダウンロードが正常に動作しません。';
$lang['popularity_high']       = 'これは最も人気のある拡張機能の1つです';
$lang['popularity_medium']     = 'この拡張機能はかなり人気があります';
$lang['popularity_low']        = 'この拡張機能は一定の注目を集めています';
$lang['details']               = '詳細';
