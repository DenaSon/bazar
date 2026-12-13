import { test, expect } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import { randomUUID } from 'node:crypto';

test('verified user submits a real listing from the mobile dock', async ({ page }) => {
    const email = 'listing-' + randomUUID() + '@example.test';
    const password = 'BrowserListingPassword123!';
    const fixture = JSON.parse(execFileSync('php', ['tests/Browser/listing-fixture.php', email, password], { env: process.env, encoding: 'utf8' }));
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/login');
    await page.locator('main input[type="email"]').fill(email);
    await page.locator('main input[autocomplete="current-password"]').fill(password);
    await page.locator('main button[type="submit"]').click();
    await expect(page).toHaveURL(/\/dashboard$/);
    await page.locator('#bazar-mobile-dock a[href$="/listings/create"]').click();
    await expect(page).toHaveURL(/\/listings\/create$/);

    for (const [locale, lang, dir] of [['fa_AF', 'fa-AF', 'rtl'], ['ps', 'ps', 'rtl'], ['en', 'en', 'ltr']]) {
        await page.locator('header select').selectOption(locale);
        await expect(page.locator('html')).toHaveAttribute('lang', lang);
        await expect(page.locator('html')).toHaveAttribute('dir', dir);
        for (const width of [320, 390, 768, 1280]) {
            await page.setViewportSize({ width, height: 844 });
            expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
        }
    }
    await page.setViewportSize({ width: 390, height: 844 });
    await page.getByLabel('Category', { exact: true }).selectOption(String(fixture.category));
    await page.getByLabel('Province', { exact: true }).selectOption(String(fixture.province));
    await page.getByLabel('City', { exact: true }).selectOption(String(fixture.city));
    await page.getByRole('button', { name: 'Continue', exact: true }).click();
    await page.getByLabel('Title', { exact: true }).fill('Browser fixture listing');
    await page.getByLabel('Description', { exact: true }).fill('This listing is created in the isolated browser test.');
    await page.getByLabel('Price', { exact: true }).fill('120.50');
    await page.getByLabel('Currency', { exact: true }).selectOption('AFN');
    await page.getByLabel('Condition', { exact: true }).fill('Used');
    await page.getByLabel('Phone number', { exact: true }).fill('+93700123456');
    await page.locator('main input[type="checkbox"]').first().check();
    await page.getByRole('button', { name: 'Continue', exact: true }).click();
    await expect(page.getByRole('heading', { name: 'Browser fixture listing' })).toBeVisible();
    await page.getByRole('button', { name: 'Send for review', exact: true }).click();
    await expect(page.getByRole('heading', { name: 'Listing submitted' })).toBeVisible();
    await expect(page.getByText('Pending review', { exact: true })).toBeVisible();
});
