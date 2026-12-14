<?php
session_start();
header("Content-Type: application/json");
require_once "funhouse6.php";

// Scores are accepted only for a player name stored in the session.
if (empty($_SESSION["player_name"])) {
    http_response_code(401);
    echo json_encode(["success" => false, "message" => "Player session not found. Please start from the Home page."]);
    exit;
}

// Read the JSON body sent by the game JavaScript.
$data = json_decode(file_get_contents("php://input"), true);
$score = $data["score"] ?? null;

// Validate the score before inserting it into the database.
if (!is_int($score) || $score < 0 || $score > 100000) {
    http_response_code(400);
    echo json_encode(["success" => false, "message" => "The score was invalid."]);
    exit;
}

try {
    $playerName = $_SESSION["player_name"];
    $sql = "INSERT INTO scores (player_name, score) VALUES (:player_name, :score)";
    $stmt = $conn->prepare($sql);
    $stmt->execute([":player_name" => $playerName, ":score" => $score]);

    echo json_encode(["success" => true, "message" => "Your score was saved successfully!"]);
} catch (PDOException $error) {
    http_response_code(500);
    echo json_encode(["success" => false, "message" => "Database error. Your score could not be saved."]);
}
?>
