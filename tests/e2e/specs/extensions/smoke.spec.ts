import { expect, test, type Page } from '@playwright/test';
import { readFileSync, readdirSync } from 'node:fs';

// Smoke tests for the external plugins in tests/extensions/extensions.txt,
// against example pages from tests/extensions/data. Needs DOKUWIKI_EXTENSIONS=1.
const LIST = '/extensions-tests/extensions.txt';
const LOG = '/wiki-log';

test.skip(process.env.DOKUWIKI_EXTENSIONS !== '1', 'needs DOKUWIKI_EXTENSIONS=1');

type Extension = { type: string; name: string; status: string };

function extensions(): Extension[] {
  if (process.env.DOKUWIKI_EXTENSIONS !== '1') return [];
  return readFileSync(LIST, 'utf8')
    .split('\n')
    .filter((line) => line.trim() && !line.trim().startsWith('#'))
    .map((line) => {
      const [type, name, , , status] = line.split(/\s+/);
      return { type, name, status };
    })
    .filter((e) => e.status !== 'skip');
}

// What a plugin's example page must contain. Plugins without syntax are checked otherwise.
const rendered: Record<string, string> = {
  addnewpage: 'form[name="addnewpage"]',
  blockquote: '.blockquote-plugin',
  box: 'div.box',
  cloud: 'div.cloud a',
  columns: '.columns-plugin',
  copy2clipboard: '.cp2clipcont button',
  dir: 'div.level1 table',
  discussion: '#comment_wrapper .comment_form',
  folded: '.folded',
  gallery: '.plugin-gallery .gallery-image',
  include: '.plugin_include_content .plugin_note',
  navi: '.plugin__navi a',
  note: '.plugin_note',
  nspages: '.nspagesul a',
  orphanswanted: 'div.level1 table.inline',
  pagehere: '.plugin_pagehere',
  pagelist: 'table.pagelist',
  s5: 'a[href*="do=export_s5"]',
  svgembed: 'object[data*="circle.svg"]',
  tag: 'div.tags a + a, .plgn__pglist a',
  todo: '.todo .todocheckbox',
  wrap: '.plugin_wrap',
};

// Plugins that only add JavaScript: a string from their script that js.php must serve.
const scripts: Record<string, string> = {
  dropfiles: 'dropfiles',
  shortcutkey: 'key_nsrandom',
};

// Raw syntax that must not survive rendering.
const RAW = /<\/?(box|note|WRAP|wrap|todo|columns|newcolumn|blockquote|nspages|pagelist)[\s>|]|~~[A-Z]+[^~]*~~|\{\{(NEWPAGE|tag>|topic>|gallery>|page>|navi>|pagehere)/;

/** First lines of the log entries whose message or stack trace points into the extension. */
function logEntries(dir: string, path: string): string[] {
  let files: string[];
  try {
    files = readdirSync(`${LOG}/${dir}`);
  } catch {
    return [];
  }
  return files
    .flatMap((f) => readFileSync(`${LOG}/${dir}/${f}`, 'utf8').split(/\n(?=\d{4}-\d\d-\d\d )/))
    .filter((entry) => entry.includes(path))
    .map((entry) => entry.split('\n')[0]);
}

function watchConsole(page: Page): string[] {
  const errors: string[] = [];
  page.on('console', (msg) => msg.type() === 'error' && errors.push(msg.text()));
  page.on('pageerror', (err) => errors.push(err.message));
  return errors;
}

async function login(page: Page) {
  await page.goto('/doku.php?do=login');
  await page.locator('input[name="u"]').fill('testuser');
  await page.locator('input[name="p"]').fill('testpass');
  await page.locator('#dw__login button[type="submit"]').click();
  await expect(page.locator('.user')).toBeVisible();
}

for (const ext of extensions().filter((e) => e.type === 'plugin')) {
  test(`plugin ${ext.name}`, async ({ page, request }) => {
    if (ext.status === 'broken') test.fail();
    const errors = watchConsole(page);

    if (ext.name === 'copy2clipboard') {
      // wiki-e2e is plain http, where browsers offer no navigator.clipboard
      await page.addInitScript(() => Object.defineProperty(navigator, 'clipboard', { value: { writeText: async () => {} } }));
    }
    if (ext.name in rendered) {
      await page.goto(`/doku.php?id=extensions:${ext.name}`);
      await expect(page.locator(`div.page ${rendered[ext.name]}`).first()).toBeAttached();
      expect(await page.locator('div.page').innerText()).not.toMatch(RAW);
    } else if (ext.name in scripts) {
      const js = await (await request.get('/lib/exe/js.php')).text();
      expect(js).toContain(scripts[ext.name]);
      await login(page);
      await page.goto('/doku.php?id=playground:playground&do=edit');
    } else if (ext.name === 'mcp') {
      const res = await request.post('/lib/plugins/mcp/mcp.php', {
        data: { jsonrpc: '2.0', id: 1, method: 'initialize', params: {} },
      });
      expect(res.status()).toBeLessThan(500);
      expect((await res.json()).jsonrpc).toBe('2.0');
    }

    const deprecated = logEntries('deprecated', `lib/plugins/${ext.name}/`).length;
    if (deprecated) test.info().annotations.push({ type: 'deprecated', description: `${deprecated} calls` });
    expect(errors, 'console errors').toEqual([]);
    expect(logEntries('error', `lib/plugins/${ext.name}/`), 'error log').toEqual([]);
  });
}

test('every admin page loads', async ({ page }) => {
  const errors = watchConsole(page);
  await login(page);
  await page.goto('/doku.php?do=admin');
  const ids = await page
    .locator('div.page a[href*="page="]')
    .evaluateAll((links) => links.map((a) => new URL((a as HTMLAnchorElement).href).searchParams.get('page')));
  expect(ids).toContain('usermanager');
  for (const id of ids) {
    await page.goto(`/doku.php?do=admin&page=${id}`);
    await expect(page.locator('div.page'), id ?? '').toBeVisible();
  }
  expect(errors, 'console errors').toEqual([]);
});
