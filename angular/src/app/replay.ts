import { Component, OnDestroy, computed, inject, input, signal } from '@angular/core';
import { ArcadeApi } from './arcade-api';
import { Board } from './board';
import { Direction, play } from './round';
import { Waiting } from './waiting';

@Component({
  selector: 'app-replay',
  imports: [Board, Waiting],
  template: `
    <h2>Replay in {{ name() }}</h2>
    @if (round(); as round) {
      <p>Move {{ shown().length }} of {{ directions().length }}. Score: {{ round.score }}.</p>
      <app-board [round]="round" />
      <button type="button" (click)="step.set(0)">Watch again</button>
    } @else {
      <app-waiting>
        <p>There is no maze with this name.</p>
      </app-waiting>
    }
  `,
})
export default class Replay implements OnDestroy {
  readonly name = input.required<string>();
  readonly moves = input.required<string>();

  private readonly api = inject(ArcadeApi);

  protected readonly step = signal(0);
  protected readonly directions = computed(() => [...this.moves()].filter(isDirection));
  protected readonly shown = computed(() => this.directions().slice(0, this.step()));
  protected readonly round = computed(() => {
    const maze = this.api.maze(this.name());
    return maze && play(maze, this.shown());
  });

  private readonly timer = setInterval(() => this.step.update((step) => step + 1), 300);

  ngOnDestroy() {
    clearInterval(this.timer);
  }
}

function isDirection(letter: string): letter is Direction {
  return 'UDLR'.includes(letter);
}
