import { createHash, randomUUID, scryptSync } from 'node:crypto';
import { createServer } from 'node:http';
import { type Duplex } from 'node:stream';
import { type Direction, type Maze, play } from '../src/app/round.ts';

const port = Number(process.env['PORT'] ?? 5080);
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
const screens = new Set<Duplex>();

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
    return answer(200, best());
  }

  if (request.method === 'POST' && pathname === '/live/negotiate') {
    const transport = { transport: 'WebSockets', transferFormats: ['Text'] };
    const connectionToken = randomUUID();
    return answer(200, {
      negotiateVersion: 1,
      connectionId: connectionToken,
      connectionToken,
      availableTransports: [transport],
    });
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
    screens.forEach((screen) =>
      send(screen, { type: 1, target: 'TableChanged', arguments: [best()] }),
    );
    const ending = outcome === 'playing' ? 'stopped' : outcome;
    return answer(201, { player, maze: found.name, points: score, ending });
  }

  problem(404, 'Not Found');
});

// opens a WebSocket by hand, because Node.js has a client for it and no server
server.on('upgrade', (request, screen) => {
  const secret = request.headers['sec-websocket-key'] + '258EAFA5-E914-47DA-95CA-C5AB0DC85B11';
  const accept = createHash('sha1').update(secret).digest('base64');
  const lines = [
    'HTTP/1.1 101 Switching Protocols',
    'Upgrade: websocket',
    'Connection: Upgrade',
    `Sec-WebSocket-Accept: ${accept}`,
  ];
  screen.write(lines.join('\r\n') + '\r\n\r\n');
  screens.add(screen);
  console.log(`Screens: ${screens.size}`);

  // answers the first message, which chooses the format, and keeps nothing of the others
  screen.once('data', () => send(screen, {}));
  screen.on('data', (data: Buffer) => {
    // reads each frame, because a goodbye can come in the same packet as another message
    for (let at = 0; at < data.length; at += 6 + (data[at + 1] & 0x7f)) {
      if ((data[at] & 0x0f) === 8) {
        screen.end();
      }
    }
  });
  screen.on('error', () => screen.destroy());
  screen.on('close', () => {
    screens.delete(screen);
    console.log(`Screens: ${screens.size}`);
  });
});

server.listen(port, '127.0.0.1', () => console.log(`The stand-in server listens on port ${port}`));

// tells each screen that the server is still there, as SignalR expects
setInterval(() => screens.forEach((screen) => send(screen, { type: 6 })), 10_000);

process.on('SIGTERM', () => {
  console.log('The stand-in server is closed');
  process.exit();
});

function best() {
  return scores.toSorted((a, b) => b.points - a.points).slice(0, 5);
}

function send(screen: Duplex, message: object) {
  const text = Buffer.from(JSON.stringify(message) + '\u001e');
  const size = text.length < 126 ? [text.length] : [126, text.length >> 8, text.length & 0xff];
  screen.write(Buffer.concat([Buffer.from([0x81, ...size]), text]));
}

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
