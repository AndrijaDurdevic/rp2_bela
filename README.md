# Bela – online card game in PHP and JavaScript

A browser version of *bela* (belot), the Croatian four-player trick-taking card game, made as the team
project for the *Computing Lab 2* course (Računarski praktikum 2, PMF Zagreb, 2022/23) by
Jakov Milinković and Andrija Đurđević.

Four players log in, meet in a lobby, split into two teams and play a full game: dealing, choosing the
trump suit, declarations, playing tricks and scoring, up to 501, 701 or 1001 points.

## Features

- **Accounts** – registration with e-mail confirmation and login with hashed passwords.
- **Lobby** – create a game (target score, number of won rounds needed, double scoring, public or
  private), join it with a code or from the list of public games, and pick a team; the game starts
  when four players have chosen.
- **Game rules** (`model/`)
  - shuffling and dealing, and sorting each hand by suit and strength depending on the trump;
  - choosing the trump suit or passing;
  - declarations (*zvanja*): four jacks, four nines, four of a kind and sequences in a suit, and finding
    the strongest one at the table;
  - checking which cards a player may legally play (follow suit, play higher, trump when void);
  - finding the winner of each trick, counting points (last trick +10), deciding whether the team that
    chose trump passed (otherwise all points go to the opponents) and ending the round and the game.
- **Multiplayer** – the game state is stored in the database (one row per game in `games`) and the
  browsers poll the server with AJAX, so each player only receives their own cards.

## Structure

The app follows the Model–View–Controller pattern; `index.php` routes `?rt=controller/action` requests.

| Folder | Contents |
|---|---|
| `model/` | Game logic: `igra` (game), `dijeljenje` (deal: trump, declarations, tricks, scoring), `karte` (card rules), `spil`, `karta`, `lobby`, `user` and `belaService` (database access) |
| `controller/` | `loginController`, `lobbyController`, `gameController` – the endpoints the pages and AJAX calls use |
| `view/` | PHP templates for login, registration, lobby, game creation, the game table and the end screen |
| `JS/` | Client side of the lobby and the game: rendering the table and the hand, and polling |
| `styles/` | CSS |
| `app/database/` | Database connection and `prepareDB.php`, which creates the `users`, `games` and `lobby` tables |

## Team

- **Andrija Đurđević** – backend: the game model and rules, the controllers and the database layer.
- **Jakov Milinković** – frontend: the game table and lobby in JavaScript, views and styling.

## Running

Requires PHP with PDO MySQL and a MySQL/MariaDB database.

1. Put the project in a PHP web server's document root (for example XAMPP's `htdocs`).
2. Set the database host, name, user and password in `app/database/db.class.php`; it is still set to
   the course's student database server.
3. Open `app/database/prepareDB.php` once in the browser to create the tables.
4. Open `index.php`, register (or use one of the test users created by `prepareDB.php`) and open the game
   in four browser sessions.

Registration sends a confirmation e-mail with PHP's `mail()`, which needs a configured mail server.

## Known issues

- Declarations are found and shown, but not yet added to the score (marked `TODO` in
  `model/dijeljenje.class.php`).
- The many short commit messages come from the two of us syncing work in progress while
  working together on the same code.

Identifiers, comments and the user interface are in Croatian.
