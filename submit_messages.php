<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);
session_start();
include('db.php');

if (!isset($_SESSION['username'])) {
    exit("You are not logged in");
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $sender = $_POST['sender'] ?? '';
    $receiver = $_POST['receiver'] ?? '';
    $message = $_POST['message'] ?? '';

    if (empty(trim($message))) {
        exit("Message cannot be empty");
    }

    $stmt = $conn->prepare("INSERT INTO chat_messages (sender, receiver, message, created_at) VALUES (?, ?, ?, NOW())");
    $stmt->bind_param("sss", $sender, $receiver, $message);

    if (!$stmt->execute()) {
        exit("Insert error: " . $stmt->error);
    }

    $stmt->close();
    $conn->close();

    echo "Message sent successfully";
}
?>
