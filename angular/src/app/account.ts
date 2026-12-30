import { HttpClient } from '@angular/common/http';
import { Service, inject, signal } from '@angular/core';
import { firstValueFrom } from 'rxjs';

export interface Credentials {
  readonly name: string;
  readonly password: string;
}

export interface Player {
  readonly name: string;
  readonly referee: boolean;
}

@Service()
export class Account {
  private readonly http = inject(HttpClient);
  private readonly current = signal<Player | undefined>(undefined);

  readonly player = this.current.asReadonly();
  readonly ready = this.ask();

  async ask() {
    try {
      this.current.set(await firstValueFrom(this.http.get<Player>('/api/account')));
    } catch {
      this.current.set(undefined);
    }
  }

  async register(credentials: Credentials) {
    await firstValueFrom(this.http.post('/api/account/register', credentials));
    await this.signIn(credentials);
  }

  async signIn(credentials: Credentials) {
    await firstValueFrom(this.http.post('/api/account/sign-in', credentials));
    await this.ask();
  }

  async signOut() {
    await firstValueFrom(this.http.post('/api/account/sign-out', null));
    this.current.set(undefined);
  }
}
