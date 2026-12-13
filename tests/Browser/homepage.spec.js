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


test('marketplace mobile dock links and category preview search are functional', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/');

    const dock = page.locator('#bazar-mobile-dock');
    await expect(dock).toBeVisible();
    await expect(dock.locator('a')).toHaveCount(5);
    expect(await dock.evaluate(element => getComputedStyle(element).position)).toBe('fixed');
    await expect(dock.locator('a').first()).toHaveAttribute('aria-current', 'page');
    await dock.locator('a[href$="#discover"]').click();
    await expect(page).toHaveURL(/#discover$/);
    await expect(dock.locator('a[href$="#discover"]')).toHaveAttribute('aria-current', 'location');

    const search = page.locator('#discover input');
    const cards = page.locator('#discover [data-category-name]');
    await expect(cards.filter({ visible: true })).toHaveCount(6);
    await search.fill('املاک');
    await expect(cards.filter({ visible: true })).toHaveCount(1);
    await expect(cards.filter({ visible: true })).toContainText('املاک');
    await search.fill('zzzz-no-category');
    await expect(cards.filter({ visible: true })).toHaveCount(0);
    await expect(page.getByText('در این پیش‌نمایش دسته‌بندی مطابق جستجو یافت نشد.', { exact: true })).toBeVisible();
    await page.getByRole('button', { name: 'پاک کردن جستجو' }).click();
    await expect(cards.filter({ visible: true })).toHaveCount(6);

    await dock.locator('a[href$="#market"]').click();
    await expect(page).toHaveURL(/#market$/);
    await expect(dock.locator('a[href$="#market"]')).toHaveAttribute('aria-current', 'location');

    await dock.locator('a[href$="/register"]').click();
    await expect(page).toHaveURL(/\/register$/);
    await expect(dock.locator('a[href$="/register"]')).toHaveAttribute('aria-current', 'page');
    await page.setViewportSize({ width: 1280, height: 900 });
    await expect(dock).toBeHidden();
});

test('Mary theme toggle persists across reload, language and account navigation', async ({ page }) => {
    await page.emulateMedia({ colorScheme: 'light' });
    await page.setViewportSize({ width: 320, height: 844 });
    await page.goto('/');
    const root = page.locator('html');
    const toggle = page.getByTestId('theme-toggle');
    await expect(root).toHaveAttribute('data-theme', 'bazar');
    const light = await root.evaluate(element => getComputedStyle(element).getPropertyValue('--color-base-100').trim());
    await toggle.click();
    await expect(root).toHaveAttribute('data-theme', 'bazar-dark');
    const dark = await root.evaluate(element => getComputedStyle(element).getPropertyValue('--color-base-100').trim());
    expect(dark).not.toBe('');
    expect(dark).not.toBe(light);

    await page.reload();
    await expect(root).toHaveAttribute('data-theme', 'bazar-dark');
    for (const [locale, lang, dir] of [['en', 'en', 'ltr'], ['ps', 'ps', 'rtl'], ['fa_AF', 'fa-AF', 'rtl']]) {
        await page.locator('header select').selectOption(locale);
        await expect(root).toHaveAttribute('lang', lang);
        await expect(root).toHaveAttribute('dir', dir);
        await expect(root).toHaveAttribute('data-theme', 'bazar-dark');
        expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
    }

    await page.locator('#bazar-mobile-dock a[href$="/login"]').click();
    await expect(page).toHaveURL(/\/login$/);
    await expect(root).toHaveAttribute('data-theme', 'bazar-dark');
    await toggle.locator('input').focus();
    await page.keyboard.press('Space');
    await expect(root).toHaveAttribute('data-theme', 'bazar');
    await page.reload();
    await expect(root).toHaveAttribute('data-theme', 'bazar');
});
