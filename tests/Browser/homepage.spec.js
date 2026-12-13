import { test, expect } from '@playwright/test';

test('homepage navigation and FAQ work on mobile with the existing Alpine runtime', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/');

    const toggle = page.getByRole('button', { name: 'بخش‌های صفحه' });
    const menu = page.locator('#home-mobile-navigation');

    await expect(toggle).toBeVisible();
    await expect(menu).toBeHidden();
    await toggle.click();
    await expect(toggle).toHaveAttribute('aria-expanded', 'true');
    await expect(menu).toBeVisible();
    await page.keyboard.press('Escape');
    await expect(menu).toBeHidden();
    await expect(toggle).toBeFocused();
    await toggle.click();
    await menu.getByRole('link', { name: 'پرسش‌های متداول' }).click();
    await expect(menu).toBeHidden();
    await expect(page).toHaveURL(/#faq$/);
    await toggle.click();
    await expect(menu.getByRole('link', { name: 'پرسش‌های متداول' })).toHaveAttribute('aria-current', 'location');
    await page.keyboard.press('Escape');
    await expect(menu).toBeHidden();

    const question = page.locator('#faq details').first();
    await question.locator('summary').click();
    await expect(question).toHaveAttribute('open', '');
    await expect(question.locator('.collapse-content')).toBeVisible();
    await question.locator('summary').click();
    await expect(question).not.toHaveAttribute('open', '');

    expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
});

test('homepage language switching applies correct document direction and preserves layout', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/');

    for (const [locale, lang, dir] of [['en', 'en', 'ltr'], ['ps', 'ps', 'rtl'], ['fa_AF', 'fa-AF', 'rtl']]) {
        await page.locator('header select').selectOption(locale);
        await expect(page.locator('html')).toHaveAttribute('lang', lang);
        await expect(page.locator('html')).toHaveAttribute('dir', dir);
        await expect(page.locator('#home-hero-title')).toBeVisible();
        for (const width of [320, 390, 768, 1280]) {
            await page.setViewportSize({ width, height: 900 });
            await expect(page.locator('#home-hero-title')).toBeVisible();
            expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
        }
        await page.setViewportSize({ width: 390, height: 844 });
    }

    await page.setViewportSize({ width: 1280, height: 900 });
    await expect(page.getByRole('link', { name: 'شیوه کار' }).first()).toBeVisible();
    await page.locator('#intro').getByRole('link', { name: 'ایجاد حساب', exact: true }).click();
    await expect(page).toHaveURL(/\/register$/);
    await expect(page.getByRole('heading', { level: 1 })).toBeVisible();
});


test('homepage respects reduced motion and marks desktop section navigation', async ({ page }) => {
    await page.emulateMedia({ reducedMotion: 'reduce' });
    await page.setViewportSize({ width: 1280, height: 900 });
    await page.goto('/');

    const nav = page.locator('.home-section-nav');
    const link = nav.getByRole('link', { name: 'شیوه کار' });
    await link.click();
    await expect(page).toHaveURL(/#how-it-works$/);
    await expect(link).toHaveAttribute('aria-current', 'location');
    expect(await link.evaluate(element => getComputedStyle(element).transitionDuration)).toBe('0s');

    await page.setViewportSize({ width: 390, height: 844 });
    const toggle = nav.getByRole('button', { name: 'بخش‌های صفحه' });
    await toggle.click();
    await expect(page.locator('#home-mobile-navigation')).toBeVisible();
    await toggle.click();
    await expect(page.locator('#home-mobile-navigation')).toBeHidden();
});


test('scrolling updates the homepage section navigation without requiring a hash change', async ({ page }) => {
    await page.setViewportSize({ width: 1280, height: 900 });
    await page.goto('/');
    await page.evaluate(async () => {
        await document.fonts.ready;
        document.getElementById('discover').scrollIntoView();
    });
    await expect(page.locator('.home-section-nav').getByRole('link', { name: 'دسته‌بندی‌ها' })).toHaveAttribute('aria-current', 'location');
    await page.evaluate(() => window.scrollTo({ top: 0, behavior: 'instant' }));
    await expect.poll(() => page.evaluate(() => window.scrollY)).toBe(0);
    await expect(page.locator('.home-section-nav a[aria-current="location"]')).toHaveCount(0);
    expect(await page.evaluate(() => window.location.hash)).toBe('');
});
