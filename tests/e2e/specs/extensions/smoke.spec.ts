import { expect, test } from '@playwright/test';
import { readFileSync } from 'node:fs';
import { SET, logEntries, login, watchConsole } from './helpers';

// Smoke tests for the external plugins of the set in tests/extensions/<set>.txt,
// against its example pages from tests/extensions/data/<set>. Needs DOKUWIKI_EXTENSIONS=<set>.
test.skip(!SET, 'needs DOKUWIKI_EXTENSIONS');

type Extension = { type: string; name: string; status: string };

function extensions(): Extension[] {
    if (!SET) return [];
    return readFileSync(`/extensions-tests/${SET}.txt`, 'utf8')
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
    acmenu: '.acmenu ul.idx a',
    addnewpage: 'form[name="addnewpage"]',
    backlinks: '.idx a[data-wiki-id="extensions:backlinks"]',
    blockquote: '.blockquote-plugin',
    box: 'div.box',
    bureaucracy: 'form.bureaucracy__plugin input.required',
    button: '.plugin_button',
    cellbg: 'td[style*="--plugin-cellbg"]',
    cloud: 'div.cloud a',
    columns: '.columns-plugin',
    copy2clipboard: '.cp2clipcont button',
    copycode: 'pre.enabled-copycode',
    diagrams: 'object.diagrams-svg[data^="/lib/"]',
    dir: 'div.level1 table',
    discussion: '#comment_wrapper .comment_form',
    drawio: 'img[alt="extensions:diagram.png"]', // src turns into a placeholder, there is no diagram yet
    dw2pdf: '.dw2pdf-landscape',
    filelist: 'table.inline a[href*="filelist/file.php"]',
    folded: '.folded',
    gallery: '.plugin-gallery .gallery-image',
    hidden: '.hiddenGlobal',
    include: '.plugin_include_content .plugin_note',
    mathjax: '.MathJax_CHTML', // MathJax 2.7 from the CDN, the plugin's default
    menu: '.menuitem',
    mermaid: '.mermaid svg',
    navi: '.plugin__navi a',
    note: '.plugin_note',
    nspages: '.nspagesul a',
    orphanswanted: 'div.level1 table.inline',
    pagehere: '.plugin_pagehere',
    pagelist: 'table.pagelist',
    popupviewer: 'a.popupviewer',
    pagequery: '.pagequery a[href*="extensions"]',
    s5: 'a[href*="do=export_s5"]',
    statdisplay: 'table.inline',
    svgembed: 'object[data*="circle.svg"]',
    tag: 'div.tags a + a, .plgn__pglist a',
    todo: '.todo .todocheckbox',
    wrap: '.plugin_wrap',
    yearbox: '.yr-header',
};

// Plugins that only add JavaScript: a string from their script that js.php must serve.
const scripts: Record<string, string> = {
    dropfiles: 'dropfiles',
    edittable: 'edittable',
    shortcutkey: 'key_nsrandom',
};

// Raw syntax that must not survive rendering.
const RAW =
    /<\/?(box|note|WRAP|wrap|todo|columns|newcolumn|blockquote|nspages|pagelist|hidden|menu|acmenu|mermaid|diagram|alert|panel)[\s>|]|~~[A-Z]+[^~]*~~|\{\{(NEWPAGE|tag>|topic>|gallery>|page>|navi>|pagehere|pagequery>|filelist>|backlinks>|yearbox>|statdisplay>|drawio>)/;

for (const ext of extensions().filter((e) => e.type === 'plugin')) {
    test(`plugin ${ext.name}`, async ({ page, request }) => {
        if (ext.status === 'broken') test.fail();
        const errors = watchConsole(page);

        if (ext.name === 'copy2clipboard') {
            // wiki-e2e is plain http, where browsers offer no navigator.clipboard
            await page.addInitScript(() =>
                Object.defineProperty(navigator, 'clipboard', { value: { writeText: async () => {} } }),
            );
        }
        if (ext.name in rendered) {
            await page.goto(`/doku.php?id=extensions:${ext.name}`);
            await expect(page.locator(`div.page ${rendered[ext.name]}`).first()).toBeAttached();
            expect(await page.locator('div.page').innerText()).not.toMatch(RAW);
            if (ext.name === 'dw2pdf') {
                const pdf = await request.get(`/doku.php?id=extensions:dw2pdf&do=export_pdf`);
                expect(pdf.headers()['content-type']).toBe('application/pdf');
            }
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
