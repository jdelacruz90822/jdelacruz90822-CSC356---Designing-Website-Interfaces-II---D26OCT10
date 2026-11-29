
<?php
session_start();
require_once "db.php";

// Already logged-in employees go directly to the intranet.
if (!empty($_SESSION["logged_in"])) {
    header("Location: employee-intranet.php");
    exit;
}

$error = "";

if ($_SERVER["REQUEST_METHOD"] === "POST") {

    $userid = trim($_POST["user_id"] ?? "");
    $password = $_POST["password"] ?? "";

    if ($userid === "" || $password === "") {
        $error = "Please enter both fields.";
    } else {

        // Look up the employee in the database.
        $sql = $pdo->prepare(
            "SELECT * FROM Employees WHERE user_id = ? LIMIT 1"
        );

        $sql->execute([$userid]);
        $employee = $sql->fetch();

        // Verify the password against its stored hash.
        if ($employee && password_verify(
            $password,
            $employee["password_hash"]
        )) {

            // Create a new secure session ID.
            session_regenerate_id(true);

            // Save the authentication flag.
            $_SESSION["logged_in"] = true;
            $_SESSION["employee_id"] = $employee["employee_id"];
            $_SESSION["employee_name"] =
                $employee["first_name"] . " " .
                $employee["last_name"];

            $_SESSION["job_title"] = $employee["job_title"];

            header("Location: employee-intranet.php");
            exit;

        } else {
            $error = "Invalid User ID or password.";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Employee Login</title>
    <link rel="stylesheet" href="login.css">
    <script src="login.js" defer></script>
</head>

<body>

<header>
    <h2>CINTHIA'S ADVENTURES</h2>

    <nav>
        <a href="index.php">Home</a>
        <a href="application.php">Mars Pilot</a>
        <a href="departure.php">Departure</a>
        <a href="login.php">Employee Login</a>
    </nav>
</header>

<main class="login-card">

    <h1>Employee Mission Control</h1>

    <p>Authorized employee access only.</p>

    <?php if ($error): ?>
        <p class="message">
            <?php echo htmlspecialchars($error); ?>
        </p>
    <?php endif; ?>

    <form id="loginForm" method="POST">

        <label for="user_id">User ID</label>

        <input
            type="text"
            id="user_id"
            name="user_id"
            placeholder="Enter your User ID"
            required
        >

        <label for="password">Password</label>

        <input
            type="password"
            id="password"
            name="password"
            placeholder="Enter your password"
            required
        >

        <p id="validationMessage"></p>

        <button type="submit">
            Access Employee Intranet
        </button>

    </form>

</main>

</body>
</html>
