<?php
session_start();
require 'db_config.php';

// Fetch animals from the database
$stmt = $pdo->query("SELECT * FROM animals ORDER BY id DESC");
$exhibits = $stmt->fetchAll();

// Helper function to map Exhibit Zones to CSS filter categories
function getCategory($zone) {
    $zone = strtolower($zone);
    if (strpos($zone, 'shark') !== false || strpos($zone, 'deep') !== false || strpos($zone, 'jellyfish') !== false) {
        return 'deep-sea';
    } elseif (strpos($zone, 'coral') !== false || strpos($zone, 'tropical') !== false) {
        return 'tropical';
    } elseif (strpos($zone, 'arctic') !== false || strpos($zone, 'polar') !== false || strpos($zone, 'frosty') !== false) {
        return 'arctic';
    }
    return 'all';
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Exhibits | Voyage Blue</title>
    <link rel="icon" type="image/png" href="images/favicon.png">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0077C0;
            --dark-blue: #002D50;
            --light-blue: #F0F9FF;
            --text-gray: #4A4A4A;
            --white: #ffffff;
            --bg-footer: #F0F7FC; 
        }

        /* --- Profile Dropdown --- */
        .profile-container { position: relative; display: inline-block; }
        .btn-profile {
            text-decoration: none; color: var(--primary-blue); font-weight: 600;
            font-size: 0.9rem; display: flex; align-items: center; gap: 8px;
            cursor: pointer; padding: 5px 10px; border-radius: 8px; transition: 0.3s;
        }
        .btn-profile:hover { background: var(--light-blue); }
        .profile-dropdown {
            display: none; position: absolute; right: 0; top: 100%;
            background: white; min-width: 160px; box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 12px; overflow: hidden; z-index: 1100; border: 1px solid #eee;
        }
        .profile-dropdown a {
            color: var(--text-gray); padding: 12px 16px; text-decoration: none;
            display: block; font-size: 0.85rem; transition: 0.2s;
        }
        .profile-dropdown a:hover { background: var(--light-blue); color: var(--primary-blue); }
        .profile-container:hover .profile-dropdown { display: block; }

        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text-gray);
            background-color: #fff;
        }

        /* --- Navigation --- */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 5%; background: rgba(255, 255, 255, 0.95);
            backdrop-filter: blur(5px); position: sticky; top: 0; width: 100%;
            z-index: 1000; border-bottom: 1px solid #eee;
        }
        .logo { font-weight: 700; color: var(--primary-blue); font-size: 1.2rem; text-decoration: none; }
        .nav-links a { text-decoration: none; color: var(--text-gray); margin: 0 15px; font-size: 0.9rem; }
        .btn-login-nav { text-decoration: none; color: var(--primary-blue); font-weight: 600; font-size: 0.9rem; margin-right: 20px; }
        .btn-ticket { background: var(--primary-blue); color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; }

        /* --- Hero --- */
        .exhibit-hero {
            height: 50vh;
            background: linear-gradient(rgba(0,0,0,0.5), rgba(0,0,0,0.5)), url('images/jellyfish.png');
            background-size: cover; background-position: center;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            color: white; text-align: center;
        }
        .exhibit-hero h1 { font-size: 3.5rem; margin-bottom: 15px; }

        /* --- Exhibit Grid --- */
        .section-padding { padding: 80px 8%; }
        
        .filter-bar {
            display: flex; justify-content: center; gap: 20px; margin-bottom: 50px;
        }
        .filter-btn {
            padding: 10px 25px; border: 1px solid var(--primary-blue); background: transparent;
            color: var(--primary-blue); border-radius: 30px; cursor: pointer; font-weight: 600;
            transition: 0.3s;
        }
        .filter-btn.active, .filter-btn:hover { background: var(--primary-blue); color: white; }

        .exhibit-grid {
            display: grid; grid-template-columns: repeat(auto-fill, minmax(350px, 1fr)); gap: 30px;
        }

        .exhibit-item {
            position: relative; border-radius: 20px; overflow: hidden; height: 400px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1); cursor: pointer;
            transition: opacity 0.4s ease, transform 0.4s ease;
        }

        .exhibit-item img {
            width: 100%; height: 100%; object-fit: cover; transition: 0.5s;
        }

        .exhibit-overlay {
            position: absolute; bottom: 0; left: 0; right: 0; height: 50%;
            background: linear-gradient(transparent, rgba(0,45,80,0.9));
            display: flex; flex-direction: column; justify-content: flex-end;
            padding: 30px; color: white; transition: 0.3s;
        }

        .exhibit-item:hover img { transform: scale(1.1); }
        .exhibit-item:hover .exhibit-overlay { height: 100%; background: rgba(0,45,80,0.7); justify-content: center; text-align: center; }

        .exhibit-overlay h3 { font-size: 1.8rem; margin-bottom: 5px; }
        .exhibit-overlay .species-tag { font-size: 0.8rem; font-style: italic; opacity: 0.8; margin-bottom: 15px; display: block; }
        .exhibit-overlay p { opacity: 0; transition: 0.3s; font-size: 0.95rem; }
        .exhibit-item:hover p { opacity: 1; }

        /* --- Footer --- */
        footer { background: var(--bg-footer); padding: 80px 8% 30px; border-top: 1px solid #ddecfa; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 40px; }
        .footer-grid h4 { margin-bottom: 25px; color: var(--dark-blue); }
        .footer-grid p, .footer-grid li { color: var(--text-gray); margin-bottom: 12px; list-style: none; font-size: 0.9rem; }
    </style>
</head>

<body>

    <nav>
        <a href="index.php" class="logo">Voyage Blue</a>
        <div class="nav-links">
            <a href="exhibits.php">Exhibits</a><a href="experiences.php">Experiences</a><a href="conservation.php">Conservation</a><a href="Announcements.php">Announcements</a>
        </div>
        <div style="display: flex; align-items: center;">
            <?php if (isset($_SESSION['user_id'])): ?>
                <div class="profile-container">
                    <a class="btn-profile">👤 Profile ▾</a>
                    <div class="profile-dropdown">
                        <?php if ($_SESSION['role'] === 'admin'): ?>
                            <a href="admin_dashboard.php">Admin Dashboard</a>
                        <?php else: ?>
                            <a href="user_dashboard.php">My Account</a>
                        <?php endif; ?>
                        <a href="logout.php" style="color: #d93025;">Logout</a>
                    </div>
                </div>
            <?php else: ?>
                <a href="login.php" class="btn-login-nav">Login</a>
            <?php endif; ?>
            <a href="ticket.php" class="btn-ticket" style="margin-left: 10px;">Buy Tickets</a>
        </div>
    </nav>

    <header class="exhibit-hero">
        <h1>Discover the Depths</h1>
        <p>Explore our growing collection of marine life and habitats.</p>
    </header>

    <section class="section-padding">
        <div class="filter-bar">
            <button class="filter-btn active" onclick="filterExhibits('all', this)">All Exhibits</button>
            <button class="filter-btn" onclick="filterExhibits('tropical', this)">Tropical</button>
            <button class="filter-btn" onclick="filterExhibits('deep-sea', this)">Deep Sea</button>
            <button class="filter-btn" onclick="filterExhibits('arctic', this)">Arctic</button>
        </div>

        <div class="exhibit-grid">
            <?php if (count($exhibits) > 0): ?>
                <?php foreach ($exhibits as $animal): ?>
                    <div class="exhibit-item" data-category="<?php echo getCategory($animal['exhibit_zone']); ?>">
                        <img src="<?php echo htmlspecialchars($animal['image_path']); ?>" alt="<?php echo htmlspecialchars($animal['name']); ?>">
                        <div class="exhibit-overlay">
                            <h3><?php echo htmlspecialchars($animal['name']); ?></h3>
                            <span class="species-tag"><?php echo htmlspecialchars($animal['species']); ?></span>
                            <p><?php echo htmlspecialchars($animal['description']); ?></p>
                            <small style="margin-top: 10px; font-weight: 600; text-transform: uppercase; font-size: 0.7rem; letter-spacing: 1px;">
                                Located in: <?php echo htmlspecialchars($animal['exhibit_zone']); ?>
                            </small>
                        </div>
                    </div>
                <?php endforeach; ?>
            <?php else: ?>
                <div style="grid-column: 1 / -1; text-align: center; padding: 50px; color: #94a3b8;">
                    <p>No exhibits have been logged yet. Check back soon!</p>
                </div>
            <?php endif; ?>
        </div>
    </section>

    <footer>
        <div class="footer-grid">
            <div>
                <div class="logo">Voyage Blue</div>
                <p style="margin-top:15px;">Inspiring conservation of our world's aquatic treasures through education and research.</p>
            </div>
            <div>
                <h4>Visit</h4>
                <ul><li>Hours & Location</li><li>Accessibility</li><li>Guest Policy</li></ul>
            </div>
            <div>
                <h4>Learn</h4>
                <ul><li>Our Animals</li><li>Conservation</li><li>Education</li></ul>
            </div>
            <div>
                <h4>Support</h4>
                <ul><li>Membership</li><li>Donate</li><li>Volunteer</li></ul>
            </div>
        </div>
        <p style="text-align:center; margin-top:40px; border-top:1px solid #ddecfa; padding-top:20px; color: #999;">
            © <?php echo date("Y"); ?> Voyage Blue Amusement Park. All rights reserved.
        </p>
    </footer>

    <script>
    function filterExhibits(category, button) {
        const buttons = document.querySelectorAll('.filter-btn');
        buttons.forEach(btn => btn.classList.remove('active'));
        button.classList.add('active');

        const items = document.querySelectorAll('.exhibit-item');
        
        items.forEach(item => {
            if (category === 'all' || item.getAttribute('data-category') === category) {
                item.style.display = 'block';
                setTimeout(() => {
                    item.style.opacity = '1';
                    item.style.transform = 'scale(1)';
                }, 10);
            } else {
                item.style.opacity = '0';
                item.style.transform = 'scale(0.8)';
                setTimeout(() => {
                    item.style.display = 'none';
                }, 400); 
            }
        });
    }
    </script>

</body>
</html>