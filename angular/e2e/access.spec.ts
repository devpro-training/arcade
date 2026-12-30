import AxeBuilder from '@axe-core/playwright';
import { expect, test } from '@playwright/test';

for (const address of ['/', '/mazes/first', '/scores', '/register', '/nothing']) {
  test(`${address} has no barrier that a program can find`, async ({ page }) => {
    await page.goto(address);
    await expect(page.getByRole('heading', { level: 2 })).toBeVisible();

    const { violations } = await new AxeBuilder({ page }).analyze();

    expect(violations.map(({ id, help }) => `${id}: ${help}`)).toEqual([]);
  });
}

test('the keyboard is enough to start a round', async ({ page }) => {
  await page.goto('/');
  const maze = page.getByRole('link', { name: 'first' });
  await expect(maze).toBeVisible();

  for (let tab = 0; tab < 4; tab++) {
    await page.keyboard.press('Tab');
  }
  await expect(maze).toBeFocused();
  await page.keyboard.press('Enter');
  await expect(page.getByText('Score: 10')).toBeVisible();
  await page.keyboard.press('ArrowRight');

  await expect(page.getByText('Score: 20')).toBeVisible();
});
