<?php
// BOETTCHER & SONS CONTACT FORM HANDLER

// Only accept form submissions.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Load the email configuration.
require_once __DIR__ . "/config.php";

// Clean incoming form values.
function cleanInput($value)
{
    if (!is_string($value)) {
        return "";
    }

    return trim($value);
}

// Read the form fields.
$name = cleanInput($_POST["name"] ?? "");
$email = cleanInput($_POST["email"] ?? "");
$phone = cleanInput($_POST["phone"] ?? "");
$service = cleanInput($_POST["service"] ?? "");
$message = cleanInput($_POST["message"] ?? "");
$preferredContact = cleanInput($_POST["preferredContact"] ?? "");

// Spam prevention honeypot.
$honeypot = cleanInput($_POST["companyWebsite"] ?? "");

if ($honeypot !== "") {
    http_response_code(400);
    exit("Unable to process your submission.");
}

// Validate the submitted information.
$errors = [];

if (
    $name === "" || strlen($name) > 100 ||
    preg_match("/[\r\n]/", $name)
) {
    $errors[] = "Please enter a valid name.";
}

if (
    $email === "" ||
    strlen($email) > 254 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL) ||
    preg_match("/[\r\n]/", $email)
) {
    $errors[] = "Please enter a valid email address.";
}

if (
    strlen($phone) > 30 ||
    preg_match("/[\r\n]/", $phone)
) {
    $errors[] = "Please enter a valid phone number.";
}

// Match the service choices in contact.html.
$allowedServices = [
    "Fabrication",
    "Repair",
    "Crane Work",
    "Handrail",
    "Other"
];

if (!in_array($service, $allowedServices, true)) {
    $errors[] = "Please select a valid service.";
}

if ($message === "" || strlen($message) > 5000) {
    $errors[] = "Please enter a message under 5000 characters.";
}

$allowedContactMethods = ["Email", "Phone"];

if (!in_array($preferredContact, $allowedContactMethods, true)) {
    $errors[] = "Please select a valid contact method.";
}

// Display validation errors.
if (!empty($errors)) {
    http_response_code(400);
    ?>
    <!DOCTYPE html>
    <html lang="en">

    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>Check Your Submission | Boettcher & Sons</title>
        <link rel="stylesheet" href="style.css">
    </head>

    <body>
        <main class="message-page">
            <div class="message-container">

                <div class="message-icon error">!</div>

                <h1>Please Check Your Submission</h1>

                <p>There were a few problems with your form:</p>

                <?php foreach ($errors as $error): ?>
                    <p>
                        <?= htmlspecialchars($error, ENT_QUOTES, "UTF-8") ?>
                    </p>
                <?php endforeach; ?>

                <a href="contact.html" class="message-button">
                    Return to Contact Form
                </a>

            </div>
        </main>
    </body>

    </html>
    <?php
    exit;
}

// Build the email subject and message.
$subject = "New Boettcher & Sons Website Inquiry";

$emailBody =
    "A new website inquiry has been submitted.\n\n" .
    "Name: " . $name . "\n" .
    "Email: " . $email . "\n" .
    "Phone: " . ($phone !== "" ? $phone : "Not provided") . "\n" .
    "Service: " . $service . "\n" .
    "Preferred Contact: " . $preferredContact . "\n\n" .
    "Message:\n" . $message . "\n";

// Set email headers.
$headers = [
    "From" => $senderName . " <" . $senderEmail . ">",
    "Reply-To" => $email,
    "Content-Type" => "text/plain; charset=UTF-8"
];

// Send the email using the hosting server.
$emailSent = mail(
    $recipientEmail,
    $subject,
    $emailBody,
    $headers
);

//Display the result.
if ($emailSent) {
    echo "<h1>Thank you!</h1>";
    echo "<p>Your message has been submitted successfully.</p>";
    echo '<p><a href="index.html">Return to the homepage</a></p>';
} else {
    http_response_code(500);

    echo "<h1>Message could not be sent</h1>";
    echo "<p>Please contact Boettcher & Sons directly by phone or email.</p>";
    echo '<p><a href="contact.html">Return to the contact form</a></p>';
}

?>