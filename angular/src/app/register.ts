import { HttpErrorResponse } from '@angular/common/http';
import { Component, inject, input, signal } from '@angular/core';
import {
  FieldTree,
  FormField,
  FormRoot,
  form,
  maxLength,
  minLength,
  required,
  validate,
} from '@angular/forms/signals';
import { Router } from '@angular/router';
import { Account, Credentials } from './account';
import { FieldErrors } from './field-errors';

@Component({
  selector: 'app-register',
  imports: [FieldErrors, FormField, FormRoot],
  templateUrl: './register.html',
})
export default class Register {
  readonly back = input<string>();

  private readonly account = inject(Account);
  private readonly router = inject(Router);

  protected readonly credentials = signal<Credentials>({ name: '', password: '' });
  protected readonly card = form(
    this.credentials,
    (path) => {
      required(path.name, { message: 'The name is missing.' });
      maxLength(path.name, 20, { message: 'The name has 20 characters at most.' });
      required(path.password, { message: 'The password is missing.' });
      minLength(path.password, 15, { message: 'The password has 15 characters or more.' });
      validate(path.password, ({ value, valueOf }) => {
        const name = valueOf(path.name).toLowerCase();
        return name && value().toLowerCase().includes(name)
          ? { kind: 'name', message: 'The password contains the name.' }
          : undefined;
      });
    },
    { submission: { action: (card) => this.create(card) } },
  );

  private async create(card: FieldTree<Credentials>) {
    try {
      await this.account.register(card().value());
    } catch (error) {
      return explain(error, card);
    }

    await this.router.navigateByUrl(this.back() ?? '/');
    return undefined;
  }
}

function explain(error: unknown, card: FieldTree<Credentials>) {
  if (!(error instanceof HttpErrorResponse) || error.status !== 400) {
    return [{ kind: 'closed', message: 'The arcade does not answer.' }];
  }

  const problems: Record<string, string[]> = error.error.errors;

  return Object.entries(problems).map(([code, messages]) => ({
    kind: code,
    message: messages.join(' '),
    fieldTree: code.startsWith('Password') ? card.password : card.name,
  }));
}
