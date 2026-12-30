import { Component, inject } from '@angular/core';
import { ArcadeApi } from './arcade-api';
import { Game } from './game';

@Component({
  selector: 'app-maze-list',
  template: `
    @if (mazes.hasValue()) {
      @for (maze of mazes.value(); track maze.name) {
        <button type="button" (click)="game.start(maze)">{{ maze.name }}</button>
      } @empty {
        <p>There is no maze today.</p>
      }
    } @else if (mazes.error()) {
      <p role="alert">The arcade does not answer.</p>
      <button type="button" (click)="api.reload()">Try again</button>
    } @else {
      <p>The mazes are on their way.</p>
    }
  `,
})
export class MazeList {
  protected readonly api = inject(ArcadeApi);
  protected readonly mazes = this.api.mazes;
  protected readonly game = inject(Game);
}
