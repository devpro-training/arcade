import { firstMaze } from './first-maze';
import { Direction, play } from './round';

const round = (moves: string) => play(firstMaze, [...moves] as Direction[]);

describe('play', () => {
  it('clears the maze with a perfect round', () => {
    expect(round('DDUURRDDRRUURRD')).toMatchObject({ outcome: 'cleared', score: 180 });
  });

  it('stops the player at a wall', () => {
    expect(round('ULUL')).toMatchObject({ outcome: 'playing', score: 10, dotsLeft: 13 });
  });

  it('ends the round at the ghost', () => {
    expect(round('RRDDRRUURRDD')).toMatchObject({
      outcome: 'caught',
      score: 160,
      player: { row: 3, column: 7 },
    });
  });
});
