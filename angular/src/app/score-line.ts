import { Component, inject } from '@angular/core';
import { Game } from './game';

@Component({
  selector: 'app-score-line',
  template: `<p>
    Score: {{ game.round()?.score ?? 0 }}. Dots left: {{ game.round()?.dotsLeft ?? 0 }}.
  </p>`,
})
export class ScoreLine {
  protected readonly game = inject(Game);
}
