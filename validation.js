// Wait until the page has loaded before looking for the form.
const pilotForm = document.getElementById("pilotForm");

if (pilotForm) {
    // Check each answer in the browser before allowing the form to be submitted.
    pilotForm.addEventListener("submit", function (event) {
        let isValid = true;

        // Clear old error messages each time the applicant tries to submit.
        document.querySelectorAll(".error").forEach(function (message) {
            message.textContent = "";
        });
        document.getElementById("formMessage").textContent = "";

        function showError(fieldId, message) {
            document.getElementById(fieldId + "Error").textContent = message;
            isValid = false;
        }

        const fullName = document.getElementById("fullName").value.trim();
        const email = document.getElementById("email").value.trim();
        const age = Number(document.getElementById("age").value);
        const flightHours = Number(document.getElementById("flightHours").value);
        const license = document.getElementById("license").value;
        const missionLength = Number(document.getElementById("missionLength").value);
        const experience = document.getElementById("experience").value.trim();
        const reason = document.getElementById("reason").value.trim();

        // Text fields must contain more than blank spaces.
        if (fullName.length < 2) {
            showError("fullName", "Please enter your full name (at least 2 characters).");
        }

        // A simple email pattern checks for text, an @ symbol, and a domain.
        const emailPattern = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailPattern.test(email)) {
            showError("email", "Please enter a valid email address.");
        }

        if (document.getElementById("age").value === "" || age < 18 || age > 80) {
            showError("age", "Age must be between 18 and 80.");
        }

        if (document.getElementById("flightHours").value === "" ||
            flightHours < 0 || flightHours > 100000) {
            showError("flightHours", "Enter flight hours from 0 to 100,000.");
        }

        if (license === "") {
            showError("license", "Please select your pilot license type.");
        }

        if (document.getElementById("missionLength").value === "" ||
            missionLength < 1 || missionLength > 36) {
            showError("missionLength", "Enter a mission length from 1 to 36 months.");
        }

        if (experience.length < 10) {
            showError("experience", "Please provide at least 10 characters about your experience.");
        }

        if (reason.length < 10) {
            showError("reason", "Please explain why you want to fly to Mars (at least 10 characters).");
        }

        // Stop submission if any validation rule failed.
        if (!isValid) {
            event.preventDefault();
            document.getElementById("formMessage").textContent =
                "Please correct the highlighted fields before submitting.";
        }
        // If every check passes, the browser sends the form to submitted.php.
    });
}
