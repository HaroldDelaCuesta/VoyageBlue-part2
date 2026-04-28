<?php
session_start();
require 'db_config.php';

// Authentication Check: Ensure only 'staff' or 'admin' can enter
if (!isset($_SESSION['user_id']) || ($_SESSION['role'] !== 'staff' && $_SESSION['role'] !== 'admin')) {
    header("Location: login.php");
    exit();
}

$current_name = $_SESSION['full_name'] ?? 'Staff Member';
$current_pic = !empty($_SESSION['profile_pic']) ? $_SESSION['profile_pic'] : 'images/admin_default.png';

// Fetch Animals for the Registry Table
$animalStmt = $pdo->query("SELECT * FROM animals ORDER BY added_at DESC");
$animals = $animalStmt->fetchAll();

// Fetch Feedbacks & Ratings
$feedbackStmt = $pdo->query("SELECT * FROM feedbacks ORDER BY created_at DESC");
$feedbacks = $feedbackStmt->fetchAll();

// Calculate Average Rating for Reports
$avgRatingStmt = $pdo->query("SELECT AVG(rating) FROM feedbacks");
$averageRating = round($avgRatingStmt->fetchColumn(), 1) ?: 0;
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Staff Portal | Voyage Blue</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #0ea5e9;
            --dark-bg: #0f172a;
            --sidebar-width: 280px;
            --nav-height: 70px;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: #f8fafc; display: flex; padding-top: var(--nav-height); }

        /* Navigation & Sidebar */
        .top-nav {
            position: fixed; top: 0; left: 0; right: 0; height: var(--nav-height); 
            background: white; display: flex; justify-content: space-between; 
            align-items: center; padding: 0 5%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); z-index: 1100;
        }
        .sidebar { 
            width: var(--sidebar-width); background: var(--dark-bg); color: white; 
            height: calc(100vh - var(--nav-height)); padding: 40px 24px; position: fixed; 
            top: var(--nav-height); left: 0; display: flex; flex-direction: column; 
        }
        .nav-item { 
            padding: 14px 16px; border-radius: 12px; margin-bottom: 8px; cursor: pointer; 
            display: flex; align-items: center; gap: 12px; transition: 0.2s; 
            color: #94a3b8; text-decoration: none; font-weight: 500;
        }
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.05); color: white; }
        .nav-item.active { background: var(--primary); }

        /* Content Areas */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px 60px; }
        .section-card { background: white; border-radius: 24px; padding: 30px; border: 1px solid #f1f5f9; margin-bottom: 30px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 20px; border-radius: 15px; border: 1px solid #f1f5f9; text-align: center; }

        .custom-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .custom-table th { text-align: left; padding: 12px; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; }
        .custom-table td { padding: 15px 12px; border-bottom: 1px solid #f8fafc; font-size: 0.9rem; }

        .form-grid { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; margin-top: 15px; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; margin-top: 5px; }
        .btn-submit { background: var(--primary); color: white; padding: 12px 24px; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; margin-top: 20px; }
        
        .animal-img-preview { width: 50px; height: 50px; border-radius: 8px; object-fit: cover; }
        .rating-star { color: #f59e0b; fill: #f59e0b; width: 14px; }
    </style>
</head>
<body>

<nav class="top-nav">
    <div style="font-size: 1.5rem; font-weight: 800; color: var(--primary);">Voyage Blue <span style="color: #64748b; font-weight: 400; font-size: 0.9rem;">| Staff</span></div>
    <div style="display: flex; align-items: center; gap: 15px;">
        <div style="text-align: right;">
            <div style="font-size: 0.85rem; font-weight: 700;"><?php echo htmlspecialchars($current_name); ?></div>
            <div style="font-size: 0.7rem; color: var(--primary); font-weight: 800; text-transform: uppercase;">Park Staff</div>
        </div>
        <img src="<?php echo $current_pic; ?>" style="width: 38px; height: 38px; border-radius: 50%; border: 2px solid #f1f5f9;">
    </div>
</nav>

<div class="sidebar">
    <a href="#animals" class="nav-item active"><i data-lucide="info"></i> Animal Registry</a>
    <a href="exhibits.php" class="nav-item"><i data-lucide="message-square"></i> View Exhibits</a>
    <a href="logout.php" class="nav-item" style="margin-top: auto; color: #ef4444;"><i data-lucide="log-out"></i> Sign Out</a>
</div>

<div class="main-content">
    <?php if(isset($_GET['success'])): ?>
        <div style="background: #f0fdf4; color: #15803d; padding: 15px; border-radius: 12px; margin-bottom: 25px; border: 1px solid #dcfce7; font-weight: 600;">
            Action completed successfully!
        </div>
    <?php endif; ?>

    <section id="reports">
        <div class="stats-grid">
            <div class="stat-card">
                <h3 style="font-size: 0.7rem; color: #64748b; text-transform: uppercase;">Average Rating</h3>
                <p style="font-size: 2rem; font-weight: 800; color: var(--primary);"><?php echo $averageRating; ?> / 5</p>
            </div>
            <div class="stat-card">
                <h3 style="font-size: 0.7rem; color: #64748b; text-transform: uppercase;">Total Feedbacks</h3>
                <p style="font-size: 2rem; font-weight: 800;"><?php echo count($feedbacks); ?></p>
            </div>
            <div class="stat-card">
                <h3 style="font-size: 0.7rem; color: #64748b; text-transform: uppercase;">Registered Animals</h3>
                <p style="font-size: 2rem; font-weight: 800;"><?php echo count($animals); ?></p>
            </div>
        </div>
    </section>

    <section id="animals">
        <div class="section-card">
            <h2>Register New Animal Resident</h2>
            <form action="process_animal.php" method="POST" enctype="multipart/form-data">
                <div class="form-grid">
                    <div>
                        <label>Common Name</label>
                        <input type="text" name="species" placeholder="e.g. Great White Shark" required>
                    </div>
                    <div>
                        <label>Exhibit Zone</label>
                        <select name="exhibit_name">
                            <option value="Shark Watch">Shark Watch</option>
                            <option value="Tropical Reef">Tropical Reef</option>
                            <option value="Deep Sea">Deep Sea</option>
                        </select>
                    </div>
                </div>
                <div style="margin-top: 15px;">
                    <label>Description</label>
                    <textarea name="description" rows="3" placeholder="Scientific details and behavior..."></textarea>
                </div>
                <div style="margin-top: 15px;">
                    <label>Display Image</label>
                    <input type="file" name="animal_image" accept="image/*" required>
                </div>
                <button type="submit" class="btn-submit">Add to Registry</button>
            </form>
        </div>
    </section>

    <section id="feedback">
        <div class="section-card">
            <h2>Guest Feedback & Ratings</h2>
            <table class="custom-table">
                <thead>
                    <tr>
                        <th>Date</th>
                        <th>Guest</th>
                        <th>Rating</th>
                        <th>Comment</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach($feedbacks as $f): ?>
                    <tr>
                        <td style="color: #64748b; font-size: 0.8rem;"><?php echo date('M d, Y', strtotime($f['created_at'])); ?></td>
                        <td><strong><?php echo htmlspecialchars($f['guest_name']); ?></strong></td>
                        <td>
                            <?php for($i=0; $i<$f['rating']; $i++) echo '<i data-lucide="star" class="rating-star"></i>'; ?>
                        </td>
                        <td style="font-style: italic; color: #475569;">"<?php echo htmlspecialchars($f['comment']); ?>"</td>
                    </tr>
                    <?php endforeach; ?>
                </tbody>
            </table>
        </div>
    </section>
</div>

<script>lucide.createIcons();</script>
</body>
</html>