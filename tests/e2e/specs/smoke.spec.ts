import { expect, test } from '@playwright/test';

test('shows the start page', async ({ page }) => {
    await page.goto('/doku.php?id=wiki:dokuwiki');
    await expect(page).toHaveTitle(/dokuwiki/i);
    await expect(page.locator('div.page')).toContainText('DokuWiki');
});

test('does not serve data/ and conf/', async ({ request }) => {
    for (const path of ['/data/pages/wiki/dokuwiki.txt', '/conf/users.auth.php']) {
        const res = await request.get(path);
        expect(res.status(), path).toBe(404);
    }
});

test('testuser logs in, creates and saves a page', async ({ page }) => {
    const id = `playground:e2e_${Date.now()}`;
    const text = `Hello from Playwright ${Date.now()}`;

    await page.goto(`/doku.php?id=${id}&do=login`);
    await page.locator('input[name="u"]').fill('testuser');
    await page.locator('input[name="p"]').fill('testpass');
    await page.locator('#dw__login button[type="submit"]').click();
    await expect(page.locator('.user')).toContainText('Arthur Dent');

    await page.goto(`/doku.php?id=${id}&do=edit`);
    await page.locator('#wiki__text').fill(`====== E2E ======\n\n${text}\n`);
    await page.locator('button[name="do[save]"]').click();

    await expect(page).toHaveURL(new RegExp(`id=${id.replace(':', '(:|%3A)')}`));
    await expect(page.locator('div.page')).toContainText(text);
});
