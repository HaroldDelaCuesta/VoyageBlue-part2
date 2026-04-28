<?php
session_start();
require 'db_config.php'; // Ensure this file exists with your DB connection details

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $email = $_POST['email'];
    $password = $_POST['password'];

    // Search the 'members' table
    $stmt = $pdo->prepare("SELECT * FROM members WHERE email = ?");
    $stmt->execute([$email]);
    $user = $stmt->fetch();

    // 1. First, check if the user exists and the password is correct
    if ($user && password_verify($password, $user['password'])) {
        
        // 2. Check if they are email verified
        if (isset($user['is_verified']) && $user['is_verified'] == 0) {
            header("Location: verify.php?email=" . urlencode($email) . "&error=not_verified");
            exit();
        }

        // --- ADMIN APPROVAL CHECK ---
        // If the user is NOT an admin, check if their status is still 'pending'
        if ($user['role'] !== 'admin' && isset($user['status']) && $user['status'] === 'pending') {
            header("Location: login.php?error=pending_admin");
            exit();
        }

        // 3. Set sessions
        $_SESSION['user_id'] = $user['id'];
        $_SESSION['user_name'] = $user['full_name'];
        $_SESSION['full_name'] = $user['full_name']; 
        $_SESSION['profile_pic'] = $user['profile_pic'];
        $_SESSION['is_elite'] = $user['is_elite'];
        $_SESSION['role'] = isset($user['role']) ? $user['role'] : 'customer';

        // 4. Role-Based Redirect Logic
        if ($_SESSION['role'] === 'admin') {
            // Admins go to the main Command Center
            header("Location: admin_dashboard.php"); 
        } elseif ($_SESSION['role'] === 'staff') {
            // Staff members go to their dedicated dashboard
            header("Location: staff_dashboard.php"); 
        } elseif ($_SESSION['is_elite'] == 1) {
            // Elite customers go to the special elite page
            header("Location: elite_dashboard.php"); 
        } else {
            // Regular customers go to the home page or user dashboard
            header("Location: index.php"); 
        }
        exit();

    } else {
        // Invalid credentials
        header("Location: login.php?error=1");
        exit();
    }
}
?>