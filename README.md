# CPIT-405 Lab 11 · Ajax, PHP and MariaDB

Abdulaziz Bukhari - 2338742

## Assessment

Open `assessment/index.html` through the web server. Use **Load assessment data**. The script requests a keyed PHP array encoded as JSON and logs both rows in the browser console.

## Movie Night Vote homework

Open `index.php`, enter the sample room code `DECAFB01` and use **Load room results**. The form sends an Ajax GET request to the controller, which validates the room code and calls the MariaDB model. The script parses JSON and fills the vote table without navigating away. An unrecognized code displays an error and clears the previous results. The example exposes only finalized tallies.

## Run

1. Import `Documents/db-install-statements.sql` with MariaDB. It creates `movie_night_lab11` and inserts a closed room with two sample films.
2. Grant the app's database user SELECT on that database. Set `DB_DSN` (for example, `mysql:host=127.0.0.1;dbname=movie_night_lab11;charset=utf8mb4`), `DB_USER` and `DB_PASSWORD` in the PHP process environment.
3. Enable PHP `pdo_mysql`, then serve the folder from Apache or run `php -S 127.0.0.1:8080` for local development.
4. Visit the server URL. Pick the assessment or the Movie Night Vote homework on the home page.

`Documents/` also contains the sketch and project description.
