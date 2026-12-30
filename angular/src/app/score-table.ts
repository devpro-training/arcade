import { Component, inject } from '@angular/core';
import { ArcadeApi } from './arcade-api';

@Component({
  selector: 'app-score-table',
  template: `
    <h2>Best scores</h2>
    @if (scores.hasValue()) {
      <ol>
        @for (score of scores.value(); track $index) {
          <li>{{ score.player }}: {{ score.points }} in {{ score.maze }}</li>
        } @empty {
          <li>Nobody yet</li>
        }
      </ol>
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
export class ScoreTable {
  protected readonly scores = inject(ArcadeApi).scores;
}
