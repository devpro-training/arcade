import { Service } from '@angular/core';
import { HubConnectionBuilder } from '@microsoft/signalr';
import { Observable, retry, timer } from 'rxjs';
import { Score } from './arcade-api';

export type Message =
  | { readonly kind: 'open' }
  | { readonly kind: 'closed' }
  | { readonly kind: 'table'; readonly table: Score[] };

@Service()
export class Live {
  readonly messages = listen('/api/live').pipe(
    retry({
      delay: (_, attempt) => timer(Math.min(attempt, 5) * 1000),
      resetOnSuccess: true,
    }),
  );
}

function listen(address: string): Observable<Message> {
  return new Observable((screen) => {
    const connection = new HubConnectionBuilder().withUrl(address).build();

    connection.on('TableChanged', (table: Score[]) => screen.next({ kind: 'table', table }));
    connection.onclose((error) => {
      screen.next({ kind: 'closed' });
      screen.error(error);
    });
    connection.start().then(
      () => screen.next({ kind: 'open' }),
      (error) => screen.error(error),
    );

    return () => connection.stop();
  });
}
