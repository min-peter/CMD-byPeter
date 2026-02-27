<?php
require_once 'vendor/autoload.php';

function registerUser($data) {
    validateUser($data);
    saveToDB($data);
    sendWelcomeEmail($data['email']);

    return "User registered successfully!";
}

function validateUser($data) {
    if (empty($data['email']) || !filter_var($data['email'], FILTER_VALIDATE_EMAIL)) {
        throw new Exception("Invalid email!");
    }
    if (strlen($data['password']) < 8) {
        throw new Exception("Password too short!");
    }
}

function connectDB() {
    $conn = new mysqli("localhost", "admin", "admin", "cmd_database");
    if ($conn->connect_error) {
        die("Connection failed: " . $conn->connect_error);
    }
    return $conn;
}

function saveToDB($data) {
    $conn = connectDB();
    $hashedPassword = password_hash($data['password'], PASSWORD_DEFAULT);
    $stmt = $conn->prepare("INSERT INTO users (email, password) VALUES (?, ?)");
    $stmt->bind_param("ss", $data['email'], $hashedPassword);
    $stmt->execute();
}

function sendWelcomeEmail($email) {
    $to = $email;
    $subject = "Welcome to the App";
    $message = "Thanks for joining us!";
    $headers = "From: no-reply@example.com";
    
    mail($to, $subject, $message, $headers);
}