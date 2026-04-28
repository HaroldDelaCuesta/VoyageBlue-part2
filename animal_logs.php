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

// Handle Animal Addition
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_animal'])) {
    $species = $_POST['species'];
    $exhibit_name = $_POST['exhibit_name'];
    $description = $_POST['description'];
    
    // Image Upload Logic
    $target_dir = "uploads/exhibits/";
    if (!file_exists($target_dir)) {
        mkdir($target_dir, 0777, true);
    }
    
    $image_name = time() . '_' . basename($_FILES["animal_image"]["name"]);
    $target_file = $target_dir . $image_name;

    if (move_uploaded_file($_FILES["animal_image"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO animals (species, exhibit_name, description, image_path) VALUES (?, ?, ?, ?)");
        $stmt->execute([$species, $exhibit_name, $description, $target_file]);
        header("Location: animal_logs.php?success=1");
        exit();
    }
}

// Fetch Exhibit Summary (Count species per exhibit)
$exhibitStmt = $pdo->query("SELECT exhibit_name, COUNT(*) as species_count FROM animals GROUP BY exhibit_name ORDER BY exhibit_name ASC");
$exhibits = $exhibitStmt->fetchAll();

// Fetch all animals for the log
$stmt = $pdo->query("SELECT * FROM animals ORDER BY added_at DESC");
$animals = $stmt->fetchAll();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Animal Logs | Voyage Blue</title>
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

        /* --- Navigation & Sidebar --- */
        .top-nav {
            position: fixed; top: 0; left: 0; right: 0;
            height: var(--nav-height); background: white;
            display: flex; justify-content: space-between; align-items: center;
            padding: 0 5%; box-shadow: 0 2px 10px rgba(0,0,0,0.05); z-index: 1100;
        }
        .top-nav .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); text-decoration: none; }
        .top-nav ul { display: flex; list-style: none; gap: 30px; }
        .top-nav ul li a { text-decoration: none; color: #64748b; font-weight: 600; font-size: 0.9rem; }
        .nav-profile { display: flex; align-items: center; gap: 15px; }
        .nav-profile-img { width: 38px; height: 38px; border-radius: 50%; overflow: hidden; border: 2px solid #f1f5f9; }
        .nav-profile-img img { width: 100%; height: 100%; object-fit: cover; }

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
        .nav-item:hover, .nav-item.active { background: rgba(255,255,255,0.05); color: white; }
        .nav-item.active { background: var(--primary); }

        /* --- Main Content --- */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px 60px; }
        .section-card { background: white; border-radius: 24px; padding: 30px; border: 1px solid #f1f5f9; margin-bottom: 30px; }
        
        /* --- Forms & Tables --- */
        .form-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; }
        .form-group { margin-bottom: 15px; }
        .form-group label { display: block; font-size: 0.8rem; color: #64748b; margin-bottom: 8px; font-weight: 600; }
        .form-group input, .form-group textarea { 
            width: 100%; padding: 12px; border-radius: 10px; border: 1px solid #e2e8f0; font-family: inherit;
        }

        .custom-table { width: 100%; border-collapse: collapse; margin-top: 20px; }
        .custom-table th { text-align: left; padding: 16px; color: #94a3b8; font-size: 0.75rem; text-transform: uppercase; border-bottom: 1px solid #f1f5f9; }
        .custom-table td { padding: 16px; border-bottom: 1px solid #f8fafc; vertical-align: middle; font-size: 0.95rem; }
        
        .animal-img-preview { width: 60px; height: 60px; border-radius: 12px; object-fit: cover; }
        .btn-submit { background: var(--primary); color: white; padding: 12px 24px; border: none; border-radius: 10px; font-weight: 700; cursor: pointer; transition: 0.2s; }
        .btn-submit:hover { background: var(--primary-dark); }

        .badge-count { background: #f0fdf4; color: #15803d; padding: 4px 10px; border-radius: 6px; font-weight: 700; font-size: 0.8rem; }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="index.php" class="logo">Voyage Blue</a>
    <ul>
        <li><a href="index.php">Home</a></li>
        <li><a href="index.php#exhibits">Exhibits</a></li>
        <li><a href="ticket.php">Tickets</a></li>
        <li><a href="about.php">About</a></li>
    </ul>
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
    <a href="animal_logs.php" class="nav-item active"><i data-lucide="waves"></i> Animal Logs</a>
    <a href="reports.php" class="nav-item"><i data-lucide="bar-chart-3"></i> Reports</a>
    <a href="admin_settings.php" class="nav-item" style="margin-top: auto;"><i data-lucide="settings"></i> Settings</a>
</div>

<div class="main-content">
    <div class="header" style="margin-bottom: 40px;">
        <h1 style="font-size: 1.8rem; font-weight: 800; color: var(--dark-bg);">Animal & Exhibit Logs</h1>
        <p style="color: #64748b;">Manage aquatic life records and update public exhibit displays.</p>
    </div>

    <div class="section-card">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
            <i data-lucide="layout-grid" style="color: var(--primary); width: 24px;"></i>
            <h2 style="font-size: 1.2rem;">Exhibit Overview</h2>
        </div>
        <table class="custom-table" style="margin-top: 0;">
            <thead>
                <tr>
                    <th>Exhibit Name</th>
                    <th>Current Residents</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                <?php if (empty($exhibits)): ?>
                    <tr><td colspan="3" style="text-align: center; color: #94a3b8;">No exhibits assigned yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($exhibits as $exhibit): ?>
                    <tr>
                        <td style="font-weight: 600; color: var(--dark-bg);"><?php echo htmlspecialchars($exhibit['exhibit_name']); ?></td>
                        <td><span class="badge-count"><?php echo $exhibit['species_count']; ?> Species</span></td>
                        <td><span style="color: #15803d; font-size: 0.85rem; font-weight: 600;">● Active</span></td>
                    </tr>
                    <?php endforeach; ?>
                <?php endif; ?>
            </tbody>
        </table>
    </div>

    <div class="section-card">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
            <i data-lucide="plus-circle" style="color: var(--primary); width: 24px;"></i>
            <h2 style="font-size: 1.2rem;">Add New Specimen</h2>
        </div>
        <form action="animal_logs.php" method="POST" enctype="multipart/form-data">
            <div class="form-grid">
                <div class="form-group">
                    <label>Species Name</label>
                    <input type="text" name="species" placeholder="e.g. Great White Shark" required>
                </div>
                <div class="form-group">
                    <label>Exhibit Assignment</label>
                    <input type="text" name="exhibit_name" placeholder="e.g. Apex Predators Tank" required>
                </div>
            </div>
            <div class="form-group">
                <label>Description (Shows on Exhibits Page)</label>
                <textarea name="description" rows="3" placeholder="Tell visitors about this animal..."></textarea>
            </div>
            <div class="form-group">
                <label>Animal Image</label>
                <input type="file" name="animal_image" accept="image/*" required>
            </div>
            <button type="submit" name="add_animal" class="btn-submit">Register Animal</button>
        </form>
    </div>

    <div class="section-card">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 20px;">
            <i data-lucide="clipboard-list" style="color: var(--primary); width: 24px;"></i>
            <h2 style="font-size: 1.2rem;">Current Registry</h2>
        </div>
        <table class="custom-table">
            <thead>
                <tr>
                    <th>Photo</th>
                    <th>Species</th>
                    <th>Exhibit</th>
                    <th>Date Added</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($animals as $animal): ?>
                <tr>
                    <td><img src="<?php echo $animal['image_path']; ?>" class="animal-img-preview"></td>
                    <td><strong><?php echo htmlspecialchars($animal['species']); ?></strong></td>
                    <td><?php echo htmlspecialchars($animal['exhibit_name']); ?></td>
                    <td style="color: #64748b; font-size: 0.85rem;"><?php echo date('M d, Y', strtotime($animal['added_at'])); ?></td>
                </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<script>lucide.createIcons();</script>
</body>
</html>