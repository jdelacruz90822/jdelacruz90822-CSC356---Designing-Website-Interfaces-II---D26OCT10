# Cinthia's Fun House

A browser-based Star Catcher arcade game for a web development course.

## File map
- `funhouse1.php` — Home page
- `funhouse2.php` — Instructions
- `funhouse3.php` — Game page
- `funhouse4.php` — MySQL leaderboard
- `funhouse5.php` — JSON score save endpoint
- `funhouse6.php` — PDO database connection
- `css/funhouse7.css` — site styling
- `js/funhouse8.js` — game logic
- `js/funhouse9.js` — player-name validation
- `js/funhouse10.js` — jQuery enhancements
- `data/funhouse11.json` — game settings
- `database/funhouse12.sql` — database setup
- `testing/funhouse13_testing.md` — testing strategy

## Setup with XAMPP
1. Copy the `CinthiasFunHouse` folder into `C:\\xampp\\htdocs\\`.
2. Start Apache and MySQL in XAMPP.
3. Open `http://localhost:8080/phpmyadmin` (or the phpMyAdmin URL configured on your computer).
4. Import `database/funhouse12.sql`.
5. If your MySQL port or credentials differ from the defaults, edit `funhouse6.php`.
6. Open `http://localhost:8080/CinthiasFunHouse/funhouse1.php`.

## Notes
The project uses PHP PDO, MySQL, HTML5 Canvas, CSS, JavaScript, jQuery, and JSON.
