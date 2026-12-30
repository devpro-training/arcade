import { Component, computed, inject, signal } from '@angular/core';
import { takeUntilDestroyed, toObservable, toSignal } from '@angular/core/rxjs-interop';
import { RouterLink } from '@angular/router';
import { ArcadeApi } from './arcade-api';
import { headlines } from './headlines';
import { Live } from './live';

@Component({
  selector: 'app-score-table',
  imports: [RouterLink],
  template: `
    <h2>Best scores</h2>
    <p>{{ connected() ? 'Live' : 'Waiting for the arcade' }}</p>
    <p role="status">{{ headline() }}</p>
    @if (scores.hasValue()) {
      <ol>
        @for (score of scores.value(); track $index) {
          <li>
            {{ score.player }}: {{ score.points }} in {{ score.maze }}
            <a [routerLink]="['/replay', score.maze, score.moves]">Watch</a>
          </li>
        } @empty {
          <li>Nobody yet</li>
        }
      </ol>
    } @else if (scores.error()) {
      <p role="alert">The arcade does not answer.</p>
    }
  `,
  styles: `
    ol {
      display: inline-block;
      margin: 0;
      text-align: left;
    }
  `,
})
export default class ScoreTable {
  protected readonly scores = inject(ArcadeApi).scores;
  protected readonly connected = signal(false);

  private readonly table = computed(() =>
    this.scores.hasValue() ? this.scores.value() : undefined,
  );
  protected readonly headline = toSignal(headlines(toObservable(this.table)), { initialValue: '' });

  constructor() {
    inject(Live)
      .messages.pipe(takeUntilDestroyed())
      .subscribe((message) => {
        if (message.kind === 'table') {
          this.scores.set(message.table);
          return;
        }

        this.connected.set(message.kind === 'open');

        if (message.kind === 'open') {
          this.scores.reload();
        }
      });
  }
}
