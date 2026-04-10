<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = htmlspecialchars($_POST["full_name"]);
    $email = htmlspecialchars($_POST["email"]);
    $phone = htmlspecialchars($_POST["phone"]);
    $project_type = htmlspecialchars($_POST["project_type"]);
    $message = htmlspecialchars($_POST["message"]);

    $to = "andriteckwsenterprises@gmail.com"; // Your receiving email
    $subject = "New Quote Request from $name";
    $body = "Name: $name\nEmail: $email\nPhone: $phone\nProject Type: $project_type\nMessage:\n$message";
    $headers = "From: $email";

    if (mail($to, $subject, $body, $headers)) {
        echo "Thank you! Your message has been sent.";
    } else {
        echo "Sorry, there was an error sending your message.";
    }
}
?>