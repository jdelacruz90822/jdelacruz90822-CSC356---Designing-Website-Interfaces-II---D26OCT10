<?php
require_once "funhouse6.php";

// Select the ten best scores. Prepared/standard query is safe here because it has no user input.
$sql = "SELECT player_name, score, date_played
        FROM scores
        ORDER BY score DESC, date_played ASC
        LIMIT 10";
$stmt = $conn->query($sql);
$players = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cinthia's Fun House | Leaderboard</title>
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
            <h2>🏆 Top 10 Players 🏆</h2>
            <p>Highest scores are shown first.</p>
            <div class="table-wrap">
                <table class="leaderboard-table">
                    <thead>
                        <tr><th>Rank</th><th>Player</th><th>Score</th><th>Date Played</th></tr>
                    </thead>
                    <tbody>
                    <?php if (count($players) > 0): ?>
                        <?php foreach ($players as $index => $player): ?>
                            <tr>
                                <td><?php echo $index + 1; ?></td>
                                <td><?php echo htmlspecialchars($player["player_name"], ENT_QUOTES, "UTF-8"); ?></td>
                                <td><?php echo (int)$player["score"]; ?></td>
                                <td><?php echo htmlspecialchars($player["date_played"], ENT_QUOTES, "UTF-8"); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr><td colspan="4">No scores yet. Be the first to play!</td></tr>
                    <?php endif; ?>
                    </tbody>
                </table>
            </div>
            <a class="button" href="funhouse1.php">Play the Game</a>
        </section>
    </main>
</body>
</html>
