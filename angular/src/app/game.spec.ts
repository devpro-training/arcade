import { TestBed } from '@angular/core/testing';
import { firstMaze } from './first-maze';
import { Game } from './game';

describe('Game', () => {
  let game: Game;

  beforeEach(() => {
    game = TestBed.inject(Game);
  });

  it('has no round before a maze', () => {
    expect(game.round()).toBeUndefined();
  });

  it('keeps one round for everybody', () => {
    game.start(firstMaze);
    game.move('R');
    expect(TestBed.inject(Game).round()?.score).toBe(20);
  });

  it('starts the same maze again', () => {
    game.start(firstMaze);
    game.move('R');
    game.start();
    expect(game.maze()).toBe(firstMaze);
    expect(game.moves()).toEqual([]);
  });
});
