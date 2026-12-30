import { Component, computed, effect, inject, input } from '@angular/core';
import { RouterLink } from '@angular/router';
import { ArcadeApi } from './arcade-api';
import { Board } from './board';
import { Continue } from './continue';
import { Game } from './game';
import { Gamepad } from './gamepad';
import { Direction } from './round';
import { SaveRound } from './save-round';
import { ScoreLine } from './score-line';
import { Waiting } from './waiting';

const keys: Record<string, Direction> = {
  ArrowUp: 'U',
  ArrowDown: 'D',
  ArrowLeft: 'L',
  ArrowRight: 'R',
};

@Component({
  selector: 'app-maze-page',
  imports: [Board, Continue, Gamepad, RouterLink, SaveRound, ScoreLine, Waiting],
  templateUrl: './maze-page.html',
  host: { '(document:keydown)': 'press($event)' },
})
export class MazePage {
  readonly name = input.required<string>();

  protected readonly game = inject(Game);
  private readonly api = inject(ArcadeApi);
  protected readonly maze = computed(() => this.api.maze(this.name()));

  constructor() {
    effect(() => {
      const maze = this.maze();

      if (maze && maze.name !== this.game.maze()?.name) {
        this.game.start(maze);
      }
    });
  }

  protected press(event: KeyboardEvent) {
    if (event.key in keys) {
      event.preventDefault();
      this.game.move(keys[event.key]);
    }
  }
}
