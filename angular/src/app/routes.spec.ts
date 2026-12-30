import { HttpTestingController, provideHttpClientTesting } from '@angular/common/http/testing';
import { TestBed } from '@angular/core/testing';
import { provideRouter, withComponentInputBinding } from '@angular/router';
import { RouterTestingHarness } from '@angular/router/testing';
import { NEVER } from 'rxjs';
import { firstMaze } from './first-maze';
import { Game } from './game';
import { Live } from './live';
import { routes } from './routes';

describe('routes', () => {
  let harness: RouterTestingHarness;

  beforeEach(async () => {
    TestBed.configureTestingModule({
      providers: [
        provideHttpClientTesting(),
        provideRouter(routes, withComponentInputBinding()),
        { provide: Live, useValue: { messages: NEVER } },
      ],
    });
    harness = await RouterTestingHarness.create('/');
    const arcade = TestBed.inject(HttpTestingController);
    const score = { player: 'grace', maze: 'first', points: 30, moves: 'RR' };
    arcade.expectOne('/api/mazes').flush([firstMaze]);
    arcade.expectOne('/api/scores?top=5').flush([score]);
  });

  async function open(address: string) {
    await harness.navigateByUrl(address);
    await harness.fixture.whenStable();
    return harness.routeNativeElement!;
  }

  const link = (page: HTMLElement) => page.querySelector('a')!.getAttribute('href');

  it('gives an address to each maze', async () => {
    expect(link(await open('/'))).toBe('/mazes/first');
  });

  it('gives an address to each round', async () => {
    expect(link(await open('/scores'))).toBe('/replay/first/RR');
  });

  it('explains a wrong address', async () => {
    expect((await open('/nowhere')).textContent).toContain('no page at this address');
    expect((await open('/mazes/castle')).textContent).toContain('no maze with this name');
  });

  it('keeps the round during a visit to another page', async () => {
    await open('/mazes/first');
    TestBed.inject(Game).move('R');
    await open('/scores');
    expect((await open('/mazes/first')).textContent).toContain('Score: 20');
  });

  it('plays only the letters that are moves', async () => {
    expect((await open('/replay/first/RxR')).textContent).toContain('Move 0 of 2');
  });
});
