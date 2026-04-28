<?php
session_start();
require 'db_config.php';

// Check if current user is an admin to show CRUD buttons
$is_admin = (isset($_SESSION['user_id']) && isset($_SESSION['role']) && $_SESSION['role'] === 'admin');

// Fetch all announcements from the database
try {
    $stmt = $pdo->query("SELECT * FROM announcements ORDER BY created_at DESC");
    $announcements = $stmt->fetchAll();
} catch (PDOException $e) {
    $announcements = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Park Announcements | Voyage Blue</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary-blue: #0077C0;
            --sky-blue: #0ea5e9; /* New Sky Blue Variable */
            --dark-blue: #002D50;
            --accent-gold: #FFD700;
            --text-gray: #4A4A4A;
            --white: #ffffff;
            --danger: #ef4444;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; color: white; line-height: 1.6; background: #000; }

        /* Fixed Video Background */
        .video-bg-container { position: fixed; top: 0; left: 0; width: 100%; height: 100%; z-index: -2; overflow: hidden; }
        #bg-video { min-width: 100%; min-height: 100%; width: auto; height: auto; position: absolute; top: 50%; left: 50%; transform: translate(-50%, -50%); object-fit: cover; }
        .video-overlay { position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: linear-gradient(180deg, rgba(0,0,0,0.6) 0%, rgba(0,20,40,0.4) 50%, rgba(0,0,0,0.6) 100%); z-index: -1; }

        /* White Header */
        nav { display: flex; justify-content: space-between; align-items: center; padding: 20px 8%; background: var(--white); position: sticky; top: 0; z-index: 100; box-shadow: 0 2px 15px rgba(0,0,0,0.1); }
        .logo { font-weight: 700; color: var(--primary-blue); font-size: 1.2rem; text-decoration: none; }
        .nav-links a { text-decoration: none; color: var(--text-gray); margin-left: 20px; font-weight: 500; font-size: 0.9rem; }
        .nav-links a.btn-tickets { color: var(--primary-blue); border: 2px solid var(--primary-blue); padding: 8px 18px; border-radius: 5px; }

        /* Content Area */
        .main-wrapper { padding: 80px 8%; text-align: center; min-height: 60vh; }
        .main-wrapper h1 { font-size: 3rem; font-weight: 800; margin-bottom: 10px; color: white; text-shadow: 0 2px 10px rgba(0,0,0,0.3); }
        .main-wrapper p.lead { font-size: 1.1rem; opacity: 0.9; margin-bottom: 50px; color: white; }

        /* Solid White Cards */
        .announcement-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 30px; max-width: 1300px; margin: 0 auto; }
        .card { 
            background: var(--white); /* Changed to solid white */
            border-radius: 20px; 
            padding: 30px; 
            text-align: left; 
            transition: 0.3s; 
            position: relative; 
            box-shadow: 0 10px 25px rgba(0,0,0,0.2); /* Stronger shadow for depth */
            border: 1px solid #e2e8f0;
        }
        .card:hover { transform: translateY(-8px); box-shadow: 0 15px 35px rgba(0,0,0,0.3); }

        .tag { display: inline-block; padding: 4px 12px; border-radius: 50px; font-size: 0.7rem; font-weight: 700; text-transform: uppercase; margin-bottom: 15px; background: var(--dark-blue); color: var(--white); }
        
        /* Title: Sky Blue */
        .card h3 { margin-bottom: 10px; color: var(--sky-blue); font-size: 1.4rem; font-weight: 700; }
        
        /* Description: Black */
        .card p { font-size: 0.95rem; color: #000000; margin-bottom: 15px; line-height: 1.7; font-weight: 400; }
        
        .card .date { font-size: 0.75rem; color: #64748b; font-weight: 600; }

        /* Admin CRUD Actions */
        .admin-actions { margin-top: 20px; display: flex; gap: 10px; border-top: 1px solid #f1f5f9; padding-top: 15px; }
        .btn-delete { color: var(--danger); text-decoration: none; font-size: 0.8rem; font-weight: 700; display: flex; align-items: center; gap: 5px; }
        .btn-delete:hover { opacity: 0.8; }

        /* White Footer */
        footer { background: var(--white); color: var(--text-gray); padding: 60px 8% 30px; border-top: 1px solid #eee; margin-top: 80px; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 40px; }
        .footer-logo { font-weight: 700; color: var(--primary-blue); font-size: 1.2rem; }
    </style>
</head>
<body>

<div class="video-bg-container">
    <video autoplay muted loop playsinline id="bg-video">
        <source src="assets/ses.mp4" type="video/mp4">
    </video>
    <div class="video-overlay"></div>
</div>

<nav>
    <a href="index.php" class="logo">Voyage Blue</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="ticket.php" class="btn-tickets">Book Tickets</a>
        <?php if($is_admin): ?>
            <a href="admin_dashboard.php" style="color: var(--primary-blue); font-weight: 700;">Dashboard</a>
        <?php endif; ?>
    </div>
</nav>

<div class="main-wrapper">
    <h1>Park Announcements</h1>
    <p class="lead">Stay updated with everything happening at the park.</p>

    <div class="announcement-grid">
        <?php if (empty($announcements)): ?>
            <div class="card" style="grid-column: 1/-1; text-align: center;">
                <p style="color: #64748b;">No announcements at this time. Check back later!</p>
            </div>
        <?php else: ?>
            <?php foreach ($announcements as $row): ?>
                <div class="card">
                    <span class="tag">Official Update</span>
                    <h3><?php echo htmlspecialchars($row['title']); ?></h3>
                    <p><?php echo nl2br(htmlspecialchars($row['message'])); ?></p>
                    <div class="date">Posted on <?php echo date('M d, Y', strtotime($row['created_at'])); ?></div>

                    <?php if ($is_admin): ?>
                        <div class="admin-actions">
                            <a href="delete_announcement.php?id=<?php echo $row['id']; ?>" class="btn-delete" onclick="return confirm('Are you sure you want to delete this announcement?')">
                                <i data-lucide="trash-2" style="width:14px;"></i> Delete Announcement
                            </a>
                        </div>
                    <?php endif; ?>
                </div>
            <?php endforeach; ?>
        <?php endif; ?>
    </div>
</div>

<footer>
    <div class="footer-grid">
        <div>
            <div class="footer-logo">Voyage Blue</div>
            <p style="margin-top:15px; font-size: 0.85rem;">Connecting people to the wonder of the ocean through immersive experiences and conservation efforts.</p>
        </div>
        <div>
            <h4 style="margin-bottom: 20px; color: var(--dark-blue);">Visit</h4>
            <p style="font-size: 0.85rem; margin-bottom: 8px;">Hours & Location</p>
            <p style="font-size: 0.85rem; margin-bottom: 8px;">Guest Policy</p>
        </div>
        <div>
            <h4 style="margin-bottom: 20px; color: var(--dark-blue);">Support</h4>
            <p style="font-size: 0.85rem; margin-bottom: 8px;">Membership</p>
            <p style="font-size: 0.85rem; margin-bottom: 8px;">Donations</p>
        </div>
        <div>
            <h4 style="margin-bottom: 20px; color: var(--dark-blue);">Contact</h4>
            <p style="font-size: 0.85rem;">walli@voyageblue.com</p>
        </div>
    </div>
    <p style="text-align:center; margin-top:40px; padding-top:20px; border-top:1px solid #eee; font-size: 0.8rem; color: #999;">
        © 2026 Voyage Blue Amusement Park. All rights reserved.
    </p>
</footer>

<script>lucide.createIcons();</script>
</body>
</html>