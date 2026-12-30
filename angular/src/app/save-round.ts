import { HttpErrorResponse } from '@angular/common/http';
import { Component, inject, signal } from '@angular/core';
import { Router, RouterLink } from '@angular/router';
import { Account } from './account';
import { ArcadeApi } from './arcade-api';
import { Game } from './game';

@Component({
  selector: 'app-save-round',
  imports: [RouterLink],
  template: `
    <button type="button" [disabled]="busy()" (click)="save()">Save the score</button>
    <p role="status">{{ message() }}</p>
    @if (stranger()) {
      <a routerLink="/sign-in" [queryParams]="{ back: router.url }">Sign in to save it</a>
    }
  `,
})
export class SaveRound {
  private readonly api = inject(ArcadeApi);
  private readonly game = inject(Game);
  private readonly account = inject(Account);
  protected readonly router = inject(Router);

  protected readonly busy = signal(false);
  protected readonly message = signal('');
  protected readonly stranger = signal(false);

  protected async save() {
    this.busy.set(true);

    try {
      const { player, points } = await this.api.save(this.game.maze()!.name, this.game.moves());
      this.message.set(`The arcade gives ${points} points to ${player}.`);
    } catch (error) {
      this.message.set(explain(error));
      this.busy.set(false);

      if (error instanceof HttpErrorResponse && error.status === 401) {
        this.stranger.set(true);
        await this.account.ask();
      }
    }
  }
}

function explain(error: unknown): string {
  const status = error instanceof HttpErrorResponse ? error.status : 0;
  return status === 401
    ? 'The arcade does not know who plays.'
    : 'The arcade does not answer. The round is still here.';
}
