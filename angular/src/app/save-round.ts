import { HttpErrorResponse } from '@angular/common/http';
import { Component, inject, signal } from '@angular/core';
import { ArcadeApi } from './arcade-api';
import { Game } from './game';

@Component({
  selector: 'app-save-round',
  template: `
    <button type="button" [disabled]="busy()" (click)="save()">Save the score</button>
    <p role="status">{{ message() }}</p>
  `,
})
export class SaveRound {
  private readonly api = inject(ArcadeApi);
  private readonly game = inject(Game);

  protected readonly busy = signal(false);
  protected readonly message = signal('');

  protected async save() {
    this.busy.set(true);

    try {
      const { player, points } = await this.api.save(this.game.maze()!.name, this.game.moves());
      this.message.set(`The arcade gives ${points} points to ${player}.`);
    } catch (error) {
      this.message.set(explain(error));
      this.busy.set(false);
    }
  }
}

function explain(error: unknown): string {
  const status = error instanceof HttpErrorResponse ? error.status : 0;
  return status === 401
    ? 'The arcade does not know who plays.'
    : 'The arcade does not answer. The round is still here.';
}
