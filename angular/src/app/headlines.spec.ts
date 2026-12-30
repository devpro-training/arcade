import { Subject } from 'rxjs';
import { Score } from './arcade-api';
import { headlines } from './headlines';

describe('headlines', () => {
  const grace: Score = { player: 'grace', maze: 'first', points: 150, moves: 'RRDDRRUURR' };
  const linus: Score = { player: 'linus', maze: 'first', points: 30, moves: 'RR' };
  const ada: Score = { player: 'ada', maze: 'first', points: 20, moves: 'R' };
  let tables: Subject<Score[] | undefined>;
  let headline: string;

  beforeEach(() => {
    vi.useFakeTimers();
    tables = new Subject();
    headline = '';
    headlines(tables).subscribe((text) => (headline = text));
    tables.next(undefined);
    tables.next([grace]);
  });

  afterEach(() => vi.useRealTimers());

  it('says nothing about the first table', () => {
    expect(headline).toBe('');
  });

  it('announces a new score for three seconds', () => {
    tables.next([grace, linus]);
    expect(headline).toBe('linus enters the table with 30 points!');
    vi.advanceTimersByTime(3000);
    expect(headline).toBe('');
  });

  it('gives three seconds to the last one too', () => {
    tables.next([grace, linus]);
    vi.advanceTimersByTime(2000);
    tables.next([grace, linus, ada]);
    vi.advanceTimersByTime(2000);
    expect(headline).toBe('ada enters the table with 20 points!');
  });
});
