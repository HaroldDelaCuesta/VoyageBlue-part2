<?php
require 'db_config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $full_name = $_POST['full_name'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    // 1. Hash the password securely
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // 2. LOGIC: If the email is Leon's, make him an Admin immediately
    // Otherwise, they are a standard 'member'
    if ($email === 'leon@voyageblue.com') {
        $role = 'admin';
        $status = 'manager';
        $is_verified = 1; // Auto-verify Leon
    } else {
        $role = 'member';
        $status = 'pending';
        $is_verified = 1; // Since we cancelled PHPMailer, we set this to 1
    }

    try {
        // 3. Insert into database
        $stmt = $pdo->prepare("INSERT INTO members (full_name, email, password, role, status, is_verified) VALUES (?, ?, ?, ?, ?, ?)");
        
        if ($stmt->execute([$full_name, $email, $hashed_password, $role, $status, $is_verified])) {
            header("Location: login.php?success=account_created");
        } else {
            header("Location: register.php?error=registration_failed");
        }
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) {
            header("Location: register.php?error=email_exists");
        } else {
            die("Database Error: " . $e->getMessage());
        }
    }
    exit();
}
?>