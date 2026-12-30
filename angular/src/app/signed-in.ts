import { inject } from '@angular/core';
import { CanActivateFn, Router } from '@angular/router';
import { Account } from './account';

export const signedIn: CanActivateFn = async (route, state) => {
  const account = inject(Account);
  const router = inject(Router);
  await account.ready;

  return account.player()
    ? true
    : router.createUrlTree(['/sign-in'], { queryParams: { back: state.url } });
};
