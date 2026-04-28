<?php
session_start();
require 'db_config.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];

// --- Handle Profile Update ---
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['update_profile'])) {
    $new_name = $_POST['full_name'];
    
    if (!empty($_FILES['profile_pic']['name'])) {
        $target_dir = "uploads/profiles/";
        if (!is_dir($target_dir)) mkdir($target_dir, 0777, true);
        
        $file_ext = pathinfo($_FILES['profile_pic']['name'], PATHINFO_EXTENSION);
        $file_name = "user_" . $user_id . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $file_name;

        if (move_uploaded_file($_FILES['profile_pic']['tmp_name'], $target_file)) {
            $stmt = $pdo->prepare("UPDATE members SET full_name = ?, profile_pic = ? WHERE id = ?");
            $stmt->execute([$new_name, $file_name, $user_id]);
        }
    } else {
        $stmt = $pdo->prepare("UPDATE members SET full_name = ? WHERE id = ?");
        $stmt->execute([$new_name, $user_id]);
    }
    header("Location: user_dashboard.php?success=1");
    exit();
}

// --- Fetch User Data ---
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// --- Fetch User Transactions ---
$orderStmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY order_date DESC");
$orderStmt->execute([$user_id]);
$transactions = $orderStmt->fetchAll();

// --- Ticket Features Library ---
$ticket_features = [
    "AQUALAND PASS" => ["Ideal for small groups or families (2-4 People)", "Full Access at the Pearl Org", "Individual digital photo souvenirs"],
    "BLUE HOUR PASS" => ["High energy group adventures (5-10 People)", "Full access at the Blue House", "4 Special rides priority access", "Complimentary snacks/lunch"],
    "MOONLIGHT PASS" => ["Nightlife exclusive tour", "Full Access at the Night Show", "Inclusive snack and drink bundle"],
    "BLUEFIN PASS" => ["The 'Starter' budget plan", "Full Access at the Pearl Org floor", "1 Digital photo souvenir"],
    "SEA BREEZE PASS" => ["Recommended for 2 people", "Full access to evening exhibits", "1 Drink at 'Deep Sea' Lounge"],
    "GOLDEN AGERS PASS" => ["Comfort (60+ People)", "Full access at Pearl Org", "Personalized assistance"]
];

