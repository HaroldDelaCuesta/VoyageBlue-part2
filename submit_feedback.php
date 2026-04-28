<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // We get the name from the session to ensure it's authentic
    $guest_name = $_SESSION['full_name'] ?? 'Anonymous Guest';
    $rating = $_POST['rating'];
    $comment = $_POST['comment'];

    try {
        $stmt = $pdo->prepare("INSERT INTO feedbacks (guest_name, rating, comment) VALUES (?, ?, ?)");
        $stmt->execute([$guest_name, $rating, $comment]);
        
        // Redirect back to home or a thank you page
        header("Location: index.php?feedback=success");
        exit();
    } catch (PDOException $e) {
        die("Error submitting feedback: " . $e->getMessage());
    }
}
?>