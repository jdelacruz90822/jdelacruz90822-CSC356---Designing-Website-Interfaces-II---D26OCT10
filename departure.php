
<?php
// ======================================================
// CINTHIA'S ADVENTURES - MARS DEPARTURE COUNTDOWN
// Purpose: Display the next scheduled Mars departure.
// Technologies: PHP, HTML, CSS, and JavaScript.
// ======================================================

// Set the correct time zone for our scheduled departures.
date_default_timezone_set("America/New_York");

// Get the current date and time.
$currentTime = new DateTime();

// Schedule the next Mars trip for the first day
// of next month at 9:00 AM.
$nextDeparture = new DateTime(
    "first day of next month 09:00:00"
);

// Convert the departure time into a timestamp.
// JavaScript will use this value for the live countdown.
$departureTimestamp = $nextDeparture->getTimestamp() * 1000;

// Calculate how much time is remaining.
$timeRemaining = $nextDeparture->getTimestamp()
                 - $currentTime->getTimestamp();

// Convert seconds into days.
$daysRemaining = floor($timeRemaining / 86400);

// Choose an initial message using PHP if/else statements.
if ($timeRemaining <= 0) {
    $message = "Your Mars adventure begins!";
} elseif ($daysRemaining < 1) {
    $message = "Final preparations! Your launch is almost here!";
} elseif ($daysRemaining < 7) {
    $message = "Pack your bags! Mars is calling!";
} elseif ($daysRemaining <= 30) {
    $message = "Your journey is getting closer!";
} else {
    $message = "Your adventure awaits! Get ready for Mars!";
}

// Display the departure date in a readable format.
$departureDate = $nextDeparture->format("F j, Y");
$departureTime = $nextDeparture->format("g:i A");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">

    <!-- Connect the CSS stylesheet. -->
    <link rel="stylesheet" href="departurestyle.css">

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Mars Departure | Cinthia's Adventures</title>
</head>

<body>

    <!-- Navigation connects the website pages. -->
    <nav>
        <h2>Cinthia's Adventures</h2>

        <div>
            <a href="index.php">Home</a>
            <a href="application.php">Become a Mars Pilot</a>
            <a href="departure.php">Mars Departure</a>
            <a href="login.php">Employee Login</a>
        </div>
    </nav>

    <!-- Main countdown content. -->
    <main class="countdown-container">

        <h1>Countdown to Mars!</h1>

        <p class="intro">
            Your next great adventure is waiting.
            Watch the countdown below and get ready
            to travel beyond Earth!
        </p>

        <!-- The clock values are updated by JavaScript. -->
        <div class="clock">

            <div class="clock-box">
                <span id="days">00</span>
                <p>Days</p>
            </div>

            <div class="clock-box">
                <span id="hours">00</span>
                <p>Hours</p>
            </div>

            <div class="clock-box">
                <span id="minutes">00</span>
                <p>Minutes</p>
            </div>

        </div>

        <!-- JavaScript changes this message as launch approaches. -->
        <div class="travel-message"
             id="travelMessage"
             aria-live="polite">
            <?php echo htmlspecialchars($message); ?>
        </div>

        <!-- PHP displays the scheduled departure information. -->
        <div class="departure-info">

            <p>
                <strong>Next Departure:</strong>
                <?php echo htmlspecialchars($departureDate); ?>
            </p>

            <p>
                <strong>Launch Time:</strong>
                <?php echo htmlspecialchars($departureTime); ?>
                Eastern Time
            </p>

            <p id="clockStatus">
                Your countdown is active!
            </p>

        </div>

    </main>

    <footer>
        <p>
            &copy; <?php echo date("Y"); ?>
            Cinthia's Adventures. All Rights Reserved.
        </p>
    </footer>

    <!-- Pass the PHP departure timestamp to JavaScript. -->
    <span id="departureTimestamp" style="display: none;">
        <?php echo $departureTimestamp; ?>
    </span>

    <!-- Connect the external JavaScript file. -->
    <script src="countdown.js" defer></script>

</body>
</html>
