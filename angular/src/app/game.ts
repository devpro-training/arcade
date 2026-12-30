import { Service, computed, signal } from '@angular/core';
import { Direction, Maze, play } from './round';

@Service()
export class Game {
  private readonly currentMaze = signal<Maze | undefined>(undefined);
  private readonly currentMoves = signal<readonly Direction[]>([]);

  readonly maze = this.currentMaze.asReadonly();
  readonly moves = this.currentMoves.asReadonly();
  readonly round = computed(() => {
    const maze = this.maze();
    return maze && play(maze, this.moves());
  });

  start(maze = this.maze()) {
    this.currentMaze.set(maze);
    this.currentMoves.set([]);
  }

  move(direction: Direction) {
    if (this.round()?.outcome === 'playing') {
      this.currentMoves.update((moves) => [...moves, direction]);
    }
  }

  rewind() {
    this.currentMoves.update((moves) => moves.slice(0, -1));
  }
}
