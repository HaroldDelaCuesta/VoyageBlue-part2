<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
    header("Location: login.php");
    exit();
}

$adminId = $_SESSION['user_id'];
$adminStmt = $pdo->prepare("SELECT full_name, email, profile_pic FROM members WHERE id = ?");
$adminStmt->execute([$adminId]);
$adminData = $adminStmt->fetch();

$current_name = $adminData['full_name'] ?? 'Leon S. Kennedy';
$current_pic = !empty($adminData['profile_pic']) ? $adminData['profile_pic'] : 'images/admin_default.png';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Account Settings | Voyage Blue</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #0ea5e9; /* Sky Blue */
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
            flex-direction: column;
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

        /* Sky Blue Logo */
        .top-nav .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); text-decoration: none; }
        
        .nav-profile { display: flex; align-items: center; gap: 15px; }
        .nav-profile-text { text-align: right; }
        .nav-profile-img { 
            width: 38px; height: 38px; border-radius: 50%; 
            overflow: hidden; border: 2px solid #f1f5f9; 
            display: flex; align-items: center; justify-content: center;
        }
        .nav-profile-img img { width: 100%; height: 100%; object-fit: cover; }

        /* --- Sidebar & Layout --- */
        .dashboard-container { display: flex; flex: 1; }

        .sidebar { 
            width: var(--sidebar-width); background: var(--dark-bg); color: white; 
            height: calc(100vh - var(--nav-height)); padding: 40px 24px; 
            position: fixed; top: var(--nav-height); left: 0;
            display: flex; flex-direction: column; z-index: 1000;
        }

        .nav-group { display: flex; flex-direction: column; gap: 4px; }

        .nav-item { 
            padding: 14px 16px; border-radius: 12px;
            cursor: pointer; display: flex; align-items: center; gap: 12px;
            transition: all 0.2s ease; color: #94a3b8; text-decoration: none; font-weight: 500;
        }
        .nav-item:hover { background: rgba(255,255,255,0.05); color: white; }
        .nav-item.active { background: var(--primary); color: white; }

        /* --- Main Content --- */
        .main-content { margin-left: var(--sidebar-width); flex: 1; padding: 40px 60px; padding-bottom: 100px; }
        .page-header { margin-bottom: 30px; }
        .page-header h1 { font-size: 1.8rem; font-weight: 800; color: var(--dark-bg); }
        .page-header p { color: #64748b; margin-top: 5px; }

        .settings-card { 
            background: white; border-radius: 24px; padding: 40px; 
            border: 1px solid #f1f5f9; box-shadow: 0 4px 20px rgba(0,0,0,0.03);
            max-width: 700px;
        }

        .form-group { margin-bottom: 25px; }
        .form-group label { display: block; font-size: 0.85rem; font-weight: 700; color: #475569; margin-bottom: 8px; }
        
        .form-control { 
            width: 100%; padding: 12px 16px; border-radius: 12px; 
            border: 1px solid #e2e8f0; font-family: inherit; font-size: 0.95rem;
            transition: 0.2s;
        }
        .form-control:focus { outline: none; border-color: var(--primary); background: #fdfeff; }

        .profile-upload-area { display: flex; align-items: center; gap: 25px; margin-bottom: 35px; padding-bottom: 25px; border-bottom: 1px solid #f1f5f9; }
        .preview-circle { 
            width: 90px; height: 90px; border-radius: 50%; 
            border: 3px solid #f1f5f9; overflow: hidden;
            background: #f8fafc; flex-shrink: 0;
        }
        .preview-circle img { width: 100%; height: 100%; object-fit: cover; }

        .btn-update { 
            background: var(--primary); color: white; padding: 14px 28px; 
            border-radius: 12px; border: none; font-weight: 700; cursor: pointer; 
            font-size: 1rem; transition: 0.2s; width: 100%; margin-top: 10px;
        }
        .btn-update:hover { background: var(--primary-dark); }

        /* --- Footer --- */
        footer {
            margin-left: var(--sidebar-width);
            background: white; padding: 25px 60px;
            border-top: 1px solid #f1f5f9;
            color: #94a3b8; font-size: 0.85rem;
            display: flex; justify-content: space-between; align-items: center;
        }
    </style>
</head>
<body>

<nav class="top-nav">
    <a href="admin_dashboard.php" class="logo">Voyage Blue</a>
    
    <div class="nav-profile">
        <div class="nav-profile-text">
            <div style="font-size: 0.85rem; font-weight: 700; color: var(--dark-bg);"><?php echo htmlspecialchars($current_name); ?></div>
            <div style="font-size: 0.7rem; color: var(--primary); font-weight: 800; text-transform: uppercase;">System Administrator</div>
        </div>
        <div class="nav-profile-img">
            <img src="<?php echo $current_pic; ?>" alt="Profile">
        </div>
    </div>
</nav>

<div class="dashboard-container">
    <div class="sidebar">
        <div class="nav-group">
            <a href="admin_dashboard.php" class="nav-item"><i data-lucide="layout-dashboard"></i> Dashboard</a>
            <a href="admin_dashboard.php" class="nav-item"><i data-lucide="users"></i> User Management</a>
            <a href="admin_dashboard.php" class="nav-item"><i data-lucide="ticket"></i> Ticket Orders</a>
            <a href="admin_dashboard.php" class="nav-item"><i data-lucide="waves"></i> Animal Logs</a>
            <a href="admin_dashboard.php" class="nav-item"><i data-lucide="bar-chart-3"></i> Reports</a>
        </div>
        
        <a href="admin_settings.php" class="nav-item active" style="margin-top: auto;">
            <i data-lucide="settings"></i> Settings
        </a>
    </div>

    <div class="main-content">
        <div class="page-header">
            <h1>Account Settings</h1>
            <p>Manage your profile details and how you appear on the platform.</p>
        </div>

        <div class="settings-card">
            <form action="update_profile.php" method="POST" enctype="multipart/form-data">
                
                <div class="profile-upload-area">
                    <div class="preview-circle">
                        <img id="profile-preview" src="<?php echo $current_pic; ?>" alt="Preview">
                    </div>
                    <div>
                        <label>Profile Picture</label>
                        <input type="file" name="profile_image" accept="image/*" onchange="previewImage(this)" style="font-size: 0.8rem;">
                    </div>
                </div>

                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" class="form-control" value="<?php echo htmlspecialchars($current_name); ?>" required>
                </div>

                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" class="form-control" value="<?php echo htmlspecialchars($adminData['email'] ?? 'leon@voyageblue.com'); ?>" required>
                </div>

                <button type="submit" class="btn-update">Save Changes</button>
            </form>
        </div>
    </div>
</div>

<footer>
    <div>&copy; 2026 Voyage Blue Aquarium. All rights reserved.</div>
    <div style="display: flex; gap: 20px;">
        <span>System Version 1.2.0</span>
        <a href="#" style="text-decoration: none; color: var(--primary); font-weight: 600;">Privacy Policy</a>
    </div>
</footer>

<script>
    lucide.createIcons();

    function previewImage(input) {
        if (input.files && input.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('profile-preview').src = e.target.result;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
</body>
</html>