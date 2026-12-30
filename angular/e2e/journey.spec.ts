import { expect, test } from '@playwright/test';

test('a new player enters the table, on the screen of somebody else', async ({ page, browser }) => {
  const screen = await browser.newPage();
  await screen.goto('/scores');
  await expect(screen.getByText('Live')).toBeVisible();

  await page.goto('/register');
  await page.getByLabel('Name').fill('ada');
  await page.getByLabel('Password').fill('three cherries and a ghost');
  await page.getByRole('button', { name: 'Create the account' }).click();

  await page.getByRole('link', { name: 'first' }).click();
  await expect(page.getByText('Score: 10')).toBeVisible();
  for (const arrow of 'Right Right Down Down Right Right Up Up Right Right Down Down'.split(' ')) {
    await page.keyboard.press(`Arrow${arrow}`);
  }
  await page.getByRole('button', { name: 'Save the score' }).click();

  await expect(screen.getByText('ada enters the table')).toBeVisible();
});
