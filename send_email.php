<?php


if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $to = "efi_inc@yahoo.com"; // recipient email
    $from = $_POST['email']; // sender email
    $name = $_POST['name'];
    $subject = "Message from " . $name;
    $message = "Name: " . $name . "\n" .
               "Email: " . $_POST['email'] . "\n" .
               "Message: " . $_POST['message'];

    $headers = "From: " . $from . "\r\n" .
               "Reply-To: " . $from . "\r\n";

    if (mail($to, $subject, $message, $headers)) {
        echo "Your message has been sent successfully.";
    } else {
        echo "Sorry, there was an error sending your message.";
    }
}
?>