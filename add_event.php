<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id']) && $_SESSION['role'] === 'admin') {
    $title = $_POST['event_title'];
    $date = $_POST['event_date'];
    $desc = $_POST['event_description'];

    $stmt = $pdo->prepare("INSERT INTO admin_events (title, event_date, description) VALUES (?, ?, ?)");
    if ($stmt->execute([$title, $date, $desc])) {
        header("Location: admin_dashboard.php?msg=Event added successfully");
    } else {
        echo "Error adding event.";
    }
}
?>