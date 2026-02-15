<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Collect form data safely
    $name  = isset($_POST['name']) ? htmlspecialchars($_POST['name']) : '';
    $email = isset($_POST['email']) ? htmlspecialchars($_POST['email']) : '';
    $phone = isset($_POST['phone']) ? htmlspecialchars($_POST['phone']) : '';

    // Where to send the email
    $to = "milanshit791@gmail.com";  // <-- your email
    $subject = "New Contact Form Submission";

    // Message body
    $message = "You have received a new message from the contact form:\n\n";
    $message .= "Name: " . $name . "\n";
    $message .= "Email: " . $email . "\n";
    $message .= "Phone: " . $phone . "\n";

    // Headers
    $headers = "From: no-reply@yourdomain.com\r\n"; 
    $headers .= "Reply-To: " . $email . "\r\n"; 
    $headers .= "X-Mailer: PHP/" . phpversion();

    // Try sending email
    if (mail($to, $subject, $message, $headers)) {
        echo "success";
    } else {
        echo "error";
    }
} else {
    echo "invalid";
}
?>
