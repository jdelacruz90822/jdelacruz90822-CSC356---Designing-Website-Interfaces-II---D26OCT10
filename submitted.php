<?php
// Escape submitted values before displaying them to help prevent HTML injection.
function clean_input($value) {
    return htmlspecialchars(trim($value ?? ""), ENT_QUOTES, "UTF-8");
}

// Read the form fields sent from application.php using the POST method.
$fullName = clean_input($_POST["fullName"] ?? "");
$email = clean_input($_POST["email"] ?? "");
$age = clean_input($_POST["age"] ?? "");
$flightHours = clean_input($_POST["flightHours"] ?? "");
$license = clean_input($_POST["license"] ?? "");
$missionLength = clean_input($_POST["missionLength"] ?? "");
$experience = clean_input($_POST["experience"] ?? "");
$reason = clean_input($_POST["reason"] ?? "");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Application Received | Cinthia's Adventures</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <header class="site-header">
        <a class="logo" href="index.php">Cinthia's Adventures</a>
        <nav aria-label="Main navigation">
            <a href="index.php">Home</a>
            <a href="application.php">Pilot Application</a>
        </nav>
    </header>

    <main class="form-page">
        <section class="confirmation-card">
            <?php if ($_SERVER["REQUEST_METHOD"] === "POST" && $fullName !== ""): ?>
                <p class="eyebrow">Transmission received</p>
                <h1>Thank you, <?php echo $fullName; ?>!</h1>
                <p>Your pilot application has been received for review. Here is a summary of the information you submitted:</p>

                <div class="application-summary">
                    <p><strong>Email:</strong> <?php echo $email; ?></p>
                    <p><strong>Age:</strong> <?php echo $age; ?></p>
                    <p><strong>Flight hours:</strong> <?php echo $flightHours; ?></p>
                    <p><strong>License:</strong> <?php echo $license; ?></p>
                    <p><strong>Mission length:</strong> <?php echo $missionLength; ?> month(s)</p>
                    <p><strong>Experience:</strong><br><?php echo nl2br($experience); ?></p>
                    <p><strong>Why Mars:</strong><br><?php echo nl2br($reason); ?></p>
                </div>
            <?php else: ?>
                <h1>No application was submitted.</h1>
                <p>Please use the application form to send your information.</p>
            <?php endif; ?>
            <a class="button" href="application.php">Return to Application</a>
            <a class="text-link" href="index.php">Back to Home</a>
        </section>
    </main>

    <footer>
        <p>&copy; 2026 Cinthia's Adventures. Imaginary space tourism company.</p>
    </footer>
</body>
</html>
