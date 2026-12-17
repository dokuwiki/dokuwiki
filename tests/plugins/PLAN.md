# Regression tests for plugins and templates: plan

As of 2026-12-17. Of the 41 plugins we use, 10 are bundled and 31 are external. None of the external ones needs a database and all pass `php -l` on PHP 8.4. External plugins get pinned to a commit and installed into a Docker volume outside the repo. In the nightly and manual runs, every plugin gets a smoke E2E test. Deeper tests cover move, include, tag and discussion. The templates dokuwiki, Bootstrap3 and white are tested the same way.

## Plugin list

`tests/plugins/plugins.txt` is a plain line-based text file that both the shell (`while read`) and Playwright can read without extra dependencies. Columns: name (= directory in `lib/plugins`), repo, full commit SHA and status. A tag, where one exists, goes only into a comment: 7 of 31 plugins have no tags, nspages does not use them for releases and `todo` only has the moving tag `latest`.

```
# name      repo                                             commit (full SHA)    status
include     https://github.com/dokufreaks/plugin-include     0d9939dd70…          ok          # 2026-11-19
tag         https://github.com/dokufreaks/plugin-tag         6c862059cc…          ok          # 2023-10-17
dir         https://github.com/lupo49/dokuwiki-plugin-dir    340f617ddf…          broken      # #123: strftime
```

- Bundled plugins are not in the file because they live in the repo. The smoke tests cover them too.
- Versions are bumped deliberately: `tests/plugins/bump` prints each plugin's new HEAD and changelog, and a bump is its own commit.
- `status` is `ok`, `broken` with a link to an issue, or `skip` (see CI and known broken).

## External plugins

All are GPL-2 and none uses sqlite or PDO. 24 of 31 extend the legacy `DokuWiki_*_Plugin` classes, so the legacy adapter must keep them. Data comes from the [plugin repository API](https://www.dokuwiki.org/lib/plugins/pluginrepo/api.php) and from clones of the repositories.

| Plugin | Repo | Pin (commit, tag) | Last commit | Own tests | Notes |
| --- | --- | --- | --- | --- | --- |
| addnewpage | [dregad/dokuwiki-plugin-addnewpage](https://github.com/dregad/dokuwiki-plugin-addnewpage) | b28746fe09, 2026-11-21 | 2026-11-21 | no | `strftime` (deprecated since PHP 8.1) |
| blockquote | [dokufreaks/plugin-blockquote](https://github.com/dokufreaks/plugin-blockquote) | 6f344fda24, v2016-04-03 | 2026-09-11 | no | |
| box | [Chris--S/dokuwiki-plugin-box](https://github.com/Chris--S/dokuwiki-plugin-box) | 8002d06f9a, no tag | 2025-06-26 | no | |
| cloud | [dokufreaks/plugin-cloud](https://github.com/dokufreaks/plugin-cloud) | 6829ca053b, 2023-02-11 | 2026-06-04 | no | |
| columns | [dwp-forge/columns](https://github.com/dwp-forge/columns) | 291ba82bc4, v.2023-06-16 | 2023-06-18 | no | |
| copy2clipboard | [schplurtz/dokuwiki-plugin-copy2clipboard](https://github.com/schplurtz/dokuwiki-plugin-copy2clipboard) | dd3954092f, no tag | 2026-09-16 | no | JS only |
| dir | [lupo49/dokuwiki-plugin-dir](https://github.com/lupo49/dokuwiki-plugin-dir) | 340f617ddf, no tag | 2017-05-18 | no | unmaintained since 2017, partly broken; we take it over (see below); `strftime`, needs pagelist |
| discussion | [dokufreaks/plugin-discussion](https://github.com/dokufreaks/plugin-discussion) | 576d61eb37, 2025-07-04 | 2026-06-03 | no | `strftime`, needs pagelist |
| dropfiles | [cosmocode/dokuwiki-plugin-dropfiles](https://github.com/cosmocode/dokuwiki-plugin-dropfiles) | 03855a5b6d, 2020-03-18 | 2020-07-23 | 1 | code unchanged since 2020; dokuwiki.org lists Mort as "unknown", checked by hand that it works (2026-12-17) |
| folded | [dokufreaks/plugin-folded](https://github.com/dokufreaks/plugin-folded) | d61f21a711, 2023-07-22 | 2026-06-03 | no | |
| gallery | [splitbrain/dokuwiki-plugin-gallery](https://github.com/splitbrain/dokuwiki-plugin-gallery) | ddde5b9bd0, 2026-09-02 | 2026-09-03 | 3 | |
| include | [dokufreaks/plugin-include](https://github.com/dokufreaks/plugin-include) | 0d9939dd70, 2026-11-19 | 2026-11-19 | 7 | |
| loadskin | [selfthinker/dokuwiki-plugin-loadskin](https://github.com/selfthinker/dokuwiki-plugin-loadskin) | c977410506, v2017-01-15 | 2018-04-16 | no | unmaintained since 2018; will be bundled (see below) |
| mcp | [cosmocode/dokuwiki-plugin-mcp](https://github.com/cosmocode/dokuwiki-plugin-mcp) | c44faefa17, 2026-08-04 | 2026-08-05 | no | remote API only, tested over HTTP |
| move | [michitux/dokuwiki-plugin-move](https://github.com/michitux/dokuwiki-plugin-move) | 5316a90950, 2026-06-16 | 2026-08-05 | 12 | |
| navi | [cosmocode/navi](https://github.com/cosmocode/navi) | 81ec3b033f, 2023-02-15 | 2023-02-15 | 3 | listed as "Navigation Plugin" |
| note | [AnaelMobilia/dokuwiki-plugin-note](https://github.com/AnaelMobilia/dokuwiki-plugin-note) | f41cd6594f, no tag | 2024-04-15 | no | |
| nspages | [codeberg.org/gturri/nspages](https://codeberg.org/gturri/nspages) | 424574c6dc, no tag | 2026-11-29 | no | on Codeberg, not GitHub |
| orphanswanted | [lupo49/dokuwiki-plugin-orphanswanted](https://github.com/lupo49/dokuwiki-plugin-orphanswanted) | 54262becef, 2023-05-30 | 2023-05-30 | no | |
| pagehere | [cosmocode/dokuwiki-plugin-pagehere](https://github.com/cosmocode/dokuwiki-plugin-pagehere) | e7ba4b2e22, no tag | 2024-04-25 | no | |
| pagelist | [dokufreaks/plugin-pagelist](https://github.com/dokufreaks/plugin-pagelist) | 53f63e4842, 2023-08-27 | 2026-09-11 | no | dependency of dir, discussion, tag, tagfilter |
| s5 | [splitbrain/dokuwiki-plugin-s5](https://github.com/splitbrain/dokuwiki-plugin-s5) | 2e4ef7e2d9, 2026-03-08 | 2026-03-11 | no | `strftime` |
| searchindex | [splitbrain/dokuwiki-plugin-searchindex](https://github.com/splitbrain/dokuwiki-plugin-searchindex) | 7a8685e43b, 2026-11-10 | 2026-11-11 | no | admin page on top of the indexer |
| searchstats | [LMS235/dokuwiki-plugin-searchstats](https://github.com/LMS235/dokuwiki-plugin-searchstats) | 56b0bf87c2, 2026-12-11 | 2026-12-11 | 4 | |
| shortcutkey | [dryoo/dokuwiki-plugin-shortcutkey](https://github.com/dryoo/dokuwiki-plugin-shortcutkey) | 4d2e05ee7e, no tag | 2026-11-17 | no | JS only |
| svgembed | [restlessminded/dokuwiki-plugin-svgEmbed](https://github.com/restlessminded/dokuwiki-plugin-svgEmbed) | 7bf0054022, no tag | 2026-06-17 | no | |
| tag | [dokufreaks/plugin-tag](https://github.com/dokufreaks/plugin-tag) | 6c862059cc, 2023-10-17 | 2026-07-01 | 3 | needs pagelist |
| tagfilter | [lisps/tagfilter](https://github.com/lisps/tagfilter) | 2892cd25f1, 2020-02-21 | 2024-12-01 | 2 | needs pagelist and tag; `utf8_strtolower` |
| todo | [leibler/dokuwiki-plugin-todo](https://github.com/leibler/dokuwiki-plugin-todo) | 71f7c1d519, tag `latest` | 2026-09-07 | no | |
| upgrade | [splitbrain/dokuwiki-plugin-upgrade](https://github.com/splitbrain/dokuwiki-plugin-upgrade) | 49de7b2498, 2026-07-23 | 2026-12-17 | 2 | we fork it with an upstream/DWA switch (see below); until then only load the admin page, run nothing |
| wrap | [selfthinker/dokuwiki_plugin_wrap](https://github.com/selfthinker/dokuwiki_plugin_wrap) | 0fe74b4d40, v2026-06-02 | 2026-06-03 | 2 | |

## Installation

External plugins live in the named Docker volume `plugins-ext`, not in the repo tree. `_test/plugins-ext/` would not work: phpcs scans all of `_test` and PHPStan has `.` (= `_test`) in its `paths`, so both would see them.

1. A new service `plugins-install` (profile `plugins`) reads `plugins.txt` and for each line runs `git init`, `git fetch --depth 1 origin <sha>` and `git checkout FETCH_HEAD` into `/plugins-ext/<name>`. It skips a plugin whose commit is already there, so a repeated run takes seconds. Both GitHub and Codeberg support fetching by SHA.
2. `wiki-e2e` gets a tmpfs on `lib/plugins`, just like it already has for `data/` and `conf/`. The entrypoint copies the bundled plugins into it from a read-only mount of `./lib/plugins`, and with `DOKUWIKI_PLUGINS_EXT=1` also the contents of the volume.
3. The `php` service (dev wiki, PHPUnit, coverage, Infection, phpcs, PHPStan) stays as it is and never sees external plugins. Nothing appears in `lib/plugins` on the host, not even empty mount points.
4. For debugging, the volume can be replaced with a host path via `PLUGINS_EXT_DIR=/somewhere/outside/the/repo` in `.env`.

In CI the volume is replaced by a directory in `$RUNNER_TEMP`, cached by the hash of `plugins.txt`.

## Tests

**Smoke test for every plugin** (`tests/e2e/specs/plugins/smoke.spec.ts`, generated from `plugins.txt`, one test per plugin):

- A fixture `tests/plugins/pages/<name>.txt` with the plugin's syntax is saved as a page and rendered. The test checks for a selector the plugin produces (e.g. `div.wrap_info`) and that the syntax did not stay as raw text.
- Plugins with an admin component (discussion, loadskin, move, searchindex, searchstats, upgrade and the bundled ones) get a test that the admin page loads. Nothing is submitted for `upgrade`.
- Plugins without syntax (copy2clipboard, shortcutkey, dropfiles, mcp) are checked for their JS loading without console errors; `mcp` with one API call.
- After every test, `data/log/error` is checked (a shared volume on `data/log`). A line pointing into `lib/plugins/<name>/` fails the test. `data/log/deprecated` does not fail tests but goes into the report as a map of what the legacy adapter has to cover.

**Deeper E2E** for the four plugins that reach deepest into the core (metadata, indexer, locks, events):

| Plugin | Scenario |
| --- | --- |
| move | rename a page and a namespace, links in other pages get rewritten, history is kept |
| include | nested include, editing the included page invalidates the cache of the including page |
| tag + pagelist + tagfilter | tag a page, it appears in `{{topic>}}`, the filter shows and hides it |
| discussion | a logged-in user adds a comment, it shows up and stays after a reload |

**PHPUnit of plugins:** 10 plugins ship their own tests (most of them move with 12 and include with 7). The `plugins-phpunit` service is `php` with the same tmpfs on `lib/plugins` and runs `composer test` only on their `_test` directories. It is the cheapest and most telling part, so we start with it.

## CI and known broken

A new workflow `plugins.yml` runs nightly by cron (one hour after `ci.yml`, so they don't compete for runners) and manually via `workflow_dispatch` with an optional `plugins` input to run only selected ones. It does not run on push or in PRs. Two jobs: plugin PHPUnit and Playwright (smoke + deeper). The report, traces and a per-plugin summary of deprecated calls are uploaded as artifacts.

Known broken is the `status` column in `plugins.txt`:

- `broken #123` makes the plugin's Playwright tests run with `test.fail()`. The nightly run stays green, and once the plugin starts working the test turns into an "unexpected pass", so the marker can't be forgotten.
- The PHPUnit suite of a `broken` plugin is skipped.
- `skip` is for a plugin that is not installed at all (for example an unavailable source).
- The job summary prints an `ok` / `broken` / `skip` table to show how much debt we carry.

## Templates

Templates are tested the same way as plugins: the bundled `dokuwiki`, Bootstrap3 and white. Both external ones declare compatibility with Mort, are GPL-2 and pass `php -l` on PHP 8.4.

| Template | Repo | Pin (commit, tag) | Last commit | Own tests | Notes |
| --- | --- | --- | --- | --- | --- |
| bootstrap3 | [giterlizzi/dokuwiki-template-bootstrap3](https://github.com/giterlizzi/dokuwiki-template-bootstrap3) | 1870c6441d, v2026-10-28 | 2026-10-28 | 1 | about 12,500 lines of PHP; Bootstrap and icons are bundled, nothing from a CDN; has its own integration with plugins (tag, discussion and others) |
| white | [ipari/dokuwiki-template-white](https://github.com/ipari/dokuwiki-template-white) | 92aa842daa, v2026-07-21 | 2026-07-20 | no | about 2,000 lines of PHP |

- **List:** the same `plugins.txt` with a type in the first column (`plugin` / `template`), or a separate `templates.txt` next to it. Installation works the same way: a volume and a tmpfs on `lib/tpl` in `wiki-e2e`, invisible to the tools.
- **Switching:** a single `wiki-e2e` instance. In E2E mode the entrypoint adds a few lines to `conf/local.protected.php` (in tmpfs): a request with the header `X-E2E-Template` set to a whitelisted value sets `$conf['template']`. Each Playwright project (one per template) sends it via `extraHTTPHeaders`, so the tests run in parallel without restarts. No code is added to the wiki. The page render cache does not depend on the template and the CSS URL contains the template.
- **Template tests:** start page, login, edit and save, search, media manager, admin, TOC and sidebar. No JS console errors and no PHP warnings in the log.
- **Plugins × templates:** the plugin smoke tests run under all three templates, because Bootstrap3 in particular changes plugin output. Deeper E2E runs only under the default template.
- **PHPUnit:** the Bootstrap3 test runs in the `Template Tests` suite of the `plugins-phpunit` service.

## Estimate

About 5 days of work in total, split into four PRs, each useful on its own:

| Step | Effort |
| --- | --- |
| 1. `plugins.txt`, install service, tmpfs in `wiki-e2e`, plugin PHPUnit | 1 day |
| 2. Smoke spec + fixture pages, log checks, `plugins.yml`, known broken | 1.5 days |
| 3. Templates: header switch, template tests, plugin smoke under each template | 1 day |
| 4. Deeper E2E for move, include, tag, discussion | 1.5 days |

The nightly run should take 8 to 11 minutes: image build 2 min, install from cache under 10 s (about 1 min without cache), plugin PHPUnit 1 to 2 min, smoke and template tests under three templates 3 to 4 min, deeper E2E 1 to 2 min. These are estimates, not measurements.

## Bundling loadskin

loadskin will be bundled into the fork, which should take half a day to a day on its own branch from `main`. The license allows it: it is GPL-2 like DokuWiki, and the LED24 icons are free to use as long as the included `images/readme.txt` stays.

- Source: [selfthinker/dokuwiki-plugin-loadskin](https://github.com/selfthinker/dokuwiki-plugin-loadskin) at commit c977410506, about 450 lines of PHP.
- phpcs with our config: 142 issues, 124 fixable by `phpcbf`.
- PHPStan level 9: 88 errors, 31 of them calls to the deprecated `Doku_Form`. The forms get rewritten to `dokuwiki\Form\Form`.
- It joins the bundled-plugin exceptions in `.gitignore` and gets a PHPUnit test and a smoke E2E like the other bundled plugins.
- It then drops out of `plugins.txt` (external plugins).

## dir: bundle or reimplement

dir stays in the wiki, but in its current form it is partly broken. We take it over in the fork, either as a bundled plugin or as a new implementation. Until then it is in `plugins.txt` with status `broken`.

- Source: [lupo49/dokuwiki-plugin-dir](https://github.com/lupo49/dokuwiki-plugin-dir), commit 340f617ddf from 2017. GPL-2 only in the file headers, no LICENSE file.
- All code is in a single 1,378-line `syntax.php`. phpcs reports 580 issues (444 fixable by `phpcbf`), PHPStan level 9 reports 136 errors, and it uses `strftime`.
- It is based on pagelist and optionally loads other plugins' helpers via `plugin_load`.
- Recommendation: reimplement. Given its size and the state of the code, a new implementation on today's API is cheaper than a cleanup. First write down the syntax and options we actually use in the wiki and cover them with tests, which then verify the new implementation too.

## Fork of the upgrade plugin

upgrade will be forked and will be able to switch between the upstream (DokuWiki) and DWA channels. Until the fork exists, only loading its admin page is tested.

- Source: [splitbrain/dokuwiki-plugin-upgrade](https://github.com/splitbrain/dokuwiki-plugin-upgrade), commit 49de7b2498, 846 lines of PHP, GPL-2, its own tests and a CI workflow with a full upgrade.
- Its sources are hardcoded in the constructor of `helper.php`: the tarball and `VERSION` from `splitbrain/dokuwiki` branch `stable`, and the self-version check against `splitbrain/dokuwiki-plugin-upgrade`. The channel becomes a config option and the URLs are derived from it. The self-version check must point to the plugin fork.
- DWA has to publish what the plugin reads: a release tarball, a `VERSION` file with the version date, and `data/deleted.files`. The fork currently has no `VERSION` in its root, so this ties into `release-build.yml`.
- Switching channels is not an ordinary upgrade. The version date comparison may reject it as a downgrade, and one channel's `deleted.files` does not know the other channel's files. It needs its own logic and an E2E test in both directions.
- For now it stays an external plugin. After the fork it moves to our repository or gets bundled.
