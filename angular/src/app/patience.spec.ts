import { HttpClient, provideHttpClient, withInterceptors } from '@angular/common/http';
import { HttpTestingController, provideHttpClientTesting } from '@angular/common/http/testing';
import { TestBed } from '@angular/core/testing';
import { patience } from './patience';

describe('patience', () => {
  const failure = { status: 500, statusText: 'The server is closed' };
  let http: HttpClient;
  let arcade: HttpTestingController;

  beforeEach(() => {
    vi.useFakeTimers();
    TestBed.configureTestingModule({
      providers: [provideHttpClient(withInterceptors([patience])), provideHttpClientTesting()],
    });
    http = TestBed.inject(HttpClient);
    arcade = TestBed.inject(HttpTestingController);
  });

  afterEach(() => vi.useRealTimers());

  it('asks again after one second', () => {
    let answer: unknown;
    http.get('/api/mazes').subscribe((mazes) => (answer = mazes));

    arcade.expectOne('/api/mazes').flush(null, failure);
    arcade.expectNone('/api/mazes');
    vi.advanceTimersByTime(1000);
    arcade.expectOne('/api/mazes').flush([]);

    expect(answer).toEqual([]);
  });

  it('never sends a round twice', () => {
    let status = 0;
    http.post('/api/scores', {}).subscribe({ error: (error) => (status = error.status) });

    arcade.expectOne('/api/scores').flush(null, failure);
    vi.advanceTimersByTime(60_000);

    arcade.expectNone('/api/scores');
    expect(status).toBe(500);
  });
});
