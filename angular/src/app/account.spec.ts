import { HttpTestingController, provideHttpClientTesting } from '@angular/common/http/testing';
import { TestBed } from '@angular/core/testing';
import { Router, provideRouter, withComponentInputBinding } from '@angular/router';
import { RouterTestingHarness } from '@angular/router/testing';
import { Account } from './account';
import { routes } from './routes';

describe('account', () => {
  const refused = { status: 401, statusText: 'Unauthorized' };
  let arcade: HttpTestingController;
  let harness: RouterTestingHarness;

  beforeEach(async () => {
    TestBed.configureTestingModule({
      providers: [provideHttpClientTesting(), provideRouter(routes, withComponentInputBinding())],
    });
    arcade = TestBed.inject(HttpTestingController);
    harness = await RouterTestingHarness.create();
    TestBed.inject(Account);
    arcade.expectOne('/api/account').flush(null, refused);
  });

  const page = () => harness.routeNativeElement!;

  async function send(name: string, password: string) {
    const values = [name, password];
    page()
      .querySelectorAll('input')
      .forEach((input, index) => {
        input.value = values[index];
        input.dispatchEvent(new Event('input'));
      });
    page().querySelector('button')!.click();
    await harness.fixture.whenStable();
  }

  function answer(address: string, body: object | null, status: number) {
    arcade.expectOne(address).flush(body, { status, statusText: 'Answer' });
  }

  it('sends nothing when the form is empty', async () => {
    await harness.navigateByUrl('/sign-in');
    await send('', '');
    expect(page().textContent).toContain('The name is missing.');
    arcade.expectNone('/api/account/sign-in');
  });

  it('refuses an empty password for a new account', async () => {
    await harness.navigateByUrl('/register');
    await send('ada', '');
    expect(page().textContent).toContain('The password is missing.');
  });

  it('refuses a password that contains the name', async () => {
    await harness.navigateByUrl('/register');
    await send('Ada', 'my name is ada and I play');
    expect(page().textContent).toContain('The password contains the name.');
  });

  it('shows the answer of the server', async () => {
    await harness.navigateByUrl('/register');
    const sent = send('grace', 'a ghost ate my cherry');
    const errors = { DuplicateUserName: ['This name is taken.'] };
    answer('/api/account/register', { errors }, 400);
    await sent;
    expect(page().textContent).toContain('This name is taken.');
  });

  it('sends a stranger to the sign-in, then back', async () => {
    await harness.navigateByUrl('/account');
    expect(TestBed.inject(Router).url).toBe('/sign-in?back=%2Faccount');

    const sent = send('ada', 'a ghost ate my cherry');
    answer('/api/account/sign-in', null, 204);
    await vi.waitFor(() => answer('/api/account', { name: 'ada', referee: false }, 200));
    await sent;
    await vi.waitFor(() => expect(TestBed.inject(Router).url).toBe('/account'));
  });
});
