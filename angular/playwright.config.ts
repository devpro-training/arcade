import { defineConfig } from '@playwright/test';

export default defineConfig({
  testDir: 'e2e',
  timeout: 15_000,
  expect: { timeout: 5_000 },
  use: { baseURL: 'http://localhost:8081' },
  // starts an arcade with no player for each run, on ports that nobody else uses
  webServer: [
    {
      command: 'node stand-in/server.mts',
      env: { PORT: '5081' },
      url: 'http://127.0.0.1:5081/mazes',
      timeout: 10_000,
    },
    {
      command: 'caddy run',
      // drops the log, where Caddy writes a line for each normal event
      stderr: 'ignore',
      env: { PORT: '8081', API: '127.0.0.1:5081' },
      url: 'http://localhost:8081',
      timeout: 10_000,
    },
  ],
});
