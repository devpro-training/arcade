// plays rounds in the maze "first" as linus, two seconds apart, one for each argument, such as RR RRDD
const api = 'http://127.0.0.1:5080';
const linus = { name: 'linus', password: 'a ghost ate my cherry' };
const rounds = process.argv.slice(2);

const post = (address: string, body: object, cookie = '') =>
  fetch(api + address, {
    method: 'POST',
    headers: { 'content-type': 'application/json', cookie },
    body: JSON.stringify(body),
  });

await post('/account/register', linus);
const session = (await post('/account/sign-in', linus)).headers.get('set-cookie') ?? '';

console.log(`linus is ready, rounds to play: ${rounds.length}`);

for (const moves of rounds) {
  await new Promise((resolve) => setTimeout(resolve, 2000));
  const answer = await post('/scores', { maze: 'first', moves }, session.split(';')[0]);
  const { points } = (await answer.json()) as { points: number };
  console.log(`linus has ${points} points`);
}
