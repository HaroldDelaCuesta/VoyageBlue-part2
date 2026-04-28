<?php
session_start();
require 'db_config.php';

// Authentication Check
if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Admin Info from Session
$current_name = $_SESSION['full_name'] ?? 'Leon S. Kennedy';
$current_pic = !empty($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : 'images/admin_default.png';

// --- SALES ANALYTICS LOGIC ---
try {
    // Daily Sales (Today)
    $dailyStmt = $pdo->query("SELECT SUM(amount) FROM orders WHERE DATE(order_date) = CURDATE()");
    $dailySales = $dailyStmt->fetchColumn() ?: 0;

    // Weekly Sales (Last 7 Days)
    $weeklyStmt = $pdo->query("SELECT SUM(amount) FROM orders WHERE order_date >= DATE_SUB(CURDATE(), INTERVAL 7 DAY)");
    $weeklySales = $weeklyStmt->fetchColumn() ?: 0;

    // Monthly Sales (Current Month)
    $monthlyStmt = $pdo->query("SELECT SUM(amount) FROM orders WHERE MONTH(order_date) = MONTH(CURDATE()) AND YEAR(order_date) = YEAR(CURDATE())");
    $monthlySales = $monthlyStmt->fetchColumn() ?: 0;

    // Fetch daily totals for the calendar
    $calendarStmt = $pdo->query("
        SELECT DATE(order_date) as sale_date, SUM(amount) as daily_total 
        FROM orders 
        WHERE MONTH(order_date) = MONTH(CURDATE()) AND YEAR(order_date) = YEAR(CURDATE())
        GROUP BY DATE(order_date)
    ");
    $calendarData = $calendarStmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    $dailySales = $weeklySales = $monthlySales = 0;
    $calendarData = [];
}

// Fetch Rating Analytics
try {
    $analyticsStmt = $pdo->query("
        SELECT exhibit_name, 
               ROUND(AVG(rating), 1) as avg_rating, 
               COUNT(*) as total_reviews 
        FROM exhibit_reviews 
        GROUP BY exhibit_name 
        ORDER BY avg_rating DESC
    ");
    $analytics = $analyticsStmt->fetchAll();

    $feedbackStmt = $pdo->query("
        SELECT r.*, m.full_name, m.email 
        FROM exhibit_reviews r 
        JOIN members m ON r.user_id = m.id 
        ORDER BY r.created_at DESC
    ");
    $feedbacks = $feedbackStmt->fetchAll();
} catch (PDOException $e) {
    $analytics = [];
    $feedbacks = [];
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics | Voyage Blue</title>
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
            --warning: #f59e0b;
            --success: #10b981;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; display: flex; min-height: 100vh; padding-top: var(--nav-height); }
        .top-nav { position: fixed; top: 0; left: 0; right: 0; height: var(--nav-height); background: white; display: flex; justify-content: space-between; align-items: center; padding: 0 5%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); z-index: 1100; }
        .top-nav .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); text-decoration: none; }
        .nav-profile { display: flex; align-items: center; gap: 15px; }
        .nav-profile-img { width: 38px; height: 38px; border-radius: 50%; overflow: hidden; border: 2px solid #f1f5f9; }
        .nav-profile-img img { width: 100%; height: 100%; object-fit: cover; }
        
        .sidebar { width: var(--sidebar-width); background: var(--dark-bg); color: white; height: calc(100vh - var(--nav-height)); padding: 40px 24px; position: fixed; top: var(--nav-height); left: 0; display: flex; flex-direction: column; z-index: 1000; }
        .nav-item { padding: 14px 16px; border-radius: 12px; margin-bottom: 8px; cursor: pointer; display: flex; align-items: center; gap: 12px; transition: all 0.2s ease; color: #94a3b8; text-decoration: none; font-weight: 500; }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.05); color: white; }
        .nav-item.active { background: var(--primary); }
        
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px 60px; }
        .section-card { background: white; border-radius: 24px; padding: 30px; border: 1px solid #f1f5f9; margin-bottom: 30px; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        
        .revenue-card { background: #f0fdf4; border: 1px solid #dcfce7; padding: 20px; border-radius: 15px; }
        .revenue-card h4 { font-size: 0.75rem; color: #166534; text-transform: uppercase; margin-bottom: 8px; letter-spacing: 0.025em; }
        .revenue-card .amount { font-size: 1.5rem; font-weight: 800; color: #14532d; }

        .rating-card { background: #fffbeb; border: 1px solid #fef3c7; padding: 20px; border-radius: 15px; text-align: center; }
        .rating-card h4 { font-size: 0.8rem; color: #b45309; text-transform: uppercase; margin-bottom: 10px; }
        .rating-card .score { font-size: 1.8rem; font-weight: 800; color: #92400e; }

        /* Calendar Styles */
        .calendar-section { background: white; border-radius: 24px; padding: 30px; border: 1px solid #f1f5f9; margin-bottom: 30px; }
        .calendar-grid { display: grid; grid-template-columns: repeat(7, 1fr); gap: 8px; margin-top: 20px; }
        .day-label { text-align: center; font-size: 0.75rem; font-weight: 700; color: #94a3b8; padding-bottom: 10px; }
        .calendar-day { 
            aspect-ratio: 1 / 1; background: #f8fafc; border: 1px solid #f1f5f9; 
            border-radius: 12px; padding: 8px; display: flex; flex-direction: column; 
            justify-content: space-between; position: relative; transition: 0.2s;
        }
        .calendar-day.active-day:hover { border-color: var(--primary); transform: translateY(-2px); }
        .day-num { font-weight: 700; font-size: 0.85rem; color: #64748b; }
        .day-total { 
            background: var(--success); color: white; font-size: 0.65rem; 
            font-weight: 700; padding: 2px 4px; border-radius: 4px; text-align: center;
        }
        .today-circle { border: 2px solid var(--primary) !important; background: white; }

        .custom-table { width: 100%; border-collapse: collapse; }
        .custom-table th { text-align: left; padding: 16px; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; }
        .custom-table td { padding: 20px 16px; border-bottom: 1px solid #f8fafc; font-size: 0.9rem; vertical-align: top; }
        .star-rating { color: var(--warning); display: flex; align-items: center; gap: 2px; }
        .user-info { display: flex; flex-direction: column; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="index.php" class="logo">Voyage Blue</a>
    <div class="nav-profile">
        <div class="nav-profile-text" style="text-align: right;">
            <div style="font-size: 0.85rem; font-weight: 700;"><?php echo htmlspecialchars($current_name); ?></div>
            <div style="font-size: 0.7rem; color: var(--primary); font-weight: 800;">System Administrator</div>
        </div>
        <div class="nav-profile-img"><img src="<?php echo $current_pic; ?>"></div>
    </div>
</nav>

<div class="sidebar">
    <a href="admin_dashboard.php" class="nav-item"><i data-lucide="users"></i> User Management</a>
    <a href="ticket_orders.php" class="nav-item"><i data-lucide="ticket"></i> Ticket Orders</a>
    <a href="animal_logs.php" class="nav-item"><i data-lucide="waves"></i> Animal Logs</a>
    <a href="reports.php" class="nav-item active"><i data-lucide="bar-chart-3"></i> Reports</a>
    <a href="admin_settings.php" class="nav-item" style="margin-top: auto;"><i data-lucide="settings"></i> Settings</a>
</div>

<div class="main-content">
    <div class="header" style="margin-bottom: 40px;">
        <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--dark-bg);">Business Performance Reports</h1>
        <p style="color: #64748b;">Detailed breakdown of revenue and feedback trends.</p>
    </div>

    <h3 style="font-size: 1rem; margin-bottom: 15px; color: var(--dark-bg);">Revenue Overview</h3>
    <div class="stats-grid">
        <div class="revenue-card">
            <h4>Daily Revenue</h4>
            <div class="amount">₱<?php echo number_format($dailySales, 2); ?></div>
        </div>
        <div class="revenue-card">
            <h4>Weekly Revenue</h4>
            <div class="amount">₱<?php echo number_format($weeklySales, 2); ?></div>
        </div>
        <div class="revenue-card">
            <h4>Monthly Revenue</h4>
            <div class="amount">₱<?php echo number_format($monthlySales, 2); ?></div>
        </div>
    </div>

    <div class="calendar-section">
        <h3 style="font-size: 1rem; color: var(--dark-bg);"><?php echo date('F Y'); ?> Sales Tracker</h3>
        <div class="calendar-grid">
            <div class="day-label">SUN</div><div class="day-label">MON</div><div class="day-label">TUE</div>
            <div class="day-label">WED</div><div class="day-label">THU</div><div class="day-label">FRI</div>
            <div class="day-label">SAT</div>

            <?php
            $daysInMonth = date('t');
            $firstDay = date('w', strtotime(date('Y-m-01')));
            $today = date('j');

            // Fill leading empty days
            for ($i = 0; $i < $firstDay; $i++) {
                echo '<div class="calendar-day" style="background: transparent; border: none;"></div>';
            }

            // Render actual days
            for ($day = 1; $day <= $daysInMonth; $day++) {
                $dateKey = date('Y-m-') . str_pad($day, 2, '0', STR_PAD_LEFT);
                $dayTotal = $calendarData[$dateKey] ?? 0;
                $todayClass = ($day == $today) ? 'today-circle' : '';
                
                echo "<div class='calendar-day active-day $todayClass'>";
                echo "<span class='day-num'>$day</span>";
                if ($dayTotal > 0) {
                    echo "<div class='day-total'>₱" . number_format($dayTotal, 0) . "</div>";
                }
                echo "</div>";
            }
            ?>
        </div>
    </div>

    <h3 style="font-size: 1rem; margin-bottom: 15px; color: var(--dark-bg);">Exhibit Performance</h3>
    <div class="stats-grid">
        <?php foreach ($analytics as $stat): ?>
        <div class="rating-card">
            <h4><?php echo htmlspecialchars($stat['exhibit_name']); ?></h4>
            <div class="score"><?php echo $stat['avg_rating']; ?> / 5</div>
            <p style="font-size: 0.7rem; color: #b45309;"><?php echo $stat['total_reviews']; ?> Total Reviews</p>
        </div>
        <?php endforeach; ?>
    </div>

    <div class="section-card">
        <h2 style="margin-bottom: 20px; font-size: 1.2rem;">Visitor Feedback Log</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Visitor</th>
                    <th>Exhibit</th>
                    <th>Rating</th>
                    <th>Comment</th>
                    <th>Date</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($feedbacks)): ?>
                    <tr><td colspan="5" style="text-align: center; color: #94a3b8; padding: 40px;">No feedback records found.</td></tr>
                <?php else: ?>
                    <?php foreach ($feedbacks as $row): ?>
                    <tr>
                        <td class="user-info">
                            <strong><?php echo htmlspecialchars($row['full_name']); ?></strong>
                            <small><?php echo htmlspecialchars($row['email']); ?></small>
                        </td>
                        <td><span style="font-weight: 600;"><?php echo htmlspecialchars($row['exhibit_name']); ?></span></td>
                        <td>
                            <div class="star-rating">
                                <i data-lucide="star" style="width: 14px; fill: currentColor;"></i>
                                <span style="font-weight: 700;"><?php echo $row['rating']; ?></span>
                            </div>
                        </td>
                        <td style="max-width: 300px; color: #475569; font-style: italic;">
                            "<?php echo htmlspecialchars($row['comment']); ?>"
                        </td>
                        <td style="color: #94a3b8; font-size: 0.8rem;">
                            <?php echo date('M d, Y', strtotime($row['created_at'])); ?>
                        </td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>
</div>

<script>lucide.createIcons();</script>
</body>
</html>