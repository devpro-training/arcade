import { HttpErrorResponse } from '@angular/common/http';
import { Component, inject, input, signal } from '@angular/core';
import { FormField, FormRoot, form, required } from '@angular/forms/signals';
import { Router, RouterLink } from '@angular/router';
import { Account, Credentials } from './account';
import { FieldErrors } from './field-errors';

@Component({
  selector: 'app-sign-in',
  imports: [FieldErrors, FormField, FormRoot, RouterLink],
  templateUrl: './sign-in.html',
})
export default class SignIn {
  readonly back = input<string>();

  private readonly account = inject(Account);
  private readonly router = inject(Router);

  protected readonly credentials = signal<Credentials>({ name: '', password: '' });
  protected readonly door = form(
    this.credentials,
    (path) => {
      required(path.name, { message: 'The name is missing.' });
      required(path.password, { message: 'The password is missing.' });
    },
    { submission: { action: () => this.enter() } },
  );

  private async enter() {
    try {
      await this.account.signIn(this.credentials());
    } catch (error) {
      return { kind: 'refused', message: explain(error) };
    }

    await this.router.navigateByUrl(this.back() ?? '/');
    return undefined;
  }
}

function explain(error: unknown): string {
  return error instanceof HttpErrorResponse && error.status === 401
    ? 'The name or the password is wrong.'
    : 'The arcade does not answer.';
}
