import { expect, test } from '@playwright/test';
import { logEntries, login, watchConsole } from './helpers';

// Core pages under each template: the Playwright project name is the template.
// Needs DOKUWIKI_EXTENSIONS=1 for the external templates and the sidebar page.
test.skip(process.env.DOKUWIKI_EXTENSIONS !== '1', 'needs DOKUWIKI_EXTENSIONS=1');

let errors: string[];
test.beforeEach(({ page }) => {
    errors = watchConsole(page);
});
test.afterEach(() => {
    const tpl = test.info().project.name;
    expect(errors, 'console errors').toEqual([]);
    expect(logEntries('error', `lib/tpl/${tpl}/`, false), 'error log').toEqual([]);
});

test('start page with sidebar', async ({ page }) => {
    await page.goto('/doku.php?id=wiki:dokuwiki');
    await expect(page.locator('link[rel="stylesheet"][href*="css.php"]').first()).toHaveAttribute(
        'href',
        new RegExp(`t=${test.info().project.name}`),
    );
    await expect(page.getByRole('heading', { name: /^DokuWiki/ }).first()).toBeVisible();
    await expect(page.locator('a', { hasText: 'Sidebar link' })).toBeAttached(); // white hides it behind a toggle
});

test('table of contents', async ({ page }) => {
    await page.goto('/doku.php?id=wiki:syntax');
    await expect(page.locator('#dw__toc')).toBeAttached();
});

test('search', async ({ page }) => {
    await page.goto('/doku.php?do=search&q=dokuwiki');
    await expect(page.getByRole('link', { name: 'dokuwiki', exact: true }).first()).toBeVisible();
});

test('log in, edit and save a page', async ({ page }) => {
    const id = `playground:tpl_${test.info().project.name}_${Date.now()}`;
    await login(page);
    await page.goto(`/doku.php?id=${id}&do=edit`);
    await page.locator('#wiki__text').fill(`====== Template ======\n\nSaved under ${id}\n`);
    await page.locator('button[name="do[save]"]').click();
    await expect(page.getByText(`Saved under ${id}`)).toBeVisible();
});

test('media manager', async ({ page }) => {
    await login(page);
    await page.goto('/doku.php?do=media&ns=extensions');
    await expect(page.locator('#mediamanager__page')).toBeVisible();
    await expect(page.getByText('circle.svg').first()).toBeVisible();
});

test('admin', async ({ page }) => {
    await login(page);
    await page.goto('/doku.php?do=admin');
    await page.locator('a[href*="page=usermanager"]').first().click();
    await expect(page.locator('#user__manager')).toBeVisible();
});
