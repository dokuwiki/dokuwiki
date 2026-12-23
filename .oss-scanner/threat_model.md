# Threat model

DokuWiki is a wiki written in PHP. It stores pages, media files, users and settings in plain files and uses no
database. Many installations are public on the internet.

SECURITY.md in the repository root defines the vulnerabilities that qualify. This file adds the details that a scan
needs.

## Untrusted input

The web frontend is the main attack surface. Only the server operator can run the command line scripts in `bin/`, so
their arguments are trusted.

- HTTP requests to `doku.php`, `feed.php` and the scripts in `lib/exe/`: parameters, cookies, headers and uploads
- Wiki syntax in pages, which other users see as rendered HTML
- Media files, their names and their metadata, for example EXIF data and SVG content
- Calls to the remote API through `lib/exe/xmlrpc.php` and `lib/exe/jsonrpc.php`
- Data from other servers: RSS feeds in pages, external images and the extension repository

## Roles

| Role | Trust |
| --- | --- |
| Anonymous visitor | Untrusted |
| Logged-in user | Untrusted beyond the permissions that the access control list (ACL) gives |
| Manager | Trusted with content in the revert plugin, but not with settings, users or code |
| Administrator (superuser) | Fully trusted. An administrator can run code by design. |
| Server operator | Fully trusted, including all files in `conf/` |

The ACL permissions are none (0), read (1), edit (2), create (4), upload (8) and delete (16). Each level includes the
lower levels. Media permissions depend on the namespace of the file.

## Important components

1. ACL checks in `inc/auth.php`, `inc/Action/`, `inc/Ajax.php`, `inc/media.php`, `inc/Remote/`, `feed.php`, the
   search and `lib/exe/`. All entry points must apply the same permissions to the same page or file. The target of an
   operation must be checked, not only the current namespace.
2. Login, sessions, cookies, API tokens, password reset and registration in `inc/auth.php`, `inc/JWT.php` and
   `lib/plugins/auth*`.
3. Escaping of page content, user names, file names and metadata in `inc/parser/`, `inc/Ui/`, `inc/Form/`,
   `inc/template.php`, `lib/tpl/dokuwiki/`, `lib/scripts/` and the bundled plugins.
4. File handling: page and media names in `inc/pageutils.php`, uploads and type checks in `inc/media.php`, delivery in
   `lib/exe/fetch.php`.
5. Changes without a valid security token (CSRF).
6. The setting `disableactions`. A disabled action must not be available through any entry point.

## Out of scope

- All items in the section "Non-qualifying vulnerabilities" of SECURITY.md. These include denial of service, SSRF,
  insecure server configuration and attacks that need administrator access.
- Plugins and templates that are not in the repository.
- `vendor/`, unless DokuWiki passes untrusted input to the vulnerable code. State the library in the report, because
  the fix belongs in its own repository.
- `_test/`, `.github/`, `.oss-scanner/` and `lib/plugins/testing/`. They are not part of a release.
- `install.php` on a wiki that is already installed, unless the installer can change this wiki.

## Test environment

Start the web server with `apache2ctl start`. The wiki is at `http://127.0.0.1/doku.php`. The code is in `/src`, and
PHP changes are active at the next request. Run commands that write files as the web server user, for example
`runuser -u www-data -- php bin/indexer.php`.

| User | Password | Groups | Role |
| --- | --- | --- | --- |
| admin | admin-password | admin, user | Administrator |
| manager | manager-password | manager, user | Manager |
| staff | staff-password | staff, user | User with access to the namespace `private` |
| editor | editor-password | user | Normal user |

Anonymous visitors can read. Logged-in users can read, edit, create and upload. Only the group `staff` and
administrators have access to the namespace `private`. The rules are in `conf/acl.auth.php`.

The configuration in `conf/local.php` differs from the defaults in `conf/dokuwiki.php`. The ACL, the remote API and
subscriptions are on. The remote API is off by default. Registration is open. The installer offers this as an option.

ImageMagick is installed, but DokuWiki uses the GD extension by default. The official Docker image sets `im_convert` to
`/usr/bin/convert`, so findings with this setting are in scope. There is no LDAP server for `authldap` and `authad`.

DokuWiki appends outgoing mail to `/var/log/dokuwiki-mail.log`. Errors are in `/var/log/apache2/dokuwiki-error.log`
and `data/log/error/`.

Run the tests with
`cd /src/_test && runuser -u www-data -- vendor/bin/phpunit --exclude-group internet,flaky`. The excluded tests need
internet access or depend on timing.

## Severity

Rate the realistic impact on a wiki with ACLs. Reduce the severity when an attack needs an unusual configuration.

- **Critical**: An anonymous visitor can run code on the server, log in as another user or get administrator rights.
- **High**: A logged-in user can run code or get administrator rights. An anonymous visitor can read or change
  restricted content. A disabled action is available.
- **Medium**: Stored or reflected XSS. A logged-in user can read or change content in namespaces without the necessary
  permission, or can delete or change other accounts.
- **Low**: CSRF with limited effect. Information leaks with little value. Attacks that need an unusual configuration, a
  compromised extension repository or unlikely actions of the victim.

Behavior without a realistic attack is a bug or hardening. Do not report it as a vulnerability.
