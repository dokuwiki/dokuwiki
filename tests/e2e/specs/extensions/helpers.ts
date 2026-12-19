import { expect, type Page } from '@playwright/test';
import { readFileSync, readdirSync } from 'node:fs';

const LOG = '/wiki-log'; // data/log of wiki-e2e

/** The extension set wiki-e2e runs with (tests/extensions/<set>.txt), or '' for none. */
export const SET = process.env.DOKUWIKI_EXTENSIONS === '0' ? '' : (process.env.DOKUWIKI_EXTENSIONS ?? '');

/**
 * First lines of the log entries that point into path: the place of the error, or with
 * inStack also any frame of its stack trace (templates are in every stack, plugins are not).
 */
export function logEntries(dir: string, path: string, inStack = true): string[] {
    let files: string[];
    try {
        files = readdirSync(`${LOG}/${dir}`);
    } catch {
        return [];
    }
    return files
        .flatMap((f) => readFileSync(`${LOG}/${dir}/${f}`, 'utf8').split(/\n(?=\d{4}-\d\d-\d\d )/))
        .filter((entry) => (inStack ? entry : entry.split('\n')[0]).includes(path))
        .map((entry) => entry.split('\n')[0]);
}

export function watchConsole(page: Page): string[] {
    const errors: string[] = [];
    page.on('console', (msg) => msg.type() === 'error' && errors.push(msg.text()));
    page.on('pageerror', (err) => errors.push(`${err.message} ${err.stack?.split('\n')[1]?.trim() ?? ''}`));
    return errors;
}

export async function login(page: Page) {
    await page.goto('/doku.php?do=login');
    await page.locator('input[name="u"]').fill('testuser');
    await page.locator('input[name="p"]').fill('testpass');
    await page.locator('#dw__login button[type="submit"]').click();
    await expect(page.locator('#dw__login')).toHaveCount(0); // the form is gone in every template
}
