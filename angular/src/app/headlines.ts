import { Observable, concat, filter, map, of, pairwise, switchMap, timer } from 'rxjs';
import { Score } from './arcade-api';

export function headlines(tables: Observable<Score[] | undefined>): Observable<string> {
  return tables.pipe(
    filter((table) => table !== undefined),
    pairwise(),
    map(([before, after]) => after.find((score) => !before.some((old) => same(old, score)))),
    filter((score) => score !== undefined),
    map(({ player, points }) => `${player} enters the table with ${points} points!`),
    switchMap((text) => concat(of(text), timer(3000).pipe(map(() => '')))),
  );
}

function same(one: Score, other: Score): boolean {
  return one.player === other.player && one.maze === other.maze && one.moves === other.moves;
}
