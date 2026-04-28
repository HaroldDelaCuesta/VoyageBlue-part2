<?php
session_start();
require 'db_config.php';

// Check if admin is logged in
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Check for ID and Status (Role is also now expected from the dashboard form)
if (isset($_GET['id']) && isset($_GET['new_status'])) {
    $userId = $_GET['id'];
    $newStatus = $_GET['new_status'];
    
    // Default to 'customer' if for some reason the role isn't passed
    $role = isset($_GET['role']) ? $_GET['role'] : 'customer';

    // UPDATE: We now set both status AND role
    $stmt = $pdo->prepare("UPDATE members SET status = ?, role = ? WHERE id = ?");
    
    if ($stmt->execute([$newStatus, $role, $userId])) {
        // Redirect back to dashboard with a success parameter
        header("Location: admin_dashboard.php?msg=updated");
    } else {
        // Handle database error
        echo "Error updating record.";
    }
} else {
    // Redirect if parameters are missing
    header("Location: admin_dashboard.php");
}
exit();
?>