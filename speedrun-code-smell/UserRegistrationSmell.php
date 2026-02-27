<?php
require_once 'vendor/autoload.php';

function registerUser($data) {
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email!");
    }
    if (strlen($data['password']) < 8) {
        throw new Exception("Password too short!");
    }
    $conn = new mysqli("localhost", "db_user", "db_pass", "app_db");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $data['email'], $hashedPassword);
    $stmt->execute();
    $to = $data['email'];
    $subject = "Welcome to the App";
    $message = "Thanks for joining us!";
    $headers = "From: no-reply@example.com";
    mail($to, $subject, $message, $headers);    
    return "User registered successfully!";
}