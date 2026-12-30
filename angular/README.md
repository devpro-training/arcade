# Arcade in Angular

The maze of the arcade in the browser, played with the keyboard or with four buttons.
The mazes and the scores come from the API of the arcade.

## Files

The components are in `src/app`, and the rules know nothing about Angular:

- `round.ts` holds the rules: `play` takes a maze and all the moves, and gives the state of the round.
- `Game` is the service that keeps the maze and the moves, for all the components.
- `ArcadeApi` is the service that asks the API for the mazes and the scores, and sends a round.
- `Account` is the service that knows who plays, and it opens and closes the session.
- `Live` is the service that listens to the messages of the API, and connects again after a failure.
- `headlines` makes a text of three seconds from each new score.
- `openAgain` loads an address from the server when a new release removed the file of its page.
- `patience` is the interceptor that tries a `GET` again when the API does not answer.
- `routes.ts` joins each address to a page, and loads the scores and the replay only when somebody opens them.
- `App` has the menu, and the place where the router puts the page.
- `Lobby` lists the mazes, and `NotFound` answers a wrong address.
- `MazePage` starts the maze of its address, reads the keyboard, and shows what each moment of the game needs.
- `Replay` plays again the round that is in its address, such as `/replay/first/RRDD`.
- `SignIn` and `Register` are the forms, and `FieldErrors` shows the messages of a field.
- `signedIn` is the guard that sends a stranger to the sign-in, and `PlayerCard` is the page behind it.
- `ScoreLine`, `ScoreTable` and `SaveRound` show the score, the best scores and the button that saves.
- `Waiting` tells the player that the mazes are on their way, or that the API does not answer.
- `Board` draws a round.
- `Gamepad` sends a direction to its parent.
- `Continue` counts down after the ghost, and sends a coin to its parent.

The only state of a round is its maze and the list of moves.
The score, the board and the end of the game are computed from it, with the same results as the rules in [dotnet](../dotnet).

## Requirements

Node.js 24.15 or a later version of 24, or Node.js 26.

## The API

The development server sends the requests that start with `/api` to `http://127.0.0.1:5080`, as `proxy.conf.json` says.
Two servers can answer there:

- The API in [dotnet](../dotnet).
- The stand-in server, which needs only Node.js, and forgets its accounts and its scores when it stops:

```bash
node stand-in/server.mts
```

It starts with the player `grace` and the password `a ghost ate my cherry`, and `DELAY=2000` makes it slow.

A guest can play from the terminal, one round for each argument, to see the table move:

```bash
node stand-in/guest.mts RR RRDD
```

## Commands

Install the packages:

```bash
npm ci
```

Start the application on `http://localhost:4200`, and load the page again at each change:

```bash
npm start
```

Run the tests, which start again at each change in a terminal, or only once:

```bash
npm test
npm test -- --watch=false
```

Check the layout of the code, then build the files for a web server in `dist/arcade/browser`:

```bash
npm run format:check
npm run build
```

## The web server

[Caddy](https://caddyserver.com/docs/install) serves the build on `http://localhost:8080`, and sends `/api` to the API:

```bash
caddy run
```

`Caddyfile` holds the rules for the addresses, the caches and the security policy.

## The tests in a browser

The tests in `e2e` start Caddy and the stand-in server by themselves, on the ports 8081 and 5081.
Download the browser once, then build and test:

```bash
npx playwright install --only-shell chromium
npm run e2e
```

The pipeline does not run them, because they need a browser and Caddy.
