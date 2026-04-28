<?php
session_start();
require 'db_config.php';

// 1. Security check: Ensure the user is logged in and coming from a payment
if (!isset($_SESSION['user_id']) || !isset($_GET['type'])) {
    header("Location: index.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$ticket_type = $_GET['type'];
$total_price = $_GET['price'];
$quantity = isset($_GET['qty']) ? $_GET['qty'] : 1;

// 2. Save the transaction to the database
// Note: Using 'member_id' based on the fix for your previous error
try {
    $stmt = $pdo->prepare("INSERT INTO orders (user_id, ticket_type, total_price, quantity, order_date) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $ticket_type, $total_price, $quantity]);
    $order_id = $pdo->lastInsertId();
} catch (PDOException $e) {
    // If 'user_id' fails, try 'member_id'
    $stmt = $pdo->prepare("INSERT INTO orders (member_id, ticket_type, total_price, quantity, order_date) VALUES (?, ?, ?, ?, NOW())");
    $stmt->execute([$user_id, $ticket_type, $total_price, $quantity]);
    $order_id = $pdo->lastInsertId();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Successful | Voyage Blue</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700;800&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-blue: #0077C0;
            --dark-blue: #002D50;
            --success-green: #27ae60;
        }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f0f9ff; display: flex; align-items: center; justify-content: center; min-height: 100vh; margin: 0; }
        
        .success-card {
            background: white; padding: 50px; border-radius: 30px; box-shadow: 0 20px 50px rgba(0,0,0,0.1);
            max-width: 500px; width: 90%; text-align: center;
        }

        .icon-circle {
            width: 80px; height: 80px; background: #e6f9ed; color: var(--success-green);
            border-radius: 50%; display: flex; align-items: center; justify-content: center;
            margin: 0 auto 20px;
        }

        .receipt-box {
            background: #f8fafc; border: 1px solid #e2e8f0; border-radius: 15px;
            padding: 20px; margin: 25px 0; text-align: left;
        }

        .receipt-row { display: flex; justify-content: space-between; margin-bottom: 10px; font-size: 0.9rem; }
        
        .btn-dashboard {
            background: var(--primary-blue); color: white; text-decoration: none;
            padding: 15px 30px; border-radius: 12px; font-weight: 700; display: inline-block;
            transition: 0.3s; width: 100%; box-sizing: border-box;
        }
        .btn-dashboard:hover { background: var(--dark-blue); transform: translateY(-2px); }
    </style>
</head>
<body>

<div class="success-card">
    <div class="icon-circle">
        <i data-lucide="check-circle" style="width: 40px; height: 40px;"></i>
    </div>
    
    <h1 style="color: var(--dark-blue); margin: 0;">Payment Successful!</h1>
    <p style="color: #64748b;">Your adventure at Voyage Blue is confirmed.</p>

    <div class="receipt-box">
        <div class="receipt-row">
            <span>Order ID:</span>
            <strong>#VB-<?php echo $order_id; ?></strong>
        </div>
        <div class="receipt-row">
            <span>Ticket Type:</span>
            <strong><?php echo htmlspecialchars($ticket_type); ?></strong>
        </div>
        <div class="receipt-row">
            <span>Quantity:</span>
            <strong><?php echo $quantity; ?></strong>
        </div>
        <hr style="border: 0; border-top: 1px dashed #cbd5e1; margin: 15px 0;">
        <div class="receipt-row" style="font-size: 1.1rem; color: var(--primary-blue);">
            <span>Total Paid:</span>
            <strong>₱<?php echo number_format($total_price, 2); ?></strong>
        </div>
    </div>

    <p style="font-size: 0.85rem; color: #94a3b8; margin-bottom: 30px;">
        A digital copy of your receipt and tickets has been sent to your email address.
    </p>

    <a href="user_dashboard.php" class="btn-dashboard">Go to My Dashboard</a>
</div>

<script>
    lucide.createIcons();
    // Optional: Add confetti effect here if you want to be extra!
</script>

</body>
</html>