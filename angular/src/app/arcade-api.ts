import { HttpClient, httpResource } from '@angular/common/http';
import { Service, inject } from '@angular/core';
import { firstValueFrom } from 'rxjs';
import { Direction, Maze } from './round';

export interface Score {
  readonly player: string;
  readonly maze: string;
  readonly points: number;
  readonly moves: string;
}

@Service()
export class ArcadeApi {
  private readonly http = inject(HttpClient);

  readonly mazes = httpResource<Maze[]>(() => '/api/mazes');
  readonly scores = httpResource<Score[]>(() => '/api/scores?top=5');

  maze(name: string): Maze | undefined {
    return this.mazes.hasValue()
      ? this.mazes.value().find((maze) => maze.name === name)
      : undefined;
  }

  reload() {
    this.mazes.reload();
    this.scores.reload();
  }

  async save(maze: string, moves: readonly Direction[]): Promise<Omit<Score, 'moves'>> {
    const score = await firstValueFrom(
      this.http.post<Omit<Score, 'moves'>>('/api/scores', { maze, moves: moves.join('') }),
    );
    this.scores.reload();
    return score;
  }
}
