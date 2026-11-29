
<?php

session_start();

// SECURITY CHECK:
// Only authenticated employees can access this page.
if (
    !isset($_SESSION["logged_in"]) ||
    $_SESSION["logged_in"] !== true
) {
    header("Location: login.php");
    exit;
}

require_once "db.php";

// Retrieve the total number of employees.
$employees = $pdo->query(
    "SELECT COUNT(*) AS total FROM Employees"
)->fetch();

// Retrieve the next Mars flight.
$flight = $pdo->query(
    "SELECT * FROM FlightBookings
     WHERE flight_date >= CURDATE()
     ORDER BY flight_date ASC
     LIMIT 1"
)->fetch();

?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <title>Employee Intranet</title>

    <link rel="stylesheet" href="login.css">
</head>

<body>

<header>
    <h2>CINTHIA'S ADVENTURES</h2>

    <nav>
        <a href="index.php">Public Website</a>
        <a href="employee-intranet.php">Employee Intranet</a>
        <a href="logout.php">Logout</a>
    </nav>
</header>

<main class="dashboard">

    <h1>
        Welcome,
        <?php echo htmlspecialchars($_SESSION["employee_name"]); ?>!
    </h1>

    <p>
        Mission Control Employee Dashboard
    </p>

    <section class="dashboard-card">

        <h2>Upcoming Mars Flight</h2>

        <?php if ($flight): ?>

            <h3>
                <?php echo htmlspecialchars($flight["flight_name"]); ?>
            </h3>

            <h1>
                <?php echo (int)$flight["passenger_count"]; ?>
            </h1>

            <p>Tourists booked for the next flight.</p>

            <p>
                Departure:
                <?php echo htmlspecialchars($flight["flight_date"]); ?>
            </p>

        <?php else: ?>

            <p>No upcoming flights scheduled.</p>

        <?php endif; ?>

    </section>

    <section class="dashboard-card">

        <h2>Employee Information</h2>

        <p>
            Total Employees:
            <?php echo (int)$employees["total"]; ?>
        </p>

        <p>
            Employee:
            <?php echo htmlspecialchars($_SESSION["employee_name"]); ?>
        </p>

        <p>
            Position:
            <?php echo htmlspecialchars($_SESSION["job_title"]); ?>
        </p>

    </section>

    <section class="dashboard-card">

        <h2>Human Resources</h2>

        <ul>
            <li>Employee Leave Requests</li>
            <li>Workplace Incident Reports</li>
            <li>Employee Safety Policies</li>
            <li>Spacecraft Liability Agreement</li>
            <li>Employee Code of Conduct</li>
        </ul>

    </section>

    <section class="dashboard-card">

        <h2>Spacecraft Security Notice</h2>

        <p>
            Employees are prohibited from using company spacecraft
            without authorization.
        </p>

        <p>
            Unauthorized interplanetary travel must be reported
            immediately to Mission Control.
        </p>

    </section>

    <section class="dashboard-card">

        <h2>Company Announcements</h2>

        <p>
            All employees must complete their annual Mars
            emergency training.
        </p>

        <p>
            Remember: Safety first, even on another planet!
        </p>

    </section>

    <a href="logout.php">Secure Logout</a>

</main>

</body>
</html>
