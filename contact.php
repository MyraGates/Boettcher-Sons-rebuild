<?php

// ==========================================
// BOETTCHER & SONS CONTACT FORM
// ==========================================

// Only accept form submissions using POST.
if ($_SERVER["REQUEST_METHOD"] !== "POST") {
    http_response_code(405);
    exit("Method not allowed.");
}

// Load email configuration.
require_once __DIR__ . "/config.php";


// ==========================================
// HELPER FUNCTION
// ==========================================

function cleanInput($value)
{
    if (!is_string($value)) {
        return "";
    }

    return trim($value);
}


// ==========================================
// COLLECT FORM INFORMATION
// ==========================================

$name = cleanInput($_POST["name"] ?? "");
$email = cleanInput($_POST["email"] ?? "");
$phone = cleanInput($_POST["phone"] ?? "");
$service = cleanInput($_POST["service"] ?? "");
$message = cleanInput($_POST["message"] ?? "");
$preferredContact = cleanInput($_POST["preferredContact"] ?? "");
$honeypot = cleanInput($_POST["companyWebsite"] ?? "");


// ==========================================
// SPAM PROTECTION
// ==========================================

// If the hidden field contains information,
// assume the submission is spam.
if ($honeypot !== "") {
    http_response_code(400);
    exit("Unable to process your submission.");
}


// ==========================================
// VALIDATE FORM INFORMATION
// ==========================================

$errors = [];

if ($name === "" || strlen($name) > 100) {
    $errors[] = "Please enter a valid name.";
}

if (
    $email === "" ||
    strlen($email) > 254 ||
    !filter_var($email, FILTER_VALIDATE_EMAIL)
) {
    $errors[] = "Please enter a valid email address.";
}

if (strlen($phone) > 30) {
    $errors[] = "Please enter a shorter phone number.";
}

$allowedServices = [
    "Fabrication",
    "Repair",
    "Crane Work",
    "HandRail",
    "Other"
];

if (!in_array($service, $allowedServices, true)) {
    $errors[] = "Please select a valid service.";
}

if ($message === "" || strlen($message) > 5000) {
    $errors[] = "Please enter a message under 5000 characters.";
}

$allowedContactMethods = [
    "Email",
    "Phone"
];

if (!in_array($preferredContact, $allowedContactMethods, true)) {
    $errors[] = "Please select a valid contact method.";
}


// ==========================================
// RETURN VALIDATION ERRORS
// ==========================================

if (!empty($errors)) {
    http_response_code(400);

    echo "<h1>Please check your submission</h1>";

    foreach ($errors as $error) {
        echo "<p>" . htmlspecialchars($error, ENT_QUOTES, "UTF-8") . "</p>";
    }

    echo '<p><a href="contact.html">Return to contact form</a></p>';

    exit;
}


// ==========================================
// PREPARE EMAIL
// ==========================================

$subject = "New Boettcher & Sons Website Inquiry";

$emailBody =
    "New website contact form submission\n\n" .
    "Name: " . $name . "\n" .
    "Email: " . $email . "\n" .
    "Phone: " . ($phone !== "" ? $phone : "Not provided") . "\n" .
    "Service: " . $service . "\n" .
    "Preferred Contact: " . $preferredContact . "\n\n" .
    "Message:\n" . $message . "\n";


// Use a fixed business sender address.
// Never use visitor-provided data in the From header.
$headers = [
    "From" => $senderName . " <" . $senderEmail . ">",
    "Reply-To" => $email,
    "Content-Type" => "text/plain; charset=UTF-8"
];


// ==========================================
// SEND EMAIL
// ==========================================

$emailSent = false;

if ($emailMethod === "mail") {

    $emailSent = mail(
        $recipientEmail,
        $subject,
        $emailBody,
        $headers
    );

}

/*
==========================================
OPTIONAL SMTP METHOD - DISABLED
==========================================

If GoDaddy mail() is unreliable, we can switch
to SMTP after confirming the hosting settings.

SMTP will require a mail library such as PHPMailer
and the correct SMTP credentials.

We will configure that later if needed.

*/


// ==========================================
// DISPLAY RESULT
// ==========================================

if ($emailSent) {

    echo "<h1>Thank you!</h1>";
    echo "<p>Your message has been submitted successfully.</p>";
    echo '<p><a href="index.html">Return to homepage</a></p>';

} else {

    http_response_code(500);

    echo "<h1>Message could not be sent</h1>";
    echo "<p>Please contact Boettcher & Sons directly by phone or email.</p>";
    echo '<p><a href="contact.html">Return to contact form</a></p>';

}

?>