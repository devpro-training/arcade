import { Component, inject } from '@angular/core';
import { Board } from './board';
import { Continue } from './continue';
import { Game } from './game';
import { Gamepad } from './gamepad';
import { MazeList } from './maze-list';
import { Direction } from './round';
import { SaveRound } from './save-round';
import { ScoreLine } from './score-line';
import { ScoreTable } from './score-table';

const keys: Record<string, Direction> = {
  ArrowUp: 'U',
  ArrowDown: 'D',
  ArrowLeft: 'L',
  ArrowRight: 'R',
};

@Component({
  selector: 'app-root',
  imports: [Board, Continue, Gamepad, MazeList, SaveRound, ScoreLine, ScoreTable],
  templateUrl: './app.html',
  host: { '(document:keydown)': 'press($event)' },
})
export class App {
  protected readonly game = inject(Game);

  protected press(event: KeyboardEvent) {
    if (event.key in keys) {
      event.preventDefault();
      this.game.move(keys[event.key]);
    }
  }
}
