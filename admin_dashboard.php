<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

// Get the current admin's updated info from Session
$current_name = $_SESSION['full_name'] ?? 'Leon S. Kennedy';
$current_pic = !empty($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : 'images/admin_default.png';

// MODIFIED: Added 'role' to the SELECT query to display it in the table
$stmt = $pdo->query("SELECT id, full_name, email, status, role FROM members WHERE email != 'leon@voyageblue.com' ORDER BY id DESC");
$users = $stmt->fetchAll();

// Fetch scheduled events to display in the new table
$eventListStmt = $pdo->query("SELECT id, title, event_date, event_description FROM admin_events ORDER BY event_date ASC");
$admin_events = $eventListStmt->fetchAll();

// Get the count of pending users specifically
$pendingStmt = $pdo->query("SELECT COUNT(*) FROM members WHERE status = 'pending' AND email != 'leon@voyageblue.com'");
$pendingCount = $pendingStmt->fetchColumn();

try {
    $orderStmt = $pdo->query("SELECT * FROM orders ORDER BY order_date DESC LIMIT 10");
    $orders = $orderStmt->fetchAll();
} catch (PDOException $e) {
    $orders = []; 
}
// 1. Calculate Total Revenue (All time)
$totalRevStmt = $pdo->query("SELECT SUM(amount) FROM orders");
$totalRevenue = $totalRevStmt->fetchColumn() ?: 0;

// 2. Calculate Revenue for Today only
$todayRevStmt = $pdo->query("SELECT SUM(amount) FROM orders WHERE DATE(order_date) = CURDATE()");
$todayRevenue = $todayRevStmt->fetchColumn() ?: 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Command | Voyage Blue</title>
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
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 40px; }
        .welcome-text h1 { font-size: 1.8rem; font-weight: 800; color: var(--dark-bg); }

        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(240px, 1fr)); gap: 24px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 24px; border-radius: 20px; border: 1px solid #f1f5f9; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .stat-card h3 { color: #64748b; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 1px; }
        .stat-card p { margin-top: 10px; font-size: 2.2rem; font-weight: 800; }

        .section-card { background: white; border-radius: 24px; padding: 30px; border: 1px solid #f1f5f9; }
        .custom-table { width: 100%; border-collapse: collapse; }
        .custom-table th { text-align: left; padding: 16px; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; }
        .custom-table td { padding: 20px 16px; border-bottom: 1px solid #f8fafc; font-size: 0.95rem; }

        .badge { padding: 6px 12px; border-radius: 8px; font-size: 0.7rem; font-weight: 700; text-transform: capitalize; }
        .status-pending { background: #fffbeb; color: #b45309; }
        .status-active { background: #f0fdf4; color: #15803d; }
        .status-staff { background: #eff6ff; color: #1d4ed8; }

        .btn-logout { background: #fee2e2; color: #ef4444; padding: 10px 18px; border-radius: 10px; text-decoration: none; font-weight: 700; font-size: 0.85rem; }

        .role-select {
            padding: 6px;
            border-radius: 8px;
            border: 1px solid #e2e8f0;
            font-family: inherit;
            font-size: 0.8rem;
            color: #475569;
        }

        .btn-submit {
            background: var(--primary);
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 10px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }
        .btn-submit:hover { background: var(--primary-dark); }
        
        .announcement-form input, .announcement-form textarea {
            width: 100%; padding: 12px; border: 1px solid #ddd; border-radius: 10px; font-family: inherit; margin-bottom: 10px;
        }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="index.php" class="logo">Voyage Blue</a>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#exhibits">Exhibits</a></li>
        <li><a href="ticket.php">Tickets</a></li>
        <li><a href="index.php#about">About</a></li>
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
        <a href="admin_dashboard.php" class="nav-item active"><i data-lucide="users"></i> User Management</a>
        <a href="ticket_orders.php" class="nav-item"><i data-lucide="ticket"></i> Ticket Orders</a>
        <a href="animal_logs.php" class="nav-item"><i data-lucide="waves"></i> Animal Logs</a>
        <a href="reports.php" class="nav-item"><i data-lucide="bar-chart-3"></i> Reports</a>
    </div>
    <a href="admin_settings.php" class="nav-item" style="margin-top: auto;"><i data-lucide="settings"></i> Settings</a>
</div>

<div class="main-content">
    <?php if(isset($_GET['event_added'])): ?>
        <div id="success-alert" style="color: #15803d; background: #f0fdf4; padding: 15px; border-radius: 12px; margin-bottom: 30px; border: 1px solid #dcfce7; font-weight: 600; display: flex; align-items: center; gap: 10px;">
            <i data-lucide="check-circle" style="width: 20px;"></i>
            Event successfully scheduled and added to calendars!
        </div>
    <?php endif; ?>
    
    <?php if(isset($_GET['announcement_success'])): ?>
        <div id="success-alert" style="color: #15803d; background: #f0fdf4; padding: 15px; border-radius: 12px; margin-bottom: 30px; border: 1px solid #dcfce7; font-weight: 600; display: flex; align-items: center; gap: 10px;">
            <i data-lucide="megaphone" style="width: 20px;"></i>
            Announcement posted successfully!
        </div>
    <?php endif; ?>

    <div class="header">
        <div class="welcome-text">
            <h1>Command Center</h1>
            <p style="color: #64748b; margin: 5px 0 0;">
                Welcome back, <span style="color: var(--primary); font-weight: 700;"><?php echo htmlspecialchars($current_name); ?></span>
            </p>
        </div>
        <div class="profile-area">
            <a href="logout.php" class="btn-logout">
                <i data-lucide="log-out" style="width: 16px; vertical-align: middle; margin-right: 5px;"></i> 
                Sign Out
            </a>
        </div>
    </div>

    <div class="stats-grid">
        <div class="stat-card">
            <h3>Registered Members</h3>
            <p><?php echo count($users); ?></p>
        </div>
        <div class="stat-card">
            <h3>Pending Approvals</h3>
            <p><?php echo str_pad($pendingCount, 2, '0', STR_PAD_LEFT); ?></p>
        </div>
        <div class="stat-card">
            <h3>Revenue (Today)</h3>
            <p>₱<?php echo number_format($todayRevenue, 2); ?></p>
        </div>
        <div class="stat-card">
            <h3>Total Earnings</h3>
            <p style="color: var(--primary);">₱<?php echo number_format($totalRevenue, 2); ?></p>
        </div>
    </div>

    <div class="section-card" style="margin-top: 24px; border-left: 5px solid var(--primary);">
        <h2 style="display: flex; align-items: center; gap: 10px;"><i data-lucide="megaphone" style="color: var(--primary);"></i> Post Global Announcement</h2>
        <form action="add_announcement.php" method="POST" class="announcement-form" style="margin-top: 20px;">
            <input type="text" name="title" placeholder="Announcement Title (e.g., Holiday Park Hours)" required>
            <textarea name="message" rows="3" placeholder="Write your message to all visitors here..." required></textarea>
            <div style="display: flex; justify-content: flex-end;">
                <button type="submit" class="btn-submit">Broadcast Message</button>
            </div>
        </form>
    </div>

    <div class="section-card" style="margin-top: 24px;">
        <h2>Schedule Park Event</h2>
        <form action="add_event.php" method="POST" style="display: flex; gap: 15px; align-items: flex-end; margin-top: 15px;">
            <div style="flex: 1;">
                <label style="font-size: 0.8rem; color: #64748b;">Event Title</label>
                <input type="text" name="event_title" placeholder="e.g. Shark Feeding" required 
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <div style="flex: 1;">
                <label style="font-size: 0.8rem; color: #64748b;">Date</label>
                <input type="date" name="event_date" required 
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <div style="flex: 2;">
                <label style="font-size: 0.8rem; color: #64748b;">Description</label>
                <input type="text" name="event_description" placeholder="Brief details..." 
                       style="width: 100%; padding: 10px; border: 1px solid #ddd; border-radius: 8px;">
            </div>
            <button type="submit" class="btn-submit">
                Add Event
            </button>
        </form>
    </div>

    <div class="section-card" style="margin-top: 30px;">
        <h2 style="margin-bottom: 20px; font-size: 1.2rem;">Scheduled Events</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Event Title</th>
                    <th>Description</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($admin_events)): ?>
                    <tr><td colspan="3" style="text-align: center; color: #94a3b8;">No events scheduled.</td></tr>
                <?php else: ?>
                    <?php foreach ($admin_events as $event): ?>
                    <tr>
                        <td style="font-weight: 700; color: var(--primary);">
                            <?php echo date('M d, Y', strtotime($event['event_date'])); ?>
                        </td>
                        <td><strong><?php echo htmlspecialchars($event['title']); ?></strong></td>
                        <td style="color: #64748b;"><?php echo htmlspecialchars($event['event_description']); ?></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="section-card" style="margin-top: 30px;">
        <h2 style="margin-bottom: 20px; font-size: 1.2rem;">User Management</h2>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Member</th>
                    <th>Role</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($users as $user): ?>
                <tr>
                    <td>
                        <strong><?php echo htmlspecialchars($user['full_name']); ?></strong><br>
                        <small><?php echo htmlspecialchars($user['email']); ?></small>
                    </td>
                    <td>
                        <span class="badge" style="background: #f1f5f9; color: #475569;"><?php echo htmlspecialchars($user['role'] ?? 'customer'); ?></span>
                    </td>
                    <td><span class="badge status-<?php echo $user['status']; ?>"><?php echo $user['status']; ?></span></td>
                    <td>
                        <?php if ($user['status'] === 'pending'): ?>
                            <form action="update_status.php" method="GET" style="display: flex; gap: 8px; align-items: center;">
                                <input type="hidden" name="id" value="<?php echo $user['id']; ?>">
                                <input type="hidden" name="new_status" value="active">
                                <select name="role" class="role-select">
                                    <option value="customer">Customer</option>
                                    <option value="staff">Staff</option>
                                </select>
                                <button type="submit" style="background: none; border: none; color: var(--primary); font-weight: 700; cursor: pointer; font-size: 0.85rem;">
                                    Approve
                                </button>
                            </form>
                        <?php else: ?>
                            <span style="color: #94a3b8; font-size: 0.85rem;">No actions</span>
                        <?php endif; ?>
                    </td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>
    lucide.createIcons();

    // Auto-hide success alert after 4 seconds
    const alerts = document.querySelectorAll('#success-alert');
    alerts.forEach(alert => {
        setTimeout(() => {
            alert.style.transition = "opacity 0.5s ease";
            alert.style.opacity = "0";
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });
</script>
</body>
</html>