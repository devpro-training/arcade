export type Direction = 'U' | 'D' | 'L' | 'R';
export type Outcome = 'playing' | 'cleared' | 'caught';

export interface Position {
  readonly row: number;
  readonly column: number;
}

export interface Round {
  readonly tiles: readonly string[];
  readonly player: Position;
  readonly score: number;
  readonly dotsLeft: number;
  readonly outcome: Outcome;
}

export const firstMaze: readonly string[] = [
  '#########',
  '#...#..c#',
  '#.#.#.#.#',
  '#.#...#G#',
  '#########',
];

const points: Record<string, number> = { '.': 10, c: 50 };

export function play(maze: readonly string[], moves: readonly Direction[]): Round {
  const tiles = maze.map((line) => [...line]);
  let player: Position = { row: 1, column: 1 };
  let score = 0;
  let outcome: Outcome = 'playing';

  const eat = () => {
    score += points[tiles[player.row][player.column]] ?? 0;
    tiles[player.row][player.column] = ' ';
  };
  const dotsLeft = () => tiles.flat().filter((tile) => tile in points).length;

  eat();

  for (const move of moves) {
    const next = step(player, move);
    const tile = tiles[next.row][next.column];

    if (tile === '#') {
      continue;
    }

    player = next;

    if (tile === 'G') {
      outcome = 'caught';
      break;
    }

    eat();

    if (dotsLeft() === 0) {
      outcome = 'cleared';
      break;
    }
  }

  return {
    tiles: tiles.map((line) => line.join('')),
    player,
    score,
    dotsLeft: dotsLeft(),
    outcome,
  };
}

function step({ row, column }: Position, move: Direction): Position {
  switch (move) {
    case 'U':
      return { row: row - 1, column };
    case 'D':
      return { row: row + 1, column };
    case 'L':
      return { row, column: column - 1 };
    case 'R':
      return { row, column: column + 1 };
  }
}