$profile_img = !empty($user['profile_pic']) ? "uploads/profiles/" . $user['profile_pic'] : "images/default-avatar.png";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>My Account | Voyage Blue</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #0ea5e9;
            --primary-blue: #0077C0;
            --dark-blue: #0f172a;
            --bg-gray: #f8fafc;
            --text-gray: #4A4A4A;
            --light-blue: #F0F9FF;
        }

        * { box-sizing: border-box; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; background: var(--bg-gray); margin: 0; padding-top: 100px; color: var(--text-gray); }

        /* --- Navigation Bar --- */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 5%; background: rgba(255, 255, 255, 0.9);
            position: fixed; width: 100%; top: 0; z-index: 1000;
            border-bottom: 1px solid #eee; backdrop-filter: blur(5px);
        }
        .logo { font-weight: 800; color: var(--primary-blue); font-size: 1.4rem; text-decoration: none; }
        .nav-links a { text-decoration: none; color: var(--text-gray); margin: 0 15px; font-size: 0.9rem; font-weight: 600; }
        
        .profile-container { position: relative; display: inline-block; }
        .btn-profile { text-decoration: none; color: var(--primary-blue); font-weight: 600; cursor: pointer; padding: 5px 10px; }
        .profile-dropdown {
            display: none; position: absolute; right: 0; top: 100%;
            background: white; min-width: 160px; box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 12px; border: 1px solid #eee; overflow: hidden;
        }
        .profile-container:hover .profile-dropdown { display: block; }
        .profile-dropdown a { color: var(--text-gray); padding: 12px 16px; text-decoration: none; display: block; font-size: 0.85rem; }
        .profile-dropdown a:hover { background: var(--light-blue); }

        /* Dashboard Layout */
        .dashboard-grid { max-width: 1100px; margin: 0 auto; display: grid; grid-template-columns: 280px 1fr; gap: 30px; padding: 20px; min-height: 70vh; }
        .sidebar-card { background: white; padding: 20px; border-radius: 20px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); height: fit-content; }
        .tab-link {
            display: flex; align-items: center; gap: 12px; padding: 14px 18px;
            text-decoration: none; color: #64748b; font-weight: 600; border-radius: 12px;
            margin-bottom: 8px; cursor: pointer; transition: 0.2s; border: none; background: none; width: 100%; text-align: left;
        }
        .tab-link:hover { background: #f1f5f9; }
        .tab-link.active { background: var(--primary-blue); color: white; }

        .main-card { background: white; padding: 40px; border-radius: 24px; box-shadow: 0 4px 6px rgba(0,0,0,0.02); }
        .tab-content { display: none; }
        .tab-content.active { display: block; }

        /* Forms */
        .form-group { margin-bottom: 20px; }
        label { display: block; font-size: 0.85rem; font-weight: 600; margin-bottom: 8px; color: var(--dark-blue); }
        input[type="text"], input[type="file"] {
            width: 100%; padding: 12px; border: 1px solid #e2e8f0; border-radius: 10px; font-family: inherit;
        }
        .btn-update { background: var(--primary-blue); color: white; border: none; padding: 12px 25px; border-radius: 10px; font-weight: 700; cursor: pointer; }

        /* Tickets */
        .ticket-box { border: 2px dashed #e2e8f0; border-radius: 16px; padding: 25px; margin-bottom: 20px; position: relative; }
        .ticket-name { font-size: 1.1rem; font-weight: 800; color: var(--primary-blue); text-transform: uppercase; }
        .feature-item { font-size: 0.85rem; color: #64748b; margin-top: 5px; display: flex; align-items: center; gap: 8px; }
        .profile-pic { width: 120px; height: 120px; border-radius: 50%; object-fit: cover; border: 4px solid #f1f5f9; margin-bottom: 15px; }

        /* Footer */
        footer { background: #F0F7FC; padding: 60px 8% 30px; border-top: 1px solid #ddecfa; margin-top: 50px; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 40px; }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="logo">Voyage Blue</a>
    <div class="nav-links">
        <a href="index.php">Home</a>
        <a href="exhibits.php">Exhibits</a>
        <a href="ticket.php">Tickets</a>
    </div>
    <div class="profile-container">
        <a class="btn-profile">👤 <?php echo explode(' ', $user['full_name'])[0]; ?> ▾</a>
        <div class="profile-dropdown">
            <a href="user_dashboard.php">My Account</a>
            <a href="logout.php" style="color: #ef4444;">Logout</a>
        </div>
    </div>
</nav>

<div class="dashboard-grid">
    <div class="sidebar-card">
        <button class="tab-link active" onclick="openTab(event, 'profile')">
            <i data-lucide="user"></i> My Profile
        </button>
        <button class="tab-link" onclick="openTab(event, 'edit-profile')">
            <i data-lucide="settings"></i> Edit Profile
        </button>
        <button class="tab-link" onclick="openTab(event, 'tickets')">
            <i data-lucide="ticket"></i> My Tickets
        </button>
    </div>

    <div class="main-card">
        <div id="profile" class="tab-content active">
            <div style="text-align: center;">
                <img src="<?php echo $profile_img; ?>" class="profile-pic">
                <h2><?php echo htmlspecialchars($user['full_name']); ?></h2>
                <p style="color: #64748b;"><?php echo htmlspecialchars($user['email']); ?></p>
            </div>
            <div style="background: #f8fafc; padding: 20px; border-radius: 15px; margin-top: 30px;">
                <p><small>Account Status:</small> <strong style="color: #10b981;">● <?php echo ucfirst($user['status']); ?></strong></p>
                <p><small>Member Since:</small> <strong><?php echo date("F Y", strtotime($user['created_at'] ?? 'now')); ?></strong></p>
            </div>
        </div>

        <div id="edit-profile" class="tab-content">
            <h2 style="margin-bottom: 20px;">Settings</h2>
            <form action="" method="POST" enctype="multipart/form-data">
                <div class="form-group">
                    <label>Full Name</label>
                    <input type="text" name="full_name" value="<?php echo htmlspecialchars($user['full_name']); ?>" required>
                </div>
                <div class="form-group">
                    <label>Profile Picture</label>
                    <input type="file" name="profile_pic" accept="image/*">
                </div>
                <button type="submit" name="update_profile" class="btn-update">Save Changes</button>
            </form>
        </div>

        <div id="tickets" class="tab-content">
            <h2 style="margin-bottom: 25px;">My Purchased Passes</h2>
            <?php if (empty($transactions)): ?>
                <div style="text-align: center; padding: 40px; color: #94a3b8;">
                    <i data-lucide="shopping-cart" style="width: 48px; height: 48px;"></i>
                    <p>No tickets found yet.</p>
                </div>
            <?php else: ?>
                <?php foreach ($transactions as $order): ?>
                    <div class="ticket-box">
                        <div style="display: flex; justify-content: space-between;">
                            <div>
                                <span class="ticket-name"><?php echo htmlspecialchars($order['ticket_type']); ?></span>
                                <div style="color: #94a3b8; font-size: 0.8rem; margin-top: 5px;">
                                    Ref: #VB-<?php echo $order['id']; ?> | <?php echo date("M d, Y", strtotime($order['order_date'])); ?>
                                </div>
                            </div>
                            <div style="text-align: right;">
                                <div style="font-weight: 800; color: var(--dark-blue);">₱<?php echo number_format($order['total_price'], 2); ?></div>
                                <div style="font-size: 0.75rem; color: var(--primary);">Qty: <?php echo $order['quantity'] ?? 1; ?></div>
                            </div>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>
    </div>
</div>

<footer>
    <div class="footer-grid">
        <div><div class="logo">Voyage Blue</div><p>Protecting our oceans through education.</p></div>
        <div><h4>Quick Links</h4><p>Privacy Policy</p><p>Terms of Use</p></div>
        <div><h4>Support</h4><p>Contact Us</p><p>FAQs</p></div>
    </div>
    <p style="text-align:center; margin-top:40px; font-size: 0.8rem; color: #999;">© 2026 Voyage Blue Amusement Park.</p>
</footer>

<script>
    lucide.createIcons();
    function openTab(evt, tabName) {
        var i, tabcontent, tablinks;
        tabcontent = document.getElementsByClassName("tab-content");
        for (i = 0; i < tabcontent.length; i++) { tabcontent[i].style.display = "none"; }
        tablinks = document.getElementsByClassName("tab-link");
        for (i = 0; i < tablinks.length; i++) { tablinks[i].classList.remove("active"); }
        document.getElementById(tabName).style.display = "block";
        evt.currentTarget.classList.add("active");
    }
</script>
</body>
</html>