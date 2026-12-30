import { DOCUMENT, inject } from '@angular/core';
import { NavigationError, Router } from '@angular/router';

// asks the server for the address, because a new release removed the file that this version wanted
export function openAgain({ url }: NavigationError) {
  // stops after one try, because the first page of a visit comes from the server already
  if (inject(Router).lastSuccessfulNavigation()) {
    inject(DOCUMENT).location.assign(url);
  }
}
