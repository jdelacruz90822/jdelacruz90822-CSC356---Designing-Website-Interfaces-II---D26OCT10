<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilot Application | Cinthia's Adventures</title>
    <link rel="stylesheet" href="style.css">
    <!-- JavaScript file handles the form's client-side validation. -->
    <script src="validation.js" defer></script>
</head>
<body>
    <!-- Navigation makes it easy to return to the company home page. -->
    <header class="site-header">
        <a class="logo" href="index.php">Cinthia's Adventures</a>
        <nav aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="application.php" aria-current="page">Pilot Application</a>
        </nav>
    </header>

    <main class="form-page">
        <section class="form-heading">
            <p class="eyebrow">Join the next generation of explorers</p>
            <h1>Mars Pilot Application</h1>
            <p>Tell us about yourself and your experience. Fields marked with * are required.</p>
        </section>

        <!-- The form sends the applicant's information to submitted.php using POST. -->
        <form id="pilotForm" action="submitted.php" method="POST" novalidate>
            <div class="form-grid">
                <div class="form-group">
                    <label for="fullName">Full name *</label>
                    <input type="text" id="fullName" name="fullName" required
                           placeholder="Example: Jordan Smith">
                    <small class="error" id="fullNameError"></small>
                </div>

                <div class="form-group">
                    <label for="email">Email address *</label>
                    <input type="email" id="email" name="email" required
                           placeholder="you@example.com">
                    <small class="error" id="emailError"></small>
                </div>

                <div class="form-group">
                    <label for="age">Age *</label>
                    <input type="number" id="age" name="age" min="18" max="80" required
                           placeholder="Must be 18 or older">
                    <small class="error" id="ageError"></small>
                </div>

                <div class="form-group">
                    <label for="flightHours">Total flight hours *</label>
                    <input type="number" id="flightHours" name="flightHours" min="0"
                           max="100000" required placeholder="Example: 1500">
                    <small class="error" id="flightHoursError"></small>
                </div>

                <div class="form-group">
                    <label for="license">Pilot license type *</label>
                    <select id="license" name="license" required>
                        <option value="">Choose an option</option>
                        <option value="Private Pilot">Private Pilot</option>
                        <option value="Commercial Pilot">Commercial Pilot</option>
                        <option value="Airline Transport Pilot">Airline Transport Pilot</option>
                        <option value="Military / Other">Military / Other</option>
                    </select>
                    <small class="error" id="licenseError"></small>
                </div>

                <div class="form-group">
                    <label for="missionLength">Longest mission you are willing to fly (months) *</label>
                    <input type="number" id="missionLength" name="missionLength"
                           min="1" max="36" required placeholder="1 to 36 months">
                    <small class="error" id="missionLengthError"></small>
                </div>

                <div class="form-group full-width">
                    <label for="experience">Describe your aviation or leadership experience *</label>
                    <textarea id="experience" name="experience" rows="4" required
                              placeholder="Tell us about your training, experience, and skills."></textarea>
                    <small class="error" id="experienceError"></small>
                </div>

                <div class="form-group full-width">
                    <label for="reason">Why do you want to pilot a mission to Mars? *</label>
                    <textarea id="reason" name="reason" rows="4" required
                              placeholder="Share what motivates you to join our mission."></textarea>
                    <small class="error" id="reasonError"></small>
                </div>
            </div>

            <p class="form-note">Please review your answers before submitting your application.</p>
            <button class="button" type="submit">Submit Pilot Application</button>
            <p id="formMessage" class="form-message" role="alert" aria-live="polite"></p>
        </form>
    </main>

    <footer>
        <p>&copy; 2026 Cinthia's Adventures. Imaginary space tourism company.</p>
    </footer>
</body>
</html>
