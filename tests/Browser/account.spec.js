import { test, expect } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import { randomUUID } from 'node:crypto';

const locales = [['fa_AF', 'fa-AF', 'rtl'], ['ps', 'ps', 'rtl'], ['en', 'en', 'ltr']];

async function checkWidths(page, widths = [320, 390, 768, 1280]) {
    for (const width of widths) {
        await page.setViewportSize({ width, height: 844 });
        await expect(page.getByRole('heading', { level: 1 })).toBeVisible();
        expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
    }
    await page.setViewportSize({ width: 390, height: 844 });
}

async function changeLocale(page, locale, lang, dir) {
    const selector = page.locator('header select');
    if (await selector.inputValue() !== locale) {
        await selector.selectOption(locale);
    }
    await expect(page.locator('html')).toHaveAttribute('lang', lang);
    await expect(page.locator('html')).toHaveAttribute('dir', dir);
}

test('guest authentication forms are mobile readable in each supported language', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/login');

    for (const [locale, lang, dir] of locales) {
        await changeLocale(page, locale, lang, dir);
        if (dir === 'rtl') {
            const loaded = await page.evaluate(async () => {
                const fonts = await document.fonts.load('400 16px Vazirmatn', 'دری پښتو');
                return fonts.some(font => font.status === 'loaded') && getComputedStyle(document.documentElement).fontFamily.includes('Vazirmatn');
            });
            expect(loaded).toBe(true);
        }

        for (const route of ['/login', '/register', '/forgot-password']) {
            await page.goto(route);
            await checkWidths(page);
            const email = page.locator('main input[type="email"]');
            await expect(email).toBeVisible();
            expect(await email.evaluate(element => parseFloat(getComputedStyle(element).fontSize))).toBeGreaterThanOrEqual(16);
            const submit = page.locator('main button[type="submit"]');
            await expect(submit).toBeVisible();
            expect((await submit.boundingBox()).height).toBeGreaterThanOrEqual(44);
        }
    }
});

test('mobile account menu supports real registration verification sign-in and logout', async ({ page }) => {
    await page.setViewportSize({ width: 320, height: 844 });
    const email = 'mobile-' + randomUUID() + '@example.test';
    const password = 'BrowserTestPassword123!';
    const name = 'کاربر آزمایشی بازار با نام طولانی برای بررسی نمایش موبایل';
    await page.goto('/register');
    await page.locator('main input[autocomplete="name"]').fill(name);
    await page.locator('main input[type="email"]').fill(email);
    const passwords = page.locator('main input[autocomplete="new-password"]');
    await passwords.nth(0).fill(password);
    await passwords.nth(1).fill(password);
    await page.locator('main button[type="submit"]').click();
    await expect(page).toHaveURL(/\/email\/verify$/);

    const menu = page.locator('#bazar-account-navigation');
    const toggle = page.locator('header button[aria-controls="bazar-account-navigation"]');
    await toggle.click();
    await expect(menu).toBeVisible();
    await expect(menu.locator('a[href$="/email/verify"]')).toBeVisible();
    await expect(menu.locator('a[href$="/dashboard"]')).toHaveCount(0);
    await page.keyboard.press('Escape');
    await expect(menu).toBeHidden();
    await expect(toggle).toBeFocused();
    await toggle.click();
    await menu.locator('a[href$="/profile"]').click();
    await expect(page).toHaveURL(/\/profile$/);
    await checkWidths(page, [320, 390]);

    // Sign the real verification route using the isolated test database, not an email provider.
    const url = execFileSync('php', ['tests/Browser/verify-fixture.php', email], { env: process.env, encoding: 'utf8' }).trim();
    await page.goto(url);
    await expect(page).toHaveURL(/\/dashboard$/);
    await expect(page.getByText(name, { exact: false }).filter({ visible: true }).first()).toBeVisible();

    for (const [locale, lang, dir] of locales) {
        await changeLocale(page, locale, lang, dir);
        await checkWidths(page);
        await toggle.click();
        await expect(menu.locator('a[href$="/dashboard"]')).toBeVisible();
        await menu.locator('a[href$="/profile"]').click();
        await expect(page).toHaveURL(/\/profile$/);
        await checkWidths(page);
        await toggle.click();
        await menu.locator('a[href$="/dashboard"]').click();
        await expect(page).toHaveURL(/\/dashboard$/);
    }

    await toggle.click();
    await menu.locator('button[type="submit"]').click();
    await expect(page).toHaveURL(/\/$/);
    await expect(toggle).toHaveCount(0);

    await page.goto('/login');
    await page.locator('main input[type="email"]').fill(email);
    await page.locator('main input[autocomplete="current-password"]').fill(password);
    await page.locator('main button[type="submit"]').click();
    await expect(page).toHaveURL(/\/dashboard$/);
    await toggle.click();
    await menu.locator('button[type="submit"]').click();
    await expect(page).toHaveURL(/\/$/);
});
