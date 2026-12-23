<?php

/**
 * @license    GPL 2 (http://www.gnu.org/licenses/gpl.html)
 *
 * @author Tommi Nieminen <translator@legisign.org>
 * @author Otto Vainio <otto@valjakko.net>
 */
$lang['account_suffix']        = 'Tilin pääte, esim. <code>@oma.verkkoalue.fi</code>';
$lang['base_dn']               = 'Pohja-DN, esim. <code>DC=oma,DC=verkkoalue,DC=fi</code>';
$lang['admin_username']        = 'Active Directory -käyttäjä, jolla on oikeus päästä toisten käyttäjien tietoihin. Valinnainen, mutta tarvitaan joihinkin toimenpiteisiin kuten tilausviestien lähettämiseen.';
$lang['admin_password']        = 'Yllä olevan käyttäjän salasana.';
$lang['sso']                   = 'Käytetäänkö kertakirjautumiseen Kerberosta vai NTLM:ää?';
$lang['sso_charset']           = 'Merkistö, jolla verkkopalvelin välittää Kerberos- tai NTLM-käyttäjätunnuksen. Jätä tyhjäksi UTF-8:lle tai latin-1:lle. iconv-laajennus vaatii tämän.';
$lang['real_primarygroup']     = 'Tulisiko selvittää oikea ensisijainen ryhmä ”Domain Users” -ryhmän olettamisen sijaan (hitaampaa).';
$lang['use_ssl']               = 'Käytetäänkö SSL-yhteyttä? Jos valitaan, älä ota alta käyttöön TLS:ää.';
$lang['use_tls']               = 'Käytetäänkö TLS-yhteyttä? Jos valitaan, älä ota yltä käyttöön SSL:ää.';
$lang['debug']                 = 'Näytä lisää debug-koodia virheistä?';
$lang['expirywarn']            = 'Montako päivää etukäteen varoitetaan salasanan vanhenemissta. 0 poistaa.';
$lang['additional']            = 'Pilkuin erotettu luettelo käyttäjätiedolle noudettavista AD-lisämääritteistä. Jotkin liitännäiset käyttävät tätä.';
$lang['update_name']           = 'Sallitaanko käyttäjien päivittää AD-näyttönimensä?';
$lang['update_mail']           = 'Sallitaanko käyttäjien päivittää sähköpostiosoitteensa?';
$lang['update_pass']           = 'Sallitaanko käyttäjien päivittää salasanansa? Vaatii yltä SSL:ää tai TLS:ää.';
$lang['recursive_groups']      = 'Selvitä sisäkkäiset ryhmät jäsentensä suhteen (hitaampaa).';
