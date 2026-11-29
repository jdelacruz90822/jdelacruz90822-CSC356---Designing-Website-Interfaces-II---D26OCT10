
<?php
// Database connection settings
$host = "localhost";
$database = "cinthias_adventures";
$username = "root";
$password = "";

// Create a PDO database connection
try {

    $pdo = new PDO(
        "mysql:host=$host;dbname=$database;charset=utf8mb4",
        $username,
        $password
    );

    // Display database errors when something goes wrong.
    $pdo->setAttribute(
        PDO::ATTR_ERRMODE,
        PDO::ERRMODE_EXCEPTION
    );

} catch (PDOException $error) {

    die("Database connection failed: " . $error->getMessage());

}

?>