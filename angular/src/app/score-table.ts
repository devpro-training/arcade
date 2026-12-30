import { Component, inject } from '@angular/core';
import { RouterLink } from '@angular/router';
import { ArcadeApi } from './arcade-api';

@Component({
  selector: 'app-score-table',
  imports: [RouterLink],
  template: `
    <h2>Best scores</h2>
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
}
