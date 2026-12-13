import { test, expect } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import { randomUUID } from 'node:crypto';

test('verified administrator can manage a category on a narrow phone and change language', async ({ page }) => {
    const id = randomUUID();
    const email = 'admin-' + id + '@example.test';
    const password = 'BrowserAdmin' + id;
    const slug = 'browser-' + id;
    execFileSync('php', ['tests/Browser/admin-fixture.php', email, password], { env: process.env });

    await page.setViewportSize({ width: 320, height: 844 });
    await page.goto('/login');
    await page.locator('header select').selectOption('en');
    await expect(page.locator('html')).toHaveAttribute('lang', 'en');
    await page.locator('main input[type="email"]').fill(email);
    await page.locator('main input[autocomplete="current-password"]').fill(password);
    await page.locator('main button[type="submit"]').click();
    await expect(page).toHaveURL(/\/dashboard$/);
    await page.locator('header button[aria-controls="bazar-account-navigation"]').click();
    await page.getByRole('link', { name: 'Catalog administration' }).click();
    await expect(page).toHaveURL(/\/admin\/taxonomy$/);

    await page.getByRole('button', { name: 'Create record' }).click();
    await page.getByRole('textbox', { name: 'Stable identifier' }).fill(slug);
    await page.getByRole('textbox', { name: 'Name — دری' }).fill('دسته آزمایشی');
    await page.getByRole('textbox', { name: 'Name — پښتو' }).fill('ازمایښتي کټګوري');
    await page.getByRole('textbox', { name: 'Name — English' }).fill('Browser category');
    await page.getByRole('button', { name: 'Save changes' }).click();
    await expect(page.getByRole('heading', { name: 'Browser category' })).toBeVisible();
    await expect(page.getByText(slug, { exact: true })).toBeVisible();

    for (const [locale, lang, dir] of [['fa_AF', 'fa-AF', 'rtl'], ['ps', 'ps', 'rtl'], ['en', 'en', 'ltr']]) {
        await page.locator('header select').selectOption(locale);
        await expect(page.locator('html')).toHaveAttribute('lang', lang);
        await expect(page.locator('html')).toHaveAttribute('dir', dir);
        for (const width of [320, 390, 768, 1280]) {
            await page.setViewportSize({ width, height: 844 });
            expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
        }
        await page.setViewportSize({ width: 320, height: 844 });
    }
});
