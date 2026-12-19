import { expect, test, type APIRequestContext, type Page } from '@playwright/test';
import { logEntries, login, watchConsole } from './helpers';

// Deeper tests for the plugins that reach deepest into the core (metadata, index, events).
// Only under the default template (see playwright.config.ts); needs DOKUWIKI_EXTENSIONS=1.
test.skip(process.env.DOKUWIKI_EXTENSIONS !== '1', 'needs DOKUWIKI_EXTENSIONS=1');

let errors: string[];
test.beforeEach(({ page }) => {
    errors = watchConsole(page);
});
test.afterEach(() => {
    expect(errors, 'console errors').toEqual([]);
});

const AUTH = { Authorization: `Basic ${Buffer.from('testuser:testpass').toString('base64')}` };

/** Calls the JSON-RPC API (enabled by tests/extensions/conf) as testuser. */
async function api(request: APIRequestContext, method: string, params: object): Promise<unknown> {
    const res = await request.post(`/lib/exe/jsonrpc.php/${method}`, { data: params, headers: AUTH });
    const body = await res.json();
    expect(body.error?.code ?? 0, `${method}: ${body.error?.message}`).toBe(0);
    return body.result;
}

const savePage = (request: APIRequestContext, page: string, text: string) =>
    api(request, 'core.savePage', { page, text, summary: 'e2e' });
const getPage = async (request: APIRequestContext, page: string) =>
    (await api(request, 'core.getPage', { page })) as string;

/** Moves a page or namespace with the move plugin's admin form and waits until it is done. */
async function move(page: Page, id: string, what: 'page' | 'namespace', dst: string) {
    await page.goto(`/doku.php?id=${id}&do=admin&page=move_main`);
    await page.locator(`input[name="class"][value="${what}"]`).check();
    await page.locator('input[name="dst"]').fill(dst);
    await page.locator('form.plugin_move_form button[type="submit"]').click();
    await page.locator('#plugin_move__progress form.ctlfrm-start button').click();
    // the script runs the steps over AJAX and leaves the admin page when done
    await expect(page.locator('#plugin_move__progress')).toHaveCount(0, { timeout: 30_000 });
}

test('move renames a page and a namespace and rewrites links', async ({ page, request }) => {
    const ns = `deep${Date.now()}`;
    await savePage(request, `${ns}:old`, 'Moved page.');
    await savePage(request, `${ns}:old`, 'Moved page, second revision.');
    await savePage(request, `${ns}:sub:one`, 'Page in the namespace.');
    await savePage(request, `linker_${ns}`, `[[${ns}:old]] and [[${ns}:sub:one]]`);
    await login(page);

    await move(page, `${ns}:old`, 'page', `${ns}:new`);
    expect(await getPage(request, `${ns}:new`)).toBe('Moved page, second revision.');
    expect(await getPage(request, `${ns}:old`)).toBe('');
    const history = (await api(request, 'core.getPageHistory', { page: `${ns}:new` })) as unknown[];
    expect(history.length, 'old revisions are kept').toBeGreaterThan(0);

    await move(page, `${ns}:sub:one`, 'namespace', `${ns}:moved`);
    expect(await getPage(request, `${ns}:moved:one`)).toBe('Page in the namespace.');

    await page.goto(`/doku.php?id=linker_${ns}`);
    expect(await getPage(request, `linker_${ns}`)).toBe(`[[${ns}:new]] and [[${ns}:moved:one]]`);
    expect(logEntries('error', 'lib/plugins/move/')).toEqual([]);
});

test('tag lists a tagged page in topic and the tag cloud', async ({ page, request }) => {
    const tag = `deep${Date.now()}`;
    await savePage(request, `tagged_${tag}`, `Tagged page. {{tag>${tag}}}`);
    await savePage(request, `topic_${tag}`, `{{topic>${tag}}}\n\n~~TAGCLOUD~~`);

    await page.goto(`/doku.php?id=topic_${tag}`);
    await expect(page.locator(`.plgn__pglist a[data-wiki-id="tagged_${tag}"]`)).toBeVisible();
    await expect(page.locator('div.cloud a', { hasText: tag })).toBeVisible();

    await savePage(request, `tagged_${tag}`, 'No longer tagged.');
    await page.goto(`/doku.php?id=topic_${tag}`);
    await expect(page.locator(`.plgn__pglist a[data-wiki-id="tagged_${tag}"]`)).toHaveCount(0);
    expect(logEntries('error', 'lib/plugins/tag/')).toEqual([]);
});

test('discussion keeps a comment of a logged-in user', async ({ page, request }) => {
    const id = `discussion_${Date.now()}`;
    const text = `Comment ${Date.now()}`;
    await savePage(request, id, 'Page with comments.\n\n~~DISCUSSION~~');
    await login(page);

    await page.goto(`/doku.php?id=${id}`);
    await page.locator('#discussion__comment_text').fill(text);
    await page.locator('#discussion__btn_submit').click();
    await page.reload();
    await expect(page.locator('#comment_wrapper .comment_body', { hasText: text })).toBeVisible();

    // Known bug: the form check reads form.name, which logged-in users don't get; the comment is saved anyway.
    const known = errors.findIndex((e) =>
        e.startsWith("Cannot read properties of undefined (reading 'length') at isBlank"),
    );
    if (known >= 0) {
        errors.splice(known, 1);
        test.info().annotations.push({
            type: 'known issue',
            description: 'discussion: isBlank(form.name) for logged-in users',
        });
    }
    expect(logEntries('error', 'lib/plugins/discussion/')).toEqual([]);
});
