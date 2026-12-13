import { test, expect } from '@playwright/test';

test('RTL layout, Mary UI, Livewire and Alpine work in Chromium without realtime services', async ({ page }) => {
    await page.goto('/__bazar_browser_probe');
    await expect(page.locator('html')).toHaveAttribute('dir', 'rtl');
    await expect(page.locator('html')).toHaveAttribute('lang', 'fa-AF');

    const button = page.getByRole('button', { name: 'Increment' });
    await expect(button).toHaveClass(/btn/);
    await expect(page.getByText('0', { exact: true })).toBeVisible();
    await button.click();
    await expect(page.getByText('1', { exact: true })).toBeVisible();

    const target = page.getByText('Alpine toggle target');
    await expect(target).toBeVisible();
    await page.getByRole('button', { name: 'Toggle fixture' }).click();
    await expect(target).toBeHidden();

    expect(await page.evaluate(() => Boolean(window.Echo))).toBe(false);
});

test('the public Bazar shell applies the theme without mobile overflow', async ({ page }) => {
    await page.setViewportSize({ width: 390, height: 844 });
    await page.goto('/');
    await expect(page.locator('html')).toHaveAttribute('data-theme', 'bazar');
    await expect(page.locator('html')).toHaveAttribute('dir', 'rtl');
    await expect(page.getByRole('heading', { level: 1 })).toHaveText('راهی تازه برای خرید و فروش در افغانستان');
    await expect(page.locator('#intro .card')).toBeVisible();
    const themeColor = await page.locator('html').evaluate(element =>
        getComputedStyle(element).getPropertyValue('--color-primary').trim()
    );
    expect(themeColor).not.toBe('');
    expect(await page.evaluate(() => document.documentElement.scrollWidth <= window.innerWidth)).toBe(true);
});
