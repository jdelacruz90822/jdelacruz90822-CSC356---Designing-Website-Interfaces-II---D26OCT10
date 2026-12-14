<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinthia's Fun House | Home</title>
    <!-- CSS is in the css folder. Keep this path exactly as written. -->
    <link rel="stylesheet" href="css/funhouse7.css">
</head>
<body>
    <nav class="navbar">
        <h1>Cinthia's Fun House</h1>
        <div class="nav-links">
            <a href="funhouse1.php">Home</a>
            <a href="funhouse2.php">Learn How to Play</a>
            <a href="funhouse3.php">Play Game</a>
            <a href="funhouse4.php">Leaderboard</a>
        </div>
    </nav>

    <main class="container">
        <section class="welcome-card">
            <div class="decorative-stars" aria-hidden="true">⭐ ✨ 🌟 ✨ ⭐</div>
            <h2>Welcome to Cinthia's Fun House!</h2>
            <p>Catch falling stars, avoid bombs, and earn the highest score in 45 seconds!</p>

            <form action="funhouse3.php" method="POST" id="playerForm">
                <label for="player_name">Enter your player name:</label>
                <input type="text" id="player_name" name="player_name"
                       maxlength="50" placeholder="Your name" required>
                <button type="submit" class="button">Start Playing!</button>
            </form>

            <p><a href="funhouse2.php">Learn How to Play</a></p>
            <p><a href="funhouse4.php">View the Leaderboard</a></p>
        </section>
    </main>

    <!-- jQuery library, then our own jQuery file and form validation file. -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="js/funhouse10.js"></script>
    <script src="js/funhouse9.js"></script>
</body>
</html>
