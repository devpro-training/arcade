import { Component, inject } from '@angular/core';
import { RouterLink } from '@angular/router';
import { ArcadeApi } from './arcade-api';
import { Waiting } from './waiting';

@Component({
  selector: 'app-lobby',
  imports: [RouterLink, Waiting],
  template: `
    <h2>Choose a maze</h2>
    @if (mazes.hasValue()) {
      @for (maze of mazes.value(); track maze.name) {
        <p>
          <a [routerLink]="['/mazes', maze.name]">{{ maze.name }}</a>
        </p>
      } @empty {
        <p>There is no maze today.</p>
      }
    } @else {
      <app-waiting />
    }
  `,
})
export class Lobby {
  protected readonly mazes = inject(ArcadeApi).mazes;
}
