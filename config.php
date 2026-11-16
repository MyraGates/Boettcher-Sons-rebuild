<?php

// ==========================================
// BOETTCHER & SONS CONTACT FORM CONFIGURATION
// ==========================================

// Email address that receives contact submissions.
$recipientEmail = "sales@boettcherandsons.com";

// Sender information.
//
// IMPORTANT:
// Confirm this address is authorized for outgoing
// email through the hosting account before testing.
//
// Do not use a visitor's email as the From address.
$senderName = "Boettcher & Sons Website";
$senderEmail = "website@boettcherandsons.com";

// Select the email delivery method.
// We will start with PHP mail().
$emailMethod = "mail";


// ==========================================
// OPTIONAL SMTP CONFIGURATION
// ==========================================
//
// SMTP is disabled for now.
//
// If PHP mail() does not work reliably, we can
// configure SMTP after checking the GoDaddy account.
//
// We will obtain the correct server, port, encryption,
// username, and password from the email provider.
//
// Do not put real passwords or credentials in GitHub.
//
// Example settings (not active):
//
// $smtpSettings = [
//     "host" => "",
//     "port" => 587,
//     "encryption" => "tls",
//     "username" => "",
//     "password" => ""
// ];

?>