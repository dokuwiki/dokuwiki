# Regression tests for plugins and templates: plan

As of 2026-12-18. Of the 40 plugins we use, 10 are bundled and 30 are external. None of the external ones needs a database, all have GPL-compatible licenses, and 22 of 30 extend the legacy `DokuWiki_*_Plugin` classes, so the legacy adapter must keep them. Every plugin gets a smoke E2E test in the nightly and manual runs. Deeper tests cover move, tag and discussion. The templates dokuwiki, Bootstrap3 and white are tested the same way.

Plugins and templates together are called [extensions](https://www.dokuwiki.org/extensions) in DokuWiki (hence the [Extension Manager](https://www.dokuwiki.org/plugin:extension)), so files, the volume and the service use that name.

There are two sets, each in its own `wiki-e2e`: `used` (the plugins and templates we use) and `popular` (20 popular, maintained plugins we don't use: Mort-compatible, updated within two years, no database, no extra binaries, no specific template; CDN JavaScript is fine). The second set warns early when core changes break plugins in general.

## What lives where

Only the list, the scripts and example pages are in the repo. The external extensions and the production wiki data never are.

- `used.txt` and `popular.txt` pin each external extension to a full commit SHA, with a status (`ok`, `broken` with the reason in a comment, or `skip`). Bundled plugins are not in it because they live in the repo. Versions are bumped deliberately, one commit per bump.
- `install.sh` (service `extensions-install`) puts them into the Docker volume `extensions`, or a host path outside the repo in `EXTENSIONS_DIR`. phpcs, PHPStan, Infection, coverage and the dev wiki never see them.
- `wiki-e2e` has `lib/plugins` and `lib/tpl` in tmpfs, filled from the repo and, with `DOKUWIKI_EXTENSIONS=<set>`, from that set in the volume.
- Example pages that use the plugins live in `tests/extensions/data/<set>`, not in `_test/data`: the PHPUnit bootstrap seeds from there, so new pages would change index, search and namespace listings, and without the external plugins their syntax would only be raw text. `wiki-e2e` seeds them on top of `_test/data`.

## Tests

**Smoke test for every plugin** (one test per plugin of the set):

- The example pages cover each plugin's syntax with the parameters and plugin combinations we really use (see below). Each one is rendered. The test checks for a selector the plugin produces (e.g. `div.wrap_info`) and that the syntax did not stay as raw text.
- Plugins the production wiki does not use (marked `unused in production` in `used.txt`, found by `usage.php`) get only a minimal test: the page renders and the log stays clean.
- Plugins with an admin component (discussion, loadskin, move, searchindex, searchstats, upgrade and the bundled ones) get a test that the admin page loads. Nothing is submitted for `upgrade`.
- Plugins without syntax (copy2clipboard, shortcutkey, dropfiles, mcp) are checked for their JS loading without console errors; `mcp` with one API call.
- After every test, `data/log/error` is checked. A line pointing into `lib/plugins/<name>/` or `lib/tpl/<name>/` fails the test. `data/log/deprecated` does not fail tests but goes into the report as a map of what the legacy adapter has to cover.

**Real usage as the source of the examples:** a local script reads the production wiki data once and counts which plugins, parameters and combinations are used, for example `{{nspages}}` 40 times, 12 of them with `-exclude`. Only these counts leave the machine; no page content is copied, and the production data is not used by the tests themselves.

**Deeper E2E** for the three plugins that reach deepest into the core (metadata, indexer, locks, events):

| Plugin | Scenario |
| --- | --- |
| move | rename a page and a namespace, links in other pages get rewritten, history is kept |
| tag + pagelist | tag a page, it appears in `{{topic>}}` and in the tag cloud |
| discussion | a logged-in user adds a comment, it shows up and stays after a reload |

External plugins are tested only by E2E, not by PHPUnit.

## CI and known broken

A new workflow runs nightly and on demand, optionally for selected plugins only. It does not run on push or in PRs. It runs the Playwright tests (smoke and deeper). The report, traces and a per-plugin summary of deprecated calls are uploaded as artifacts.

Known broken is the `status` column in the set's list:

- `broken` makes the plugin's Playwright tests run with `test.fail()`. The nightly run stays green, and once the plugin starts working the test turns into an "unexpected pass", so the marker can't be forgotten.
- `skip` is for a plugin that is not installed at all (for example an unavailable source).
- The job summary prints an `ok` / `broken` / `skip` table to show how much debt we carry.

## Steps

Each step is reviewed on its own.

1. Environment: the list, installation, tmpfs in `wiki-e2e`.
2. Usage analysis of the production data.
3. Example pages and the plugin smoke tests under the default template, with the log checks.
4. Templates: switching and the smoke tests under all three.
5. Deeper E2E for move, tag and discussion.
6. The nightly workflow.

## Templates

Templates are tested the same way as plugins: the bundled `dokuwiki`, Bootstrap3 and white. Both external ones declare compatibility with Mort and are GPL-2. Bootstrap3 has its own integration with tag, discussion and other plugins.

- **Switching:** a single `wiki-e2e` instance. A request header picks the template, set only in the E2E config, so one Playwright project per template runs in parallel without restarts and no code is added to the wiki.
- **Template tests:** start page, login, edit and save, search, media manager, admin, TOC and sidebar. No JS console errors and no PHP warnings in the log.
- **Plugins × templates:** the plugin smoke tests run under all three templates, because Bootstrap3 in particular changes plugin output. Deeper E2E runs only under the default template.

## Bundling loadskin

loadskin will be bundled into the fork. The license allows it: it is GPL-2 like DokuWiki, and the LED24 icons are free to use as long as their readme stays.

- Source: [selfthinker/dokuwiki-plugin-loadskin](https://github.com/selfthinker/dokuwiki-plugin-loadskin), unmaintained since 2018, small.
- It needs a cleanup to pass phpcs and PHPStan, mainly rewriting its forms off the deprecated `Doku_Form`.
- Once bundled, it gets PHPUnit and smoke tests like the other bundled plugins and drops out of `used.txt`.

## dir: bundle or reimplement

dir stays in the wiki, but in its current form it is partly broken. We take it over in the fork. Until then it is in `used.txt` with status `broken`.

- Source: [lupo49/dokuwiki-plugin-dir](https://github.com/lupo49/dokuwiki-plugin-dir), unmaintained since 2017, one large file far from passing phpcs and PHPStan.
- Recommendation: reimplement on today's API, which is cheaper than a cleanup. First write down the syntax and options we actually use (the usage analysis gives them) and cover them with tests, which then verify the new implementation too.

## Fork of the upgrade plugin

upgrade will be forked and will be able to switch between the upstream (DokuWiki) and DWA channels. Until the fork exists, only loading its admin page is tested.

- Source: [splitbrain/dokuwiki-plugin-upgrade](https://github.com/splitbrain/dokuwiki-plugin-upgrade), GPL-2, with its own tests.
- The channel becomes a config option. Today the download sources are hardcoded to upstream.
- DWA has to publish releases in the form the plugin expects, which ties into our release build.
- Switching channels is not an ordinary upgrade (it can look like a downgrade, and each channel knows only its own deleted files), so it needs its own logic and an E2E test in both directions.
- After the fork it moves to our repository or gets bundled.
