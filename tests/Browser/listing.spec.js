import { test, expect } from '@playwright/test';
import { execFileSync } from 'node:child_process';
import { randomUUID } from 'node:crypto';

// Read a fresh DOM snapshot on each attempt: Livewire may morph the gallery
// after a click. Scroll only an unloaded image into view to trigger lazy loading.
async function expectImageOrder(gallery, widths) {
    await expect.poll(() => gallery.locator('img').evaluateAll(images => {
        images.find(img => !img.complete || !img.naturalWidth)?.scrollIntoView({ block: 'center' });
        return images.map(img => img.complete ? img.naturalWidth : 0);
    }), { message: 'Gallery contains decoded images in the expected order' }).toEqual(widths);
}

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
    const files = await page.evaluate(() => [20, 30].map(width => {
        const canvas = document.createElement('canvas');
        canvas.width = width;
        canvas.height = 20;
        canvas.getContext('2d').fillRect(0, 0, width, 20);
        return canvas.toDataURL('image/png').split(',')[1];
    }));
    const uploads = files.map((file, index) => ({
        name: 'image-' + index + '.png',
        mimeType: 'image/png',
        buffer: Buffer.from(file, 'base64'),
    }));
    const add = page.getByRole('button', { name: 'Add images', exact: true });
    const next = page.getByRole('button', { name: 'Continue', exact: true });
    const back = page.getByRole('button', { name: 'Back', exact: true });
    // Hold the real upload request to exercise the loading-state guard without sleeps.
    let releaseUpload;
    const uploadGate = new Promise(resolve => { releaseUpload = resolve; });
    await page.route(url => url.pathname.endsWith('/upload-file'), async route => {
        await uploadGate;
        await route.continue();
    }, { times: 1 });
    const uploadResponse = page.waitForResponse(response => new URL(response.url()).pathname.endsWith('/upload-file') && response.request().method() === 'POST');
    try {
        await page.locator('main input[type="file"]').setInputFiles(uploads);
        await expect(add).toBeDisabled();
        await expect(next).toBeDisabled();
        await expect(back).toBeDisabled();
    } finally {
        releaseUpload();
    }
    const response = await uploadResponse;
    expect(response.status(), 'Livewire temporary upload HTTP status').toBe(200);
    expect((await response.json()).paths, 'Livewire signed upload references').toHaveLength(2);
    await expect(add).toBeEnabled();
    await add.click();
    const staged = page.getByTestId('staged-images');
    await expect(staged.locator('img')).toHaveCount(2);
    await expectImageOrder(staged, [20, 30]);
    await staged.getByRole('button', { name: 'Move later', exact: true }).first().click();
    await expectImageOrder(staged, [30, 20]);
    await page.getByRole('button', { name: 'Continue', exact: true }).click();
    await expect(page.getByRole('heading', { name: 'Browser fixture listing' })).toBeVisible();
    await expectImageOrder(staged, [30, 20]);
    await page.getByRole('button', { name: 'Send for review', exact: true }).click();
    await expect(page.getByRole('heading', { name: 'Listing submitted' })).toBeVisible();
    await expect(page.getByText('Pending review', { exact: true })).toBeVisible();
    await page.getByRole('link', { name: 'Manage images', exact: true }).click();
    await expect(page).toHaveURL(/\/listings\/\d+\/images$/);
    const saved = page.getByTestId('saved-images');
    await expect(saved.locator('img')).toHaveCount(2);
    await expectImageOrder(saved, [30, 20]);
    await saved.getByRole('button', { name: 'Move later', exact: true }).first().click();
    await expectImageOrder(saved, [20, 30]);
    page.once('dialog', dialog => dialog.accept());
    await saved.getByRole('button', { name: 'Remove image', exact: true }).first().click();
    await expect(saved.locator('img')).toHaveCount(1);
    await expectImageOrder(saved, [30]);
});
