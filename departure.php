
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

    <meta name="viewport"
          content="width=device-width, initial-scale=1.0">

    <title>Mars Departure | Cinthia's Adventures</title>

    <style>
        /* Remove default browser spacing. */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        /* Main page appearance. */
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(
                135deg,
                #101827,
                #26364c,
                #572b29
            );
            color: white;
            min-height: 100vh;
        }

        /* Navigation menu. */
        nav {
            background: #101827;
            padding: 20px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            flex-wrap: wrap;
            gap: 15px;
        }

        nav h2 {
            color: #e6b87a;
        }

        nav a {
            color: white;
            text-decoration: none;
            margin: 0 12px;
            font-weight: bold;
        }

        nav a:hover,
        nav a:focus {
            color: #e6b87a;
        }

        /* Main countdown section. */
        .countdown-container {
            max-width: 850px;
            margin: 65px auto;
            padding: 40px 25px;
            text-align: center;
            background: rgba(0, 0, 0, 0.35);
            border-radius: 15px;
        }

        .countdown-container h1 {
            color: #e6b87a;
            font-size: 36px;
            margin-bottom: 20px;
        }

        .intro {
            font-size: 17px;
            line-height: 1.6;
            margin-bottom: 30px;
        }

        /* Countdown clock layout. */
        .clock {
            display: flex;
            justify-content: center;
            flex-wrap: wrap;
            gap: 15px;
            margin: 35px 0;
        }

        .clock-box {
            background: #e6b87a;
            color: #172033;
            width: 130px;
            padding: 22px 10px;
            border-radius: 12px;
        }

        .clock-box span {
            display: block;
            font-size: 38px;
            font-weight: bold;
        }

        .clock-box p {
            margin-top: 8px;
            font-weight: bold;
        }

        /* Message displayed according to remaining time. */
        .travel-message {
            color: #ffd69a;
            font-size: 22px;
            font-weight: bold;
            margin: 25px 0;
        }

        .departure-info {
            line-height: 1.9;
            margin-top: 25px;
        }

        footer {
            text-align: center;
            padding: 25px;
            color: #dddddd;
        }

        /* Adjust the layout for smaller screens. */
        @media (max-width: 600px) {
            nav {
                flex-direction: column;
            }

            nav a {
                display: inline-block;
                margin: 8px;
            }

            .countdown-container {
                margin: 30px 15px;
            }

            .countdown-container h1 {
                font-size: 28px;
            }

            .clock-box {
                width: 115px;
            }
        }
    </style>
</head>

<body>

    <!-- Navigation connects the website pages. -->
    <nav>
        <h2>Cinthia's Adventures</h2>

        <div>
            <a href="index.php">Home</a>
            <a href="application.php">Become a Mars Pilot</a>
            <a href="departure.php">Mars Departure</a>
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

    <script>
        // ==================================================
        // JAVASCRIPT COUNTDOWN CLOCK
        // Updates the countdown every minute.
        // ==================================================

        // Get the departure timestamp calculated by PHP.
        const departureTime = <?php echo $departureTimestamp; ?>;

        // Find the HTML elements that display the clock.
        const daysDisplay = document.getElementById("days");
        const hoursDisplay = document.getElementById("hours");
        const minutesDisplay = document.getElementById("minutes");

        const messageDisplay =
            document.getElementById("travelMessage");

        const statusDisplay =
            document.getElementById("clockStatus");

        // Calculate and display the remaining time.
        function updateCountdown() {

            // Get the current time in milliseconds.
            const now = new Date().getTime();

            // Calculate the difference between launch and now.
            const difference = departureTime - now;

            // If the departure has arrived, stop the countdown.
            if (difference <= 0) {

                daysDisplay.textContent = "00";
                hoursDisplay.textContent = "00";
                minutesDisplay.textContent = "00";

                messageDisplay.textContent =
                    "Your Mars adventure begins!";

                statusDisplay.textContent =
                    "Departure time has arrived!";

                return;
            }

            // Convert the remaining milliseconds into minutes.
            const totalMinutes = Math.floor(
                difference / (1000 * 60)
            );

            // Calculate the number of complete days.
            const days = Math.floor(totalMinutes / 1440);

            // Calculate the remaining hours.
            const hours = Math.floor(
                (totalMinutes % 1440) / 60
            );

            // Calculate the remaining minutes.
            const minutes = totalMinutes % 60;

            // Update the clock on the webpage.
            daysDisplay.textContent =
                String(days).padStart(2, "0");

            hoursDisplay.textContent =
                String(hours).padStart(2, "0");

            minutesDisplay.textContent =
                String(minutes).padStart(2, "0");

            // Change the travel message based on time remaining.
            if (days < 1) {

                messageDisplay.textContent =
                    "Final preparations! Your launch is almost here!";

            } else if (days < 7) {

                messageDisplay.textContent =
                    "Pack your bags! Mars is calling!";

            } else if (days <= 30) {

                messageDisplay.textContent =
                    "Your journey is getting closer!";

            } else {

                messageDisplay.textContent =
                    "Your adventure awaits! Get ready for Mars!";
            }

            // Display a confirmation that the clock is running.
            statusDisplay.textContent =
                "Countdown updates every minute.";
        }

        // Run the countdown immediately when the page loads.
        updateCountdown();

        // Refresh the countdown every 60 seconds.
        setInterval(updateCountdown, 60000);

    </script>

</body>
</html>
