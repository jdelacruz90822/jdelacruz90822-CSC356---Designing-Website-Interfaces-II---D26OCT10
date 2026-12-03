
$(document).ready(function () {

    // Store the player's current score.
    let score = 0;

    // Store the remaining game time.
    let secondsLeft = 45;

    // Store countdown interval.
    let countdownInterval = null;

    // Store star movement interval.
    let starInterval = null;

    // Track whether the game is running.
    let gameIsRunning = false;


    // Move the star to a random position.
    function moveStar() {

        const field = $("#playfield");
        const star = $(".star");

        const maxLeft = Math.max(
            0,
            field.width() - star.outerWidth()
        );

        const maxTop = Math.max(
            0,
            field.height() - star.outerHeight()
        );

        const randomLeft = Math.floor(
            Math.random() * (maxLeft + 1)
        );

        const randomTop = Math.floor(
            Math.random() * (maxTop + 1)
        );

        star.css({
            left: randomLeft + "px",
            top: randomTop + "px"
        });
    }


    // End the game.
    function endGame() {

        gameIsRunning = false;

        clearInterval(countdownInterval);
        clearInterval(starInterval);

        $(".star").remove();

        $("#playMessage")
            .html(
                "Round complete!<br>" +
                $("#playerName").val().trim() +
                " scored " + score + " points."
            )
            .show();

        $("#status").text(
            "Time is up! Your final score is " +
            score + " points."
        );

        // Send score to PHP.
        $("<form>", {
            method: "POST"
        })
        .append(
            $("<input>", {
                type: "hidden",
                name: "score",
                value: score
            })
        )
        .appendTo("body")
        .trigger("submit");
    }


    // Start Game button.
    $("#startButton").on("click", function () {

        const playerName = $("#playerName").val().trim();

        // Check that the player entered a name.
        if (playerName === "") {

            $("#status").text(
                "Please enter your player name before starting."
            );

            $("#playerName").trigger("focus");

            return;
        }

        // Prevent multiple games from running.
        if (gameIsRunning) {

            $("#status").text(
                "Your round is already in progress—catch those stars!"
            );

            return;
        }

        // Start the game.
        gameIsRunning = true;

        score = 0;
        secondsLeft = 45;

        $("#score").text(score);
        $("#timer").text(secondsLeft);

        $("#playMessage").hide();

        // Create the star.
        $("#playfield").append(
            '<button class="star" type="button" aria-label="Catch the star">⭐</button>'
        );

        moveStar();

        $("#status").text(
            "Go, " + playerName +
            "! Click the star to earn points."
        );

        // Move star every 850 milliseconds.
        starInterval = setInterval(moveStar, 850);

        // Countdown timer.
        countdownInterval = setInterval(function () {

            secondsLeft--;

            $("#timer").text(secondsLeft);

            if (secondsLeft <= 0) {
                endGame();
            }

        }, 1000);

    });


    // Catch the star.
    $("#playfield").on("click", ".star", function () {

        if (!gameIsRunning) {
            return;
        }

        // Add 10 points.
        score += 10;

        $("#score").text(score);

        $("#status").text(
            "Nice catch! +10 points. Keep going!"
        );

        // Move star after catching it.
        moveStar();

    });


    // Reset score button.
    $("#resetButton").on("click", function () {

        score = 0;

        $("#score").text(score);

        if (gameIsRunning) {

            endGame();

        }

        $("#status").text(
            "Score reset. Enter your name and start a new round!"
        );

    });

});
