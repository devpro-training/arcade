import { Component, computed, input } from '@angular/core';
import { Round } from './round';

const looks: Record<string, string> = {
  '#': 'wall',
  '.': 'dot',
  c: 'cherry',
  G: 'ghost',
  ' ': 'floor',
};

@Component({
  selector: 'app-board',
  template: `
    @for (look of squares(); track $index) {
      <span [class]="look"></span>
    }
  `,
  styleUrl: './board.css',
  host: {
    role: 'img',
    'aria-label': 'Maze',
    '[style.--columns]': 'round().tiles[0].length',
  },
})
export class Board {
  readonly round = input.required<Round>();

  protected readonly squares = computed(() => {
    const { tiles, player, outcome } = this.round();
    const squares = tiles.flatMap((line) => [...line].map((tile) => looks[tile]));

    if (outcome !== 'caught') {
      squares[player.row * tiles[0].length + player.column] = 'player';
    }

    return squares;
  });
}
