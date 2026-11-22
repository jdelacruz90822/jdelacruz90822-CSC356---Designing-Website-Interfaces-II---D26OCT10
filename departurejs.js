
// ==================================================
// JAVASCRIPT COUNTDOWN CLOCK
// Updates the countdown every minute.
// ==================================================

// Get the departure timestamp from the HTML page.
const departureTime = Number(
    document.getElementById("departureTimestamp").textContent
);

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
