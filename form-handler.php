<?php
$name = $_POST['name'];
$visitor_email=$_POST['email'];
$subject=$_POST['subject'];
$message=$_POST['message'];

$email_form='info@.com';
$email_subject='New form submission';
$email_body="User Name: $name.\n";
             "User email: $visitoe_email.\n";
             "User subject: $subject.\n";
             "User message: $message.\n";

$to='naman9685@gmail.com';
$headers="Form: $email_form \r\n";
$headers .="Reply-To: $visitor_email";
mail($to, $email_subject, $email_body, $headers);
header("Location: contact.html");

?>