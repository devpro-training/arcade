import { HttpTestingController, provideHttpClientTesting } from '@angular/common/http/testing';
import { ComponentFixture, TestBed } from '@angular/core/testing';
import { provideRouter } from '@angular/router';
import { Subject } from 'rxjs';
import { Live, Message } from './live';
import ScoreTable from './score-table';

describe('ScoreTable', () => {
  const linus = { player: 'linus', maze: 'first', points: 30, moves: 'RR' };
  let messages: Subject<Message>;
  let arcade: HttpTestingController;
  let fixture: ComponentFixture<ScoreTable>;

  beforeEach(async () => {
    messages = new Subject();
    TestBed.configureTestingModule({
      providers: [
        provideHttpClientTesting(),
        provideRouter([]),
        { provide: Live, useValue: { messages } },
      ],
    });
    arcade = TestBed.inject(HttpTestingController);
    fixture = TestBed.createComponent(ScoreTable);
    fixture.detectChanges();
    arcade.expectOne('/api/scores?top=5').flush([]);
    arcade.expectOne('/api/mazes').flush([]);
    await fixture.whenStable();
  });

  it('shows the table of a message', async () => {
    messages.next({ kind: 'table', table: [linus] });
    await fixture.whenStable();
    expect(fixture.nativeElement.textContent).toContain('linus: 30 in first');
  });

  it('asks for the table again when the connection opens', async () => {
    messages.next({ kind: 'closed' });
    await fixture.whenStable();
    expect(fixture.nativeElement.textContent).toContain('Waiting for the arcade');

    messages.next({ kind: 'open' });
    fixture.detectChanges();
    arcade.expectOne('/api/scores?top=5').flush([linus]);
    await fixture.whenStable();
    expect(fixture.nativeElement.textContent).toContain('Live');
    expect(fixture.nativeElement.textContent).toContain('linus: 30 in first');
  });

  it('stops listening when the player leaves', () => {
    expect(messages.observed).toBe(true);
    fixture.destroy();
    expect(messages.observed).toBe(false);
  });
});
