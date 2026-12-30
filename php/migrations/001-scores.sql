CREATE TABLE scores (
    id INTEGER PRIMARY KEY,
    player TEXT NOT NULL,
    maze TEXT NOT NULL,
    points INTEGER NOT NULL CHECK (points >= 0),
    moves TEXT NOT NULL
);
