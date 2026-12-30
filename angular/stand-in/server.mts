import { randomUUID, scryptSync } from 'node:crypto';
import { createServer } from 'node:http';
import { type Direction, type Maze, play } from '../src/app/round.ts';

const port = 5080;
const delay = Number(process.env['DELAY'] ?? 0);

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

const accounts = new Map([['grace', hash('grace', 'a ghost ate my cherry')]]);
const sessions = new Map<string, string>();

const server = createServer(async (request, response) => {
  const answer = (status: number, body?: object) => {
    console.log(`${request.method} ${request.url} ${status}`);
    response.writeHead(status, { 'content-type': 'application/json' }).end(JSON.stringify(body));
  };
  const problem = (status: number, title: string) => answer(status, { title, status });
  const read = async () => JSON.parse(Buffer.concat(await request.toArray()).toString());
  const { pathname } = new URL(request.url!, 'http://localhost');
  const session = /arcade=([\w-]+)/.exec(request.headers.cookie ?? '')?.[1] ?? '';
  const player = sessions.get(session);

  await new Promise((resolve) => setTimeout(resolve, delay));

  if (request.method === 'GET' && pathname === '/mazes') {
    return answer(200, mazes);
  }

  if (request.method === 'GET' && pathname === '/scores') {
    return answer(200, scores.toSorted((a, b) => b.points - a.points).slice(0, 5));
  }

  if (request.method === 'POST' && pathname === '/account/register') {
    const { name, password } = await read();
    const errors: Record<string, string[]> = {};

    if (accounts.has(name)) {
      errors['DuplicateUserName'] = [`Username '${name}' is already taken.`];
    }

    if (password.length < 15) {
      errors['PasswordTooShort'] = ['Passwords must be at least 15 characters.'];
    }

    if (Object.keys(errors).length > 0) {
      return answer(400, { title: 'One or more validation errors occurred.', status: 400, errors });
    }

    accounts.set(name, hash(name, password));
    return answer(201);
  }

  if (request.method === 'POST' && pathname === '/account/sign-in') {
    const { name, password } = await read();

    if (accounts.get(name) !== hash(name, password)) {
      return problem(401, 'Unauthorized');
    }

    const ticket = randomUUID();
    sessions.set(ticket, name);
    response.setHeader('set-cookie', `arcade=${ticket}; HttpOnly; SameSite=Lax; Path=/`);
    return answer(204);
  }

  if (!player) {
    return problem(401, 'Unauthorized');
  }

  if (request.method === 'GET' && pathname === '/account') {
    return answer(200, { name: player, referee: false });
  }

  if (request.method === 'POST' && pathname === '/account/sign-out') {
    sessions.delete(session);
    return answer(204);
  }

  if (request.method === 'POST' && pathname === '/scores') {
    const asked = await read();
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

function hash(name: string, password: string) {
  return scryptSync(password, name, 32).toString('hex');
}

function record(player: string, maze: string, points: number, moves: string) {
  return { player, maze, points, moves, playedAt: new Date() };
}

function maze(name: string, ...lines: string[]): Maze {
  const row = lines.findIndex((line) => line.includes('S'));
  const rows = lines.map((line) => line.replace('S', '.'));
  const dots = rows.join('').replace(/[^.c]/g, '').length;
  return { name, dots, start: { row, column: lines[row].indexOf('S') }, rows };
}
