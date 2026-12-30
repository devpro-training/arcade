import { expect, test } from '@playwright/test';

test('an address opens its page', async ({ page }) => {
  await page.goto('/scores');
  await expect(page.getByRole('heading', { name: 'Best scores' })).toBeVisible();
});

test('a page from before a release opens the new version', async ({ page }) => {
  await page.goto('/');
  await page.route('**/chunk-*.js', (route) => route.fulfill({ status: 404 }), { times: 1 });

  await page.getByRole('link', { name: 'Scores' }).click();

  await expect(page.getByRole('heading', { name: 'Best scores' })).toBeVisible();
});

test('the security policy blocks nothing of the page', async ({ page }) => {
  const blocked: string[] = [];
  page.on('console', (message) => {
    if (message.text().includes('Content Security Policy')) {
      blocked.push(message.text());
    }
  });

  await page.goto('/scores');
  await expect(page.getByText('Live')).toBeVisible();

  expect(blocked).toEqual([]);
});
