
// Wait until the page has loaded.
document.addEventListener("DOMContentLoaded", function () {

    const form = document.getElementById("loginForm");

    form.addEventListener("submit", function(event) {

        const userid =
            document.getElementById("user_id").value.trim();

        const password =
            document.getElementById("password").value;

        const message =
            document.getElementById("validationMessage");

        // Make sure both fields contain information.
        if (userid === "" || password.trim() === "") {

            event.preventDefault();

            message.textContent =
                "Please enter your User ID and password.";

        } else {

            message.textContent = "";
        }

    });

});
