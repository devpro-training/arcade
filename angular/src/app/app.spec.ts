import { ComponentFixture, TestBed } from '@angular/core/testing';
import { App } from './app';

describe('App', () => {
  let fixture: ComponentFixture<App>;
  let page: HTMLElement;

  beforeEach(async () => {
    fixture = TestBed.createComponent(App);
    page = fixture.nativeElement;
    await fixture.whenStable();
  });

  async function press(arrows: string) {
    for (const arrow of arrows.split(' ')) {
      document.dispatchEvent(new KeyboardEvent('keydown', { key: `Arrow${arrow}` }));
    }
    await fixture.whenStable();
  }

  async function click(name: string) {
    const buttons = [...page.querySelectorAll('button')];
    buttons.find((button) => button.textContent === name)!.click();
    await fixture.whenStable();
  }

  it('moves with the keyboard and with the buttons', async () => {
    await press('Right');
    expect(page.textContent).toContain('Score: 20');

    await click('Right');
    expect(page.textContent).toContain('Score: 30');
  });

  it('goes back in time', async () => {
    await press('Right Right');
    await click('Rewind');
    expect(page.textContent).toContain('Score: 20');
  });

  it('asks for a coin when the ghost catches the player', async () => {
    await press('Right Right Down Down Right Right Up Up Right Right Down Down');
    expect(page.textContent).toContain('Continue? 9');

    await click('Insert coin');
    expect(page.textContent).toContain('Score: 10');
  });
});
