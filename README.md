# INFO 3300 PHP Apps

PHP projects from INFO 3300 (Web Application Development) at Utah Valley University, built and run locally with XAMPP.

## Apps

| Folder | What it is | Database |
|---|---|---|
| `assign1` | Fortune teller with fortunes in three categories (relationships, money, fame) | none |
| `assign2` | "Personalities and Professions" quiz: answer questions and get matched to a profession | none |
| `assign3` | Carnival waiver form with server-side validation and a results page | none |
| `assign4` | Login (with "stay logged in" cookie) and a memory game: enter 5 numbers, then recall them | none |
| `assign5` | Object-oriented building blocks: `Career`, `Fortune`, `Memory` and `User` classes, plus `testfile.php` | none |
| `assign6` | Dial-A-Fortune Carnival: MVC app combining the career quiz, fortune, memory game ("memero") and waiver, with a session login and a `User` class that tracks whether the waiver is filled out | none |
| `assign8` | Login and user list using a model/view structure and PDO | MySQL `book_loan` |
| `assign9` | Library app: list books, check books out, and see checkouts by user | MySQL `book_loan` |
| `assign10` | Event Tracker: create, read, update and delete events, and add events to a personal calendar with an attendance probability | MySQL `event_tracker` |
| `e2r` | Magic 8-ball answers: create, read, update and delete answers | MySQL `eight_ball` |
| `EXAM2` | Cooking utensils: create and list utensils | MySQL `cooking` |
| `exam1` | RoboMovers: guess whether a robot moves left or right (session-based) | none |
| `first`, `second` | Early PHP exercises (variables and output) | none |

Apps that use MySQL (all through PDO with a `mysql:` DSN): `assign8`, `assign9`, `assign10`, `e2r`, `EXAM2`.

## Running in XAMPP

1. Install XAMPP and start **Apache** and **MySQL** in the XAMPP Control Panel.
2. Copy the folder(s) you want into `C:\xampp\htdocs\`. Keep the folder names, and for the database apps copy `config.example.php` to the same level as the app folders (the apps look for `config.php` one level above the app folder).
3. Open an app in your browser, for example `http://localhost/assign1/fortune.php` or `http://localhost/assign6/`.

### Database apps (`assign8`, `assign9`, `assign10`, `e2r`, `EXAM2`)

1. Open phpMyAdmin at `http://localhost/phpmyadmin`.
2. Create the database the app uses (see the table above) and a MySQL user with access to it.
3. Create the tables the app queries. The SQL export is not included in this repo, so the schema has to be recreated from the queries in each app's `model/` folder.
4. Copy `config.example.php` to `config.php` and fill in your MySQL host, user and password. `config.php` is git-ignored and never committed.
5. Open the app, for example `http://localhost/assign10/`.

## Notes

- Database credentials were removed from this repo. Each database app reads them from `config.php`.
- `assign4` and `assign6` use a hardcoded demo login for the class exercise (username `first`, password `player`).
