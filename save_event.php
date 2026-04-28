<?php
session_start();
require 'db_config.php';

/**
 * save_event.php
 * Handles the insertion of park events into the database
 */

// 1. Security Check: Ensure the user is logged in and is an admin
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    // If not an admin, redirect to login or show an error
    header("Location: login.php");
    exit();
}

// 2. Check if the form was actually submitted via POST
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    
    // 3. Sanitize and collect input data
    // strip_tags prevents basic XSS; trim removes accidental whitespace
    $event_title = trim(strip_tags($_POST['event_title']));
    $event_date  = $_POST['event_date'];
    $event_desc  = trim(strip_tags($_POST['event_description']));

    // 4. Basic Validation
    if (empty($event_title) || empty($event_date)) {
        // Redirect back with an error message if required fields are missing
        header("Location: admin_dashboard.php?error=missing_fields");
        exit();
    }

    try {
        // 5. Prepare the SQL statement to prevent SQL Injection
        $sql = "INSERT INTO park_events (event_title, event_date, event_description) 
                VALUES (:title, :date, :description)";
        
        $stmt = $pdo->prepare($sql);
        
        // 6. Execute the statement
        $result = $stmt->execute([
            ':title'       => $event_title,
            ':date'        => $event_date,
            ':description' => $event_desc
        ]);

        if ($result) {
            // Success: Redirect back to the dashboard with a success flag
            header("Location: admin_dashboard.php?event_added=success");
            exit();
        } else {
            // Failure: Redirect with generic error
            header("Location: admin_dashboard.php?error=db_failure");
            exit();
        }

    } catch (PDOException $e) {
        // Log the error (optional) and redirect
        // In a production environment, don't echo $e->getMessage() to users
        header("Location: admin_dashboard.php?error=system_error");
        exit();
    }

} else {
    // If someone tries to access this file directly without POST
    header("Location: admin_dashboard.php");
    exit();
}
?>