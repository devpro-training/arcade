# Arcade in Angular

The maze of the arcade in the browser, played with the keyboard or with four buttons.

## Files

The components are in `src/app`, and the rules know nothing about Angular:

- `round.ts` holds the rules: `play` takes a maze and all the moves, and gives the state of the round.
- `App` keeps the moves in a signal, reads the keyboard, and shows what each moment of the game needs.
- `Board` draws a round.
- `Gamepad` sends a direction to its parent.
- `Continue` counts down after the ghost, and sends a coin to its parent.

The only state is the list of moves.
The score, the board and the end of the game are computed from it, with the same results as the rules in [dotnet](../dotnet).

## Requirements

Node.js 24.15 or a later version of 24, or Node.js 26.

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
