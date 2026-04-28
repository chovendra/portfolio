<?php

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $name = strip_tags($_POST['name']);
    $email = strip_tags($_POST['email']);
    $subject = strip_tags($_POST['subject']);
    $message = strip_tags($_POST['message']);

    // ✅ Yaha apna email change karo
    $to = "csanhra92@gmail.com";

    // Subject agar empty ho to default de do
    if(empty($subject)) {
        $subject = "New Contact Form Message";
    }

    // Mail content
    $full_message = "You received a new message:\n\n";
    $full_message .= "Name: $name\n";
    $full_message .= "Email: $email\n\n";
    $full_message .= "Message:\n$message";

    // Headers (important)
    $headers = "From: noreply@yourdomain.com\r\n";
    $headers .= "Reply-To: $email\r\n";

    // Send mail
    if(mail($to, $subject, $full_message, $headers)) {
        echo "<script>alert('Message Sent Successfully'); window.location.href='index.html';</script>";
    } else {
        echo "<script>alert('Error! Message not sent'); window.history.back();</script>";
    }

}
?>