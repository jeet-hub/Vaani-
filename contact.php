<?php

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

require 'PHPMailer/src/Exception.php';
require 'PHPMailer/src/PHPMailer.php';
require 'PHPMailer/src/SMTP.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {

$name = strip_tags(trim($_POST["name"]));
$email = filter_var(trim($_POST["email"]), FILTER_SANITIZE_EMAIL);
$message = trim($_POST["message"]);

$mail = new PHPMailer(true);

try {

$mail->isSMTP();
$mail->Host = 'smtp.hostinger.com';
$mail->SMTPAuth = true;
$mail->Username = 'connect@vertexnext.com';
$mail->Password = 'Vertex@2025!';
$mail->SMTPSecure = 'tls';
$mail->Port = 587;

/* Sender Email (Must be same as SMTP email) */
$mail->setFrom('connect@vertexnext.com', 'Website Contact Form');

/* Receiver Emails */
$mail->addAddress('info@vaaniinfosystems.com');
$mail->addAddress('parimal.rawani@vertexgroupofcompanies.com');

/* Reply to user email */
$mail->addReplyTo($email, $name);

$mail->Subject = "New Contact Form Message";

$mail->Body = "
You have received a new message from the website contact form.

Name: $name
Email: $email

Message:
$message
";

$mail->send();

echo "Message sent successfully";

} catch (Exception $e) {

echo "Mailer Error: {$mail->ErrorInfo}";

}

}

?>