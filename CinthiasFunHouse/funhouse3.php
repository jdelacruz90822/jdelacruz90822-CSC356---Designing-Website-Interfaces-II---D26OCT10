<?php
session_start();

// Accept a name from the home page and store it in the session.
if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $name = trim($_POST["player_name"] ?? "");
    if ($name !== "" && mb_strlen($name) <= 50) {
        $_SESSION["player_name"] = $name;
    }
}

// A player name is required before the game can be opened.
if (empty($_SESSION["player_name"])) {
    header("Location: funhouse1.php");
    exit;
}
$playerName = htmlspecialchars($_SESSION["player_name"], ENT_QUOTES, "UTF-8");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinthia's Fun House | Star Catcher</title>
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
        <section class="game-card">
            <h2>Star Catcher</h2>
            <p>Player: <strong><?php echo $playerName; ?></strong></p>

            <div class="game-info">
                <p>Score: <span id="score">0</span></p>
                <p>Time: <span id="timer">45</span> seconds</p>
                <p>Misses: <span id="misses">0</span></p>
            </div>

            <canvas id="gameCanvas" width="600" height="400"
                    aria-label="Star Catcher game area"></canvas>

            <button type="button" id="startButton" class="button">Start Game</button>
            <p id="gameStatus" role="status">Press Start Game when you're ready.</p>

            <section id="gameOver" class="result-card hidden">
                <h2>Game Over!</h2>
                <p>Your final score:</p>
                <h3 id="finalScore">0</h3>
                <p id="saveMessage" role="status"></p>
                <a class="button" href="funhouse4.php">View Leaderboard</a>
                <a class="button" href="funhouse1.php">Play Another Round</a>
            </section>
        </section>
    </main>

    <!-- The settings are loaded from the JSON file by funhouse8.js. -->
    <script>
        const playerName = <?php echo json_encode($_SESSION["player_name"]); ?>;
    </script>
    <script src="js/funhouse8.js"></script>
</body>
</html>
