import { defineConfig, devices } from '@playwright/test';

// The version of @playwright/test must match the Playwright Docker image in docker-compose.yml.
export default defineConfig({
    testDir: './specs',
    fullyParallel: true,
    forbidOnly: !!process.env.CI,
    retries: process.env.CI ? 1 : 0,
    reporter: [['list'], ['html', { open: 'never' }]],
    use: {
        baseURL: process.env.BASE_URL ?? 'http://localhost:8080',
        trace: 'retain-on-failure',
        screenshot: 'only-on-failure',
        video: 'retain-on-failure',
    },
    // With the external extensions installed, every test runs once per template
    // (picked by a request header, see tests/extensions/conf/local.protected.php).
    projects: (process.env.DOKUWIKI_EXTENSIONS === '1' ? ['dokuwiki', 'bootstrap3', 'white'] : ['dokuwiki']).map(
        (tpl) => ({
            name: tpl,
            use: { ...devices['Desktop Chrome'], extraHTTPHeaders: { 'X-E2E-Template': tpl } },
            // the core smoke test relies on the dokuwiki template (templates.spec.ts covers the others),
            // and the deeper plugin tests check plugin behaviour, not looks
            testIgnore: tpl === 'dokuwiki' ? [] : [/\/specs\/smoke\.spec\.ts$/, /\/deeper\.spec\.ts$/],
        }),
    ),
});
