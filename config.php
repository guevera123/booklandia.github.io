<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname = "booklandia";

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Función para enviar email (configura tu servidor SMTP si es necesario; mail() es básico)
function send_email($to, $subject, $message) {
    $headers = "From: noreply@booklandia.com\r\n";
    mail($to, $subject, $message, $headers);
}
?>