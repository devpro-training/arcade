import { HttpClient, httpResource } from '@angular/common/http';
import { Service, inject } from '@angular/core';
import { firstValueFrom } from 'rxjs';
import { Direction, Maze } from './round';

export interface Score {
  readonly player: string;
  readonly maze: string;
  readonly points: number;
}

@Service()
export class ArcadeApi {
  private readonly http = inject(HttpClient);

  readonly mazes = httpResource<Maze[]>(() => '/api/mazes');
  readonly scores = httpResource<Score[]>(() => '/api/scores?top=5');

  reload() {
    this.mazes.reload();
    this.scores.reload();
  }

  async save(maze: string, moves: readonly Direction[]): Promise<Score> {
    const score = await firstValueFrom(
      this.http.post<Score>('/api/scores', { maze, moves: moves.join('') }),
    );
    this.scores.reload();
    return score;
  }
}
