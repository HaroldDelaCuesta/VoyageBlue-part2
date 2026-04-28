<?php
session_start();
require 'db_config.php';

// Security check: only admins allowed
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get the current admin's updated info from Session
$current_name = $_SESSION['full_name'] ?? 'Leon S. Kennedy';
$current_pic = !empty($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : 'images/admin_default.png';

// 1. Fetch Revenue Statistics
try {
    // We use COALESCE to ensure we get 0 instead of NULL if the table is empty
    $revenueStmt = $pdo->query("SELECT SUM(total_price) as total_earnings, COUNT(*) as total_tickets FROM orders");
    $stats = $revenueStmt->fetch();

    $totalEarnings = $stats['total_earnings'] ?? 0;
    $totalTickets = $stats['total_tickets'] ?? 0;

    // 2. Fetch All Ticket Orders - Explicitly naming columns to ensure they are retrieved
    $stmt = $pdo->query("SELECT id, full_name, email, visit_date, total_price, is_member, order_date FROM orders ORDER BY order_date DESC");
    $orders = $stmt->fetchAll();
} catch (PDOException $e) {
    $totalEarnings = 0;
    $totalTickets = 0;
    $orders = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Ticket Orders | Voyage Blue Admin</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #0ea5e9;
            --primary-dark: #0284c7;
            --dark-bg: #0f172a;
            --sidebar-width: 280px;
            --nav-height: 70px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: 'Plus Jakarta Sans', sans-serif; 
            background: #f8fafc; 
            display: flex; 
            min-height: 100vh;
            padding-top: var(--nav-height);
        }

        /* --- Top Navigation Bar --- */
        .top-nav {
            position: fixed; top: 0; left: 0; right: 0;
            height: var(--nav-height); background: white;
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 5%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); z-index: 1100;
        }

        .top-nav .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); text-decoration: none; }
        
        .top-nav ul { display: flex; list-style: none; gap: 30px; }
        .top-nav ul li a { text-decoration: none; color: #64748b; font-weight: 600; font-size: 0.9rem; transition: 0.2s; }
        .top-nav ul li a:hover { color: var(--primary); }

        .nav-profile { display: flex; align-items: center; gap: 15px; }
        .nav-profile-text { text-align: right; }
        .nav-profile-img { 
            width: 38px; height: 38px; border-radius: 50%; 
            overflow: hidden; border: 2px solid #f1f5f9; 
            display: flex; align-items: center; justify-content: center;
        }
        .nav-profile-img img { width: 100%; height: 100%; object-fit: cover; }

        /* --- Sidebar --- */
        .sidebar { 
            width: var(--sidebar-width); background: var(--dark-bg); color: white; 
            height: calc(100vh - var(--nav-height)); padding: 40px 24px; 
            position: fixed; top: var(--nav-height); left: 0;
            display: flex; flex-direction: column; z-index: 1000;
        }

        .nav-item { 
            padding: 14px 16px; border-radius: 12px; margin-bottom: 8px; 
            cursor: pointer; display: flex; align-items: center; gap: 12px;
            transition: all 0.2s ease; color: #94a3b8; text-decoration: none; font-weight: 500;
        }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: white; }
        .nav-item.active { background: var(--primary); color: white; }

        /* --- Main Content --- */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px 60px; }
        
        .header-title { margin-bottom: 30px; }
        .header-title h1 { font-size: 1.8rem; font-weight: 800; color: var(--dark-bg); }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 24px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 24px; border-radius: 20px; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .stat-card h3 { color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card p { margin-top: 10px; font-size: 2.2rem; font-weight: 800; }
        .stat-card.revenue p { color: #15803d; }

        .section-card { background: white; border-radius: 24px; padding: 30px; border: 1px solid #f1f5f9; }
        .custom-table { width: 100%; border-collapse: collapse; }
        .custom-table th { text-align: left; padding: 16px; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; }
        .custom-table td { padding: 20px 16px; border-bottom: 1px solid #f8fafc; font-size: 0.9rem; }

        .badge-member { background: #e0f2fe; color: #0369a1; padding: 4px 10px; border-radius: 6px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; }
        .price-text { font-weight: 700; color: var(--dark-bg); }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="admin_dashboard.php" class="logo">Voyage Blue</a>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="exhibits.php">Exhibits</a></li>
        <li><a href="ticket.php">Tickets</a></li>
        <li><a href="about.php">About</a></li>
    </ul>
    <div class="nav-profile">
        <div class="nav-profile-text">
            <div style="font-size: 0.85rem; font-weight: 700; color: var(--dark-bg);"><?php echo htmlspecialchars($current_name); ?></div>
            <div style="font-size: 0.7rem; color: var(--primary); font-weight: 800; text-transform: uppercase;">System Administrator</div>
        </div>
        <div class="nav-profile-img">
            <img src="<?php echo $current_pic; ?>" alt="Admin Profile">
        </div>
    </div>
</nav>

<div class="sidebar">
    <div class="nav-group">
        <a href="admin_dashboard.php" class="nav-item"><i data-lucide="users"></i> User Management</a>
        <a href="ticket_orders.php" class="nav-item active"><i data-lucide="ticket"></i> Ticket Orders</a>
        <a href="animal_logs.php" class="nav-item"><i data-lucide="waves"></i> Animal Logs</a>
        <a href="reports.php" class="nav-item"><i data-lucide="bar-chart-3"></i> Reports</a>
    </div>
    <a href="admin_settings.php" class="nav-item" style="margin-top: auto;"><i data-lucide="settings"></i> Settings</a>
</div>

<div class="main-content">
    <div class="header-title">
        <h1>Ticket Sales & Revenue</h1>
        <p style="color: #64748b; margin-top: 5px;">Tracking all transactions and park admissions.</p>
    </div>

    <div class="stats-grid">
        <div class="stat-card revenue">
            <h3>Total Earned</h3>
            <p>₱<?php echo number_format($totalEarnings, 2); ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Tickets Sold</h3>
            <p><?php echo number_format($totalTickets); ?></p>
        </div>
    </div>

    <div class="section-card">
        <h2 style="margin-bottom: 20px; font-size: 1.2rem;">Order History</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Transaction ID</th>
                    <th>Customer Details</th>
                    <th>Visit Date</th>
                    <th>Type</th>
                    <th>Amount</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($orders)): ?>
                    <tr>
                        <td colspan="5" style="text-align: center; color: #94a3b8; padding: 40px;">No ticket orders found.</td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($orders as $order): ?>
                    <tr>
                        <td style="color: #64748b; font-weight: 600;">#VB-<?php echo str_pad($order['id'] ?? 0, 5, '0', STR_PAD_LEFT); ?></td>
                        <td>
                            <strong><?php echo htmlspecialchars($order['full_name'] ?? 'Guest'); ?></strong><br>
                            <small style="color: #64748b;"><?php echo htmlspecialchars($order['email'] ?? 'N/A'); ?></small>
                        </td>
                        <td>
                            <div style="display: flex; align-items: center; gap: 8px;">
                                <i data-lucide="calendar" style="width: 14px; color: var(--primary);"></i>
                                <?php echo isset($order['visit_date']) ? date('M d, Y', strtotime($order['visit_date'])) : 'Pending'; ?>
                            </div>
                        </td>
                        <td>
                            <?php if (isset($order['is_member']) && $order['is_member']): ?>
                                <span class="badge-member">Elite Member</span>
                            <?php else: ?>
                                <span style="font-size: 0.7rem; color: #94a3b8; font-weight: 700; text-transform: uppercase;">Standard</span>
                            <?php endif; ?>
                        </td>
                        <td class="price-text">₱<?php echo number_format($order['total_price'] ?? 0, 2); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    lucide.createIcons();
</script>
</body>
</html>