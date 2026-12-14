// Form validation for the player name form on funhouse1.php.
document.addEventListener("DOMContentLoaded", function() {
    const playerForm = document.getElementById("playerForm");

    // The form is present only on the Home page.
    if (playerForm) {
        playerForm.addEventListener("submit", function(event) {
            const nameInput = document.getElementById("player_name");
            const playerName = nameInput.value.trim();

            // Do not submit an empty name.
            if (playerName.length === 0) {
                event.preventDefault();
                alert("Please enter your player name.");
                nameInput.focus();
            } else if (playerName.length > 50) {
                // Names are limited to 50 characters.
                event.preventDefault();
                alert("Your name must be 50 characters or fewer.");
                nameInput.focus();
            } else {
                // Remove leading and trailing spaces before submitting.
                nameInput.value = playerName;
            }
        });
    }
});
