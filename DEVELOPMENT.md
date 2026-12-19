# Development with Docker

You only need Docker with Compose v2 on the host.

## Dev wiki

```sh
docker compose up --detach                   # http://localhost:8080, testuser / testpass
docker compose logs --follow php             # logs, PHP errors
docker compose exec php php bin/indexer.php  # CLI tools from bin/
docker compose down
```

- Sources and `data/` are mounted from the repo. The server runs as the owner of `data/`.
- If `conf/local.php` is missing, it is copied together with the users and ACL from `_test/conf`.
  Existing files are never overwritten. Use `DOKUWIKI_AUTOSETUP=0` to go through `install.php` instead.
- `docker/php/router.php` stands in for `.htaccess` and returns 404 for `data/`, `conf/`, `inc/`, `bin/`, `vendor/` and dotfiles.

**Caveat:** `_test/conf/local.php` sets `savedir` to `DOKU_TMP_DATA`. In the container,
`docker/php/prepend.php` defines that constant (but not for PHPUnit). Outside Docker such a
`conf/local.php` does not work, so use your own there.

## PHPUnit

```sh
docker compose exec php composer --working-dir=_test install  # once
docker compose exec php composer --working-dir=_test test     # everything (~2.5 min)
docker compose exec php composer --working-dir=_test test -- --filter media_upload_test
docker compose exec php composer --working-dir=_test test -- tests/Remote/ApiCoreTest.php   # path from _test/
docker compose exec php composer --working-dir=_test test -- --testsuite "Plugin Tests"
docker compose exec php composer --working-dir=_test coverage         # line coverage (PCOV), HTML in _test/coverage/
docker compose exec php composer --working-dir=_test coverage-clover  # -> _test/coverage/clover.xml
docker compose exec php composer --working-dir=_test check    # phpcs (autofix: rector + phpcbf)
docker compose exec php composer --working-dir=_test check-baseline  # regenerate _test/phpcs.baseline.xml
docker compose exec php composer --working-dir=_test phpstan  # PHPStan, config _test/phpstan.neon.dist + baseline
docker compose exec php composer --working-dir=_test infection -- /var/www/dokuwiki/lib/plugins/acl/  # mutation testing (only code in classes), report in _test/infection/
```

Local PHPStan overrides go to the gitignored `_test/phpstan.neon` (`includes: [phpstan.neon.dist]`, e.g. `parameters: parallel: maximumNumberOfProcesses: 4`).

The `authpdo` MySQL/PostgreSQL tests are skipped (no database). `general_html_test` is skipped when the W3C validator rate-limits.

## E2E (Playwright, `tests/e2e/specs/`)

```sh
docker compose --profile e2e run --rm e2e                      # all
docker compose --profile e2e run --rm e2e --grep "start page"  # by test title
docker compose --profile e2e run --rm e2e specs/smoke.spec.ts  # one file
docker compose --profile e2e down                              # throw away wiki-e2e
docker compose --profile e2e run --rm --no-deps --publish 9323:9323 --entrypoint npx e2e \
    playwright show-report --host 0.0.0.0                      # report + traces on :9323
```

- Tests run against `wiki-e2e`. Its `data/` and `conf/` are in tmpfs and get filled like the PHPUnit
  bootstrap fills them (conf defaults + `_test/conf`, `_test/data`). Data lasts until `down`, so use unique page names.
- When a test fails, its trace, screenshot and video land in `tests/e2e/test-results/`.
- Keep the `@playwright/test` version in `package.json` equal to the image tag in `docker-compose.yml`.

### External extensions (plugins and templates)

[Extensions](https://www.dokuwiki.org/extensions) is DokuWiki's name for plugins and templates together.

Two sets, each pinned in `tests/extensions/<set>.txt`: `used` (the plugins and templates we use) and `popular`
(popular, maintained plugins we don't use). Each runs in its own `wiki-e2e`.

```sh
docker compose --profile extensions run --rm extensions-install                 # both sets (or name one: used, popular)
DOKUWIKI_EXTENSIONS=used docker compose --profile e2e run --rm e2e              # wiki-e2e with one set
docker compose run --rm --no-deps --volume /path/to/data/pages:/pages:ro --entrypoint php php \
    tests/extensions/usage.php /pages                         # which plugin syntax a wiki uses (counts only)
```

- They go to the `extensions` volume (or `EXTENSIONS_DIR` in `.env`, outside the repo), so phpcs, PHPStan and the dev wiki never see them.
- `wiki-e2e` has `lib/plugins` and `lib/tpl` in tmpfs too, seeded from the repo plus the set, and gets the set's example
  pages from `tests/extensions/data/<set>` and conf from `tests/extensions/conf`. `specs/extensions/` tests each plugin on
  its page and fails on errors in `data/log` that point into it. A plugin marked `broken` is expected to fail.
- With `used` every test runs once per template (Playwright projects `dokuwiki`, `bootstrap3`, `white`, picked by the
  `X-E2E-Template` header; `--project white` for one); `templates.spec.ts` and `deeper.spec.ts` need it too.
- In CI the workflow `extensions.yml` runs one job per set, nightly and on demand (with an optional `--grep`).

## JS and TS (oxlint, oxfmt)

```sh
docker compose --profile lint run --rm lint                                    # oxlint + oxfmt --check
docker compose --profile lint run --rm lint oxfmt 'lib/**/*.js' 'tests/e2e/**/*.ts'  # format
```

- Config in `.oxlintrc.json` and `.oxfmtrc.json`, versions in `tests/e2e/package.json`. Third-party scripts are ignored.

## PHP version, Xdebug, Mail

```sh
PHP_VERSION=8.5 docker compose up --detach --build  # default 8.4, supported 8.3+
XDEBUG_MODE=debug docker compose up --detach        # Xdebug, trigger XDEBUG_TRIGGER=1
docker compose exec --env XDEBUG_MODE=debug --env XDEBUG_TRIGGER=1 php composer --working-dir=_test test -- --filter ...
docker compose --profile mail up --detach           # Mailpit on http://localhost:8025
```

- PhpStorm: add a server named `dokuwiki` (localhost:8080), map the project root to
  `/var/www/dokuwiki` and listen on port 9003. Xdebug connects to `XDEBUG_CLIENT_HOST`
  (default `host.docker.internal`).
- On new PHP releases the build skips Xdebug and pcov if they don't compile (8.6 as of December 2026).
- Set variables in the shell or in `.env`: `PHP_VERSION`, `DOKUWIKI_PORT` (8080), `MAILPIT_PORT` (8025),
  `XDEBUG_MODE`, `XDEBUG_CLIENT_HOST`, `DOKUWIKI_AUTOSETUP`.
