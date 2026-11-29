
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Pilot Application | Cinthia's Adventures</title>

    <!-- Connect the shared CSS file -->
    <link rel="stylesheet" href="style.css">

    <!-- Connect the JavaScript validation file -->
    <script src="validation.js" defer></script>
</head>

<body>

    <!-- Navigation menu -->
    <header class="site-header">

        <a class="logo" href="index.php">
            Cinthia's Adventures
        </a>

        <nav>
            <a href="index.php">Home</a>
            <a href="application.php">Pilot Application</a>
            <a href="departure.php">Mars Departure Countdown</a>
            <a href="login.php">Employee Login</a>
        </nav>

    </header>

    <main class="form-page">

        <!-- Application introduction -->
        <section class="form-heading">

            <p class="eyebrow">
                JOIN THE NEXT GENERATION OF EXPLORERS
            </p>

            <h1>Mars Pilot Application</h1>

            <p>
                Tell us about yourself and your experience.
                Fields marked with * are required.
            </p>

        </section>

        <!--
            The form uses POST to send information to submitted.php.
            JavaScript checks the answers before the form is submitted.
        -->
        <form id="pilotForm" action="submitted.php"
              method="POST" novalidate>

            <div class="form-grid">

                <!-- Question 1: Applicant name -->
                <div class="form-group">

                    <label for="fullName">Full Name *</label>

                    <input
                        type="text"
                        id="fullName"
                        name="fullName"
                        required
                        placeholder="Example: Jordan Smith">

                    <small class="error" id="fullNameError"></small>

                </div>

                <!-- Question 2: Email address -->
                <div class="form-group">

                    <label for="email">Email Address *</label>

                    <input
                        type="email"
                        id="email"
                        name="email"
                        required
                        placeholder="you@example.com">

                    <small class="error" id="emailError"></small>

                </div>

                <!-- Question 3: Applicant age -->
                <div class="form-group">

                    <label for="age">Age *</label>

                    <input
                        type="number"
                        id="age"
                        name="age"
                        min="18"
                        max="80"
                        required
                        placeholder="Must be 18 or older">

                    <small class="error" id="ageError"></small>

                </div>

                <!-- Question 4: Flight experience -->
                <div class="form-group">

                    <label for="flightHours">
                        Total Flight Hours *
                    </label>

                    <input
                        type="number"
                        id="flightHours"
                        name="flightHours"
                        min="0"
                        max="100000"
                        required
                        placeholder="Example: 1500">

                    <small class="error" id="flightHoursError"></small>

                </div>

                <!-- Question 5: Pilot license -->
                <div class="form-group">

                    <label for="license">
                        Pilot License Type *
                    </label>

                    <select id="license" name="license" required>

                        <option value="">Choose an option</option>

                        <option value="Private Pilot">
                            Private Pilot
                        </option>

                        <option value="Commercial Pilot">
                            Commercial Pilot
                        </option>

                        <option value="Airline Transport Pilot">
                            Airline Transport Pilot
                        </option>

                        <option value="Military / Other">
                            Military / Other
                        </option>

                    </select>

                    <small class="error" id="licenseError"></small>

                </div>

                <!-- Question 6: Mission availability -->
                <div class="form-group">

                    <label for="missionLength">
                        Longest Mission You Are Willing to Fly (Months) *
                    </label>

                    <input
                        type="number"
                        id="missionLength"
                        name="missionLength"
                        min="1"
                        max="36"
                        required
                        placeholder="1 to 36 months">

                    <small class="error" id="missionLengthError"></small>

                </div>

                <!-- Question 7: Written experience -->
                <div class="form-group full-width">

                    <label for="experience">
                        Describe Your Aviation or Leadership Experience *
                    </label>

                    <textarea
                        id="experience"
                        name="experience"
                        rows="4"
                        required
                        placeholder="Tell us about your training, experience, and skills."></textarea>

                    <small class="error" id="experienceError"></small>

                </div>

                <!-- Question 8: Motivation -->
                <div class="form-group full-width">

                    <label for="reason">
                        Why Do You Want to Pilot a Mission to Mars? *
                    </label>

                    <textarea
                        id="reason"
                        name="reason"
                        rows="4"
                        required
                        placeholder="Share what motivates you to join our mission."></textarea>

                    <small class="error" id="reasonError"></small>

                </div>

            </div>

            <p class="form-note">
                Please review your answers before submitting your application.
            </p>

            <button class="button" type="submit">
                Submit Pilot Application
            </button>

            <!-- JavaScript displays validation messages here -->
            <p id="formMessage" class="form-message"
               role="alert" aria-live="polite"></p>

        </form>

    </main>

    <footer>
        <p>
            &copy; 2026 Cinthia's Adventures.
            Imaginary space tourism company.
        </p>
    </footer>

</body>
</html>
