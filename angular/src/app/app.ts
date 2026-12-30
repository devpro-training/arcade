import { Component, computed, signal } from '@angular/core';
import { Board } from './board';
import { Continue } from './continue';
import { Gamepad } from './gamepad';
import { Direction, firstMaze, play } from './round';

const keys: Record<string, Direction> = {
  ArrowUp: 'U',
  ArrowDown: 'D',
  ArrowLeft: 'L',
  ArrowRight: 'R',
};

@Component({
  selector: 'app-root',
  imports: [Board, Continue, Gamepad],
  templateUrl: './app.html',
  host: { '(document:keydown)': 'press($event)' },
})
export class App {
  protected readonly moves = signal<readonly Direction[]>([]);
  protected readonly round = computed(() => play(firstMaze, this.moves()));

  protected press(event: KeyboardEvent) {
    if (event.key in keys) {
      event.preventDefault();
      this.move(keys[event.key]);
    }
  }

  protected move(direction: Direction) {
    if (this.round().outcome === 'playing') {
      this.moves.update((moves) => [...moves, direction]);
    }
  }

  protected rewind() {
    this.moves.update((moves) => moves.slice(0, -1));
  }

  protected start() {
    this.moves.set([]);
  }
}
