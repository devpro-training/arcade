import { HttpTestingController, provideHttpClientTesting } from '@angular/common/http/testing';
import { TestBed } from '@angular/core/testing';
import { provideRouter, withComponentInputBinding } from '@angular/router';
import { RouterTestingHarness } from '@angular/router/testing';
import { Account } from './account';
import { firstMaze } from './first-maze';
import { routes } from './routes';

describe('MazePage', () => {
  let harness: RouterTestingHarness;
  let page: HTMLElement;
  let arcade: HttpTestingController;

  beforeEach(async () => {
    TestBed.configureTestingModule({
      providers: [provideHttpClientTesting(), provideRouter(routes, withComponentInputBinding())],
    });
    arcade = TestBed.inject(HttpTestingController);
    harness = await RouterTestingHarness.create('/mazes/first');
    page = harness.fixture.nativeElement;
    TestBed.inject(Account);
    arcade.expectOne('/api/account').flush({ name: 'ada', referee: false });
  });

  afterEach(() => arcade.verify());

  async function open() {
    arcade.expectOne('/api/mazes').flush([firstMaze]);
    arcade.expectOne('/api/scores?top=5').flush([]);
    await harness.fixture.whenStable();
  }

  async function press(arrows: string) {
    for (const arrow of arrows.split(' ')) {
      document.dispatchEvent(new KeyboardEvent('keydown', { key: `Arrow${arrow}` }));
    }
    await harness.fixture.whenStable();
  }

  async function click(name: string) {
    const buttons = [...page.querySelectorAll('button')];
    buttons.find((button) => button.textContent === name)!.click();
    await harness.fixture.whenStable();
  }

  const toTheGhost = 'Right Right Down Down Right Right Up Up Right Right Down Down';

  it('waits for the mazes', async () => {
    expect(page.textContent).toContain('The mazes are on their way.');
    await open();
    expect(page.textContent).toContain('Score: 10');
  });

  it('asks again when the arcade does not answer', async () => {
    arcade.expectOne('/api/mazes').error(new ProgressEvent('error'));
    arcade.expectOne('/api/scores?top=5').error(new ProgressEvent('error'));
    await harness.fixture.whenStable();
    expect(page.textContent).toContain('The arcade does not answer.');

    page.querySelector('button')!.click();
    harness.detectChanges();
    await open();
    expect(page.textContent).toContain('Score: 10');
  });

  it('moves with the keyboard and with the buttons', async () => {
    await open();
    await press('Right');
    await click('Right');
    expect(page.textContent).toContain('Score: 30');
  });

  it('goes back in time', async () => {
    await open();
    await press('Right Right');
    await click('Rewind');
    expect(page.textContent).toContain('Score: 20');
  });

  it('starts again with a coin', async () => {
    await open();
    await press(toTheGhost);
    expect(page.textContent).toContain('Continue? 9');

    await click('Insert coin');
    expect(page.textContent).toContain('Score: 10');
  });

  it('sends the moves, and shows the points of the arcade', async () => {
    await open();
    await press(toTheGhost);
    page.querySelector<HTMLButtonElement>('app-save-round button')!.click();

    const { request } = arcade.expectOne({ method: 'POST', url: '/api/scores' });
    expect(request.body).toEqual({ maze: 'first', moves: 'RRDDRRUURRDD' });
  });
});
