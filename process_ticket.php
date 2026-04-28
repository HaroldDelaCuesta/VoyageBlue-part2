<?php
session_start();
require 'db_config.php';

// 1. Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    // Redirect to login if they try to buy without an account
    header("Location: login.php?error=must_login");
    exit();
}

if (isset($_POST['ticket_type'])) {
    $user_id = $_SESSION['user_id'];
    $selected_ticket = $_POST['ticket_type'];

    // 2. Define Official Pricing (Matches your Image)
    $pricing = [
        "AQUALAND PASS" => 450,
        "BLUE HOUR PASS" => 2500,
        "MOONLIGHT PASS" => 650,
        "BLUEFIN PASS" => 250,
        "SEA BREEZE PASS" => 800,
        "GOLDEN AGERS PASS" => 500
    ];

    // 3. Validate if the ticket exists in our list
    if (array_key_exists($selected_ticket, $pricing)) {
        $price = $pricing[$selected_ticket];

        try {
            // 4. Insert into the orders table
            $stmt = $pdo->prepare("INSERT INTO orders (user_id, ticket_type, total_price) VALUES (?, ?, ?)");
            $stmt->execute([$user_id, $selected_ticket, $price]);

            // 5. Redirect to Dashboard with success message
            header("Location: user_dashboard.php?status=success");
            exit();
        } catch (PDOException $e) {
            die("Database Error: " . $e->getMessage());
        }
    } else {
        header("Location: index.php?error=invalid_ticket");
        exit();
    }
} else {
    header("Location: index.php");
    exit();
}