
<?php
session_start();

if (!isset($_SESSION["last_score"])) {
    $_SESSION["last_score"] = 0;
}

if ($_SERVER["REQUEST_METHOD"] === "POST" && isset($_POST["score"])) {
    $_SESSION["last_score"] = max(0, (int) $_POST["score"]);
}

$lastScore = (int) $_SESSION["last_score"];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Cinthia's Fun House | Star Catcher</title>

    <link rel="stylesheet" href="starcatchercss.css">

</head>

<body>

<div class="page">

    <header>
        <div class="brand">🎡 Cinthia's Fun House</div>

        <nav aria-label="Main navigation">
            <a href="#game">Play</a>
            <a href="#how-to-play">How to Play</a>
        </nav>
    </header>

    <main class="layout">

        <section class="card" id="game" aria-labelledby="game-title">

            <h1 id="game-title">⭐ Star Catcher</h1>

            <p class="lead">
                Catch as many glowing stars as you can in 45 seconds.
                Watch out—quick reflexes win the round!
            </p>

            <div class="stats" aria-live="polite">

                <div class="stat">
                    <strong id="score">0</strong>
                    <span>YOUR SCORE</span>
                </div>

                <div class="stat">
                    <strong id="timer">45</strong>
                    <span>SECONDS LEFT</span>
                </div>

            </div>

            <div id="playfield" aria-label="Star Catcher game play area">

                <div id="playMessage">
                    Ready to play?<br>
                    Press “Start Game” to begin!
                </div>

            </div>

            <p id="status" role="status" aria-live="polite">
                Enter your name and start a round.
            </p>

        </section>

        <aside class="card" id="how-to-play">

            <h2>How to Play</h2>

            <ol class="instructions">
                <li>Enter a player name (up to 20 characters).</li>
                <li>Press <strong>Start Game</strong> to begin the 45-second round.</li>
                <li>Click or tap each ⭐ star before it moves.</li>
                <li>Each star you catch earns 10 points.</li>
            </ol>

            <label for="playerName">
                <strong>Player name</strong>
            </label>

            <input
                id="playerName"
                type="text"
                maxlength="20"
                placeholder="Your arcade nickname"
                autocomplete="nickname"
            >

            <button class="primary" id="startButton" type="button">
                Start Game
            </button>

            <p class="previous-score">
                Previous score this session:
                <strong><?php echo htmlspecialchars((string)$lastScore, ENT_QUOTES, "UTF-8"); ?></strong>
            </p>

            <button class="secondary" id="resetButton" type="button">
                Reset score
            </button>

        </aside>

    </main>

</div>

<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
<script src="starcatcherjs.js"></script>

</body>
</html>
