import { test, expect } from '@playwright/test';
import { execFileSync } from 'node:child_process';

test('RTL layout, Mary UI, Livewire, Alpine and Reverb/Echo work in Chromium', async ({ page }) => {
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

    await expect.poll(() => page.evaluate(() => Boolean(window.Echo))).toBe(true);
    await page.evaluate(() => {
        window.foundationSubscribed = false;
        window.foundationReceived = null;
        window.Echo.channel('bazar-foundation-probe')
            .listen('.foundation.probe', (event) => { window.foundationReceived = event.message; })
            .subscribed(() => { window.foundationSubscribed = true; });
    });

    await expect.poll(() => page.evaluate(() => window.foundationSubscribed), { timeout: 10_000 }).toBe(true);
    execFileSync('php', ['tests/Browser/broadcast.php'], { env: process.env, stdio: 'pipe' });
    await expect.poll(() => page.evaluate(() => window.foundationReceived), { timeout: 10_000 }).toBe('ok');
    await page.evaluate(() => window.Echo.disconnect());
});
