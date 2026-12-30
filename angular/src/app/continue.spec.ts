import { TestBed } from '@angular/core/testing';
import { Continue } from './continue';

describe('Continue', () => {
  beforeEach(() => vi.useFakeTimers());
  afterEach(() => vi.useRealTimers());

  it('counts down to the end of the game', async () => {
    const fixture = TestBed.createComponent(Continue);
    const page: HTMLElement = fixture.nativeElement;

    await vi.advanceTimersByTimeAsync(2500);
    expect(page.textContent).toContain('Continue? 7');

    await vi.advanceTimersByTimeAsync(20_000);
    expect(page.textContent).toContain('Game over');
  });

  it('stops its timer when it leaves the page', async () => {
    const fixture = TestBed.createComponent(Continue);
    fixture.destroy();

    await vi.advanceTimersByTimeAsync(1000);
    expect(vi.getTimerCount()).toBe(0);
  });
});
