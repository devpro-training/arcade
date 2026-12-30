import { Component, computed, inject } from '@angular/core';
import { Router } from '@angular/router';
import { Account } from './account';
import { ArcadeApi } from './arcade-api';

@Component({
  selector: 'app-player-card',
  template: `
    <h2>{{ account.player()?.name }}</h2>
    <p>Rounds in the table of the best scores: {{ rounds() }}</p>
    <button type="button" (click)="leave()">Sign out</button>
  `,
})
export default class PlayerCard {
  protected readonly account = inject(Account);
  private readonly scores = inject(ArcadeApi).scores;
  private readonly router = inject(Router);

  protected readonly rounds = computed(() =>
    this.scores.hasValue()
      ? this.scores.value().filter(({ player }) => player === this.account.player()?.name).length
      : 0,
  );

  protected async leave() {
    await this.account.signOut();
    await this.router.navigateByUrl('/');
  }
}
