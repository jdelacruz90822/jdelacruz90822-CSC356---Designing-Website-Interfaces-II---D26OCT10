<?php
// This file connects the PHP pages to the MySQL database in XAMPP.
$host = "localhost";
$dbname = "cinthias_baby_bag";
$username = "root";
$password = ""; // Default XAMPP root password is often blank; update if yours is different.

try {
    $conn = new PDO(
        "mysql:host=$host;port=3306;dbname=$dbname;charset=utf8mb4",
        $username,
        $password
    );
    // Ask PDO to throw an exception if a database error occurs.
    $conn->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    // Return database rows as associative arrays.
    $conn->setAttribute(PDO::ATTR_DEFAULT_FETCH_MODE, PDO::FETCH_ASSOC);
} catch (PDOException $error) {
    // Avoid showing database credentials or detailed server errors to visitors.
    http_response_code(500);
    die("Database connection failed. Please check that MySQL is running and the database was imported.");
}
?>
