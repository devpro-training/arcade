import { createServer } from 'node:http';
import { type Direction, type Maze, play } from '../src/app/round.ts';

const port = 5080;
const delay = Number(process.env['DELAY'] ?? 0);
const player = process.env['PLAYER'] ?? 'ada';

const mazes: Maze[] = [
  maze('first', '#########', '#S..#..c#', '#.#.#.#.#', '#.#...#G#', '#########'),
  maze(
    'tunnel',
    '###########',
    '#S...#...c#',
    '#.##.#.##.#',
    '#.........#',
    '#####G#####',
    '###########',
  ),
  maze('twins', '#######', '#c.S.c#', '#.#.#.#', '#..G..#', '#######'),
];

const scores = [record('grace', 'first', 150, 'RRDDRRUURR')];

const server = createServer(async (request, response) => {
  const answer = (status: number, body: object) => {
    console.log(`${request.method} ${request.url} ${status}`);
    response.writeHead(status, { 'content-type': 'application/json' }).end(JSON.stringify(body));
  };
  const problem = (status: number, title: string) => answer(status, { title, status });
  const { pathname } = new URL(request.url!, 'http://localhost');

  await new Promise((resolve) => setTimeout(resolve, delay));

  if (request.method === 'GET' && pathname === '/mazes') {
    return answer(200, mazes);
  }

  if (request.method === 'GET' && pathname === '/scores') {
    return answer(200, scores.toSorted((a, b) => b.points - a.points).slice(0, 5));
  }

  if (request.method === 'POST' && pathname === '/scores') {
    if (!player) {
      return problem(401, 'Unauthorized');
    }

    const asked = JSON.parse(Buffer.concat(await request.toArray()).toString());
    const found = mazes.find(({ name }) => name === asked.maze);

    if (!found) {
      return problem(404, 'Not Found');
    }

    const { score, outcome } = play(found, [...asked.moves] as Direction[]);
    scores.push(record(player, found.name, score, asked.moves));
    const ending = outcome === 'playing' ? 'stopped' : outcome;
    return answer(201, { player, maze: found.name, points: score, ending });
  }

  problem(404, 'Not Found');
});

server.listen(port, '127.0.0.1', () => console.log(`The stand-in server listens on port ${port}`));

process.on('SIGTERM', () => {
  console.log('The stand-in server is closed');
  process.exit();
});

function record(player: string, maze: string, points: number, moves: string) {
  return { player, maze, points, moves, playedAt: new Date() };
}

function maze(name: string, ...lines: string[]): Maze {
  const row = lines.findIndex((line) => line.includes('S'));
  const rows = lines.map((line) => line.replace('S', '.'));
  const dots = rows.join('').replace(/[^.c]/g, '').length;
  return { name, dots, start: { row, column: lines[row].indexOf('S') }, rows };
}
