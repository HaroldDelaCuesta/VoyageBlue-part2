<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Experiences | Voyage Blue</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0077C0;
            --dark-blue: #002D50;
            --light-blue: #F0F9FF;
            --accent-pink: #FF6B6B;
            --text-gray: #4A4A4A;
            --white: #ffffff;
            --bg-footer: #F0F7FC; 
        }

        /* --- Profile Dropdown (Same as Index) --- */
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

        html { scroll-behavior: smooth; } /* Smooth scrolling for anchor links */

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
        .btn-ticket { background: var(--primary-blue); color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; transition: 0.3s; }
        .btn-ticket:hover { background: var(--dark-blue); }

        /* --- Hero Section --- */
        .exp-hero {
            height: 40vh;
            background: linear-gradient(rgba(0,45,80,0.7), rgba(0,45,80,0.7)), url('images/shark.png');
            background-size: cover;
            background-position: center;
            display: flex;
            flex-direction: column;
            justify-content: center;
            align-items: center;
            color: white;
            text-align: center;
        }

        .exp-hero h1 { font-size: 3rem; margin-bottom: 10px; }

        /* --- Experience Grid --- */
        .section-padding { padding: 80px 8%; }
        .grid-container {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(300px, 1fr));
            gap: 30px;
            margin-top: 40px;
        }

        .exp-card {
            background: white;
            border-radius: 20px;
            overflow: hidden;
            box-shadow: 0 10px 30px rgba(0,0,0,0.05);
            transition: 0.3s;
            border: 1px solid #f0f0f0;
        }

        .exp-card:hover { transform: translateY(-10px); box-shadow: 0 15px 40px rgba(0,0,0,0.1); }

        .exp-img {
            height: 250px;
            background-size: cover;
            background-position: center;
        }

        .exp-body { padding: 25px; }
        .exp-body h3 { color: var(--dark-blue); margin-bottom: 10px; font-size: 1.4rem; }
        .exp-body p { font-size: 0.95rem; color: #666; margin-bottom: 20px; }
        
        .tag {
            display: inline-block;
            padding: 4px 12px;
            background: var(--light-blue);
            color: var(--primary-blue);
            border-radius: 20px;
            font-size: 0.75rem;
            font-weight: 700;
            margin-bottom: 15px;
            text-transform: uppercase;
        }

        /* --- NEW: Details Section Styles --- */
        .detail-row {
            display: flex;
            align-items: center;
            gap: 60px;
            margin-bottom: 80px;
            background: white;
            border-radius: 30px;
            overflow: hidden;
            box-shadow: 0 15px 40px rgba(0,0,0,0.05);
        }

        .detail-row.reverse { flex-direction: row-reverse; }

        .detail-image { flex: 1; height: 500px; background-size: cover; background-position: center; }

        .detail-content { flex: 1; padding: 60px; }

        .detail-content h3 { font-size: 2rem; color: var(--dark-blue); margin-bottom: 20px; }

        .detail-table { width: 100%; margin: 30px 0; border-collapse: collapse; }

        .detail-table td { padding: 12px 0; border-bottom: 1px solid #eee; font-size: 0.95rem; }

        @media (max-width: 900px) {
            .detail-row, .detail-row.reverse { flex-direction: column; }
            .detail-image { width: 100%; height: 300px; }
            .detail-content { padding: 30px; }
        }

        /* --- Footer --- */
        footer { background: var(--bg-footer); padding: 80px 8% 30px; border-top: 1px solid #ddecfa; font-size: 0.9rem; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 40px; }
        .footer-grid h4 { margin-bottom: 25px; color: var(--dark-blue); }
        .footer-grid p, .footer-grid li { color: var(--text-gray); margin-bottom: 12px; list-style: none; }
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
            <a href="#" class="btn-ticket" style="margin-left: 10px;">Buy Tickets</a>
        </div>
    </nav>

    <header class="exp-hero">
        <h1>Unforgettable Experiences</h1>
        <p>Dive deeper into the wonders of the ocean with our curated activities.</p>
    </header>

    <section class="section-padding">
        <div style="text-align: center; max-width: 700px; margin: 0 auto;">
            <h2 style="color: var(--dark-blue); font-size: 2rem;">Beyond the Glass</h2>
            <p>From private feedings to underwater walks, choose an encounter that stays with you forever.</p>
        </div>

        <div class="grid-container">
            <div class="exp-card">
                <div class="exp-img" style="background-image: url('images/dolphin.png');"></div>
                <div class="exp-body">
                    <span class="tag">Interactive</span>
                    <h3>Dolphin Swim Encounter</h3>
                    <p>Join our resident dolphins for a playful session in the lagoon. Learn about their communication and biology from our experts.</p>
                    <a href="#dolphin-detail" style="color: var(--primary-blue); text-decoration: none; font-weight: 600; font-size: 0.9rem;">Learn More →</a>
                </div>
            </div>

            <div class="exp-card">
                <div class="exp-img" style="background-image: url('images/shark.png');"></div>
                <div class="exp-body">
                    <span class="tag">Adrenaline</span>
                    <h3>Shark Cage Dive</h3>
                    <p>Get a face-to-face look at the ocean's apex predators in a safe, submerged cage environment. No diving certification required.</p>
                    <a href="#shark-detail" style="color: var(--primary-blue); text-decoration: none; font-weight: 600; font-size: 0.9rem;">Learn More →</a>
                </div>
            </div>

            <div class="exp-card">
                <div class="exp-img" style="background-image: url('images/fish.png');"></div>
                <div class="exp-body">
                    <span class="tag">Educational</span>
                    <h3>Behind-the-Scenes Tour</h3>
                    <p>Discover how we maintain our massive coral reef systems and see the "kitchens" where we prepare food for thousands of fish.</p>
                    <a href="#tour-detail" style="color: var(--primary-blue); text-decoration: none; font-weight: 600; font-size: 0.9rem;">Learn More →</a>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding" style="background: var(--light-blue);">
        <div style="text-align: center; margin-bottom: 50px;">
            <h2 style="color: var(--dark-blue); font-size: 2.2rem;">Experience Highlights</h2>
            <p>A closer look at what to expect during your underwater journey.</p>
        </div>

        <div class="detail-row" id="dolphin-detail">
            <div class="detail-image" style="background-image: url('images/dolphin.png');"></div>
            <div class="detail-content">
                <span class="tag">Most Popular</span>
                <h3>Dolphin Swim Encounter</h3>
                <p>Our most sought-after experience! You'll spend 30 minutes in the water with our Bottlenose dolphins. Our trainers will teach you hand signals, and you might even get a "fin-shake" or a splashy goodbye.</p>
                
                <table class="detail-table">
                    <tr><td><strong>Duration:</strong></td><td>45 Minutes (30 in water)</td></tr>
                    <tr><td><strong>Age Limit:</strong></td><td>8+ Years Old</td></tr>
                    <tr><td><strong>Equipment:</strong></td><td>Wetsuit & Towel Provided</td></tr>
                </table>
                <a href="plan.php" class="btn-ticket">Book This Experience</a>
            </div>
        </div>

        <div class="detail-row reverse" id="shark-detail">
            <div class="detail-image" style="background-image: url('images/shark.png');"></div>
            <div class="detail-content">
                <span class="tag" style="background: #ffe6e6; color: #d93025;">High Thrill</span>
                <h3>The Predator Cage Dive</h3>
                <p>Descend into the "Shark Deep" tank inside a reinforced polycarbonate cage. You'll be surrounded by Sand Tiger sharks and Blacktip Reef sharks. It’s an adrenaline rush like no other, perfectly safe and supervised.</p>
                
                <table class="detail-table">
                    <tr><td><strong>Duration:</strong></td><td>20 Minute Descent</td></tr>
                    <tr><td><strong>Requirement:</strong></td><td>No Diving License Needed</td></tr>
                    <tr><td><strong>Max Capacity:</strong></td><td>2 People per session</td></tr>
                </table>
                <a href="plan.php" class="btn-ticket">Check Availability</a>
            </div>
        </div>

        <div class="detail-row" id="tour-detail">
            <div class="detail-image" style="background-image: url('images/fish.png');"></div>
            <div class="detail-content">
                <span class="tag">Curiosity</span>
                <h3>Behind-the-Scenes Tour</h3>
                <p>Ever wondered how we feed 10,000 animals? This tour takes you to our specialized food prep areas, the filtration heart of the aquarium, and the veterinary clinic where our residents get their check-ups.</p>
                
                <table class="detail-table">
                    <tr><td><strong>Duration:</strong></td><td>60 Minutes</td></tr>
                    <tr><td><strong>Group Size:</strong></td><td>Max 12 People</td></tr>
                    <tr><td><strong>Access:</strong></td><td>All-Access Staff Areas</td></tr>
                </table>
                <a href="plan.php" class="btn-ticket">Schedule a Tour</a>
            </div>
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
                <ul>
                    <li>Hours & Location</li>
                    <li>Accessibility</li>
                    <li>Guest Policy</li>
                </ul>
            </div>
            <div>
                <h4>Learn</h4>
                <ul>
                    <li>Our Animals</li>
                    <li>Conservation</li>
                    <li>Education</li>
                </ul>
            </div>
            <div>
                <h4>Support</h4>
                <ul>
                    <li>Membership</li>
                    <li>Donate</li>
                    <li>Volunteer</li>
                </ul>
            </div>
        </div>
        <p style="text-align:center; margin-top:40px; border-top:1px solid #ddecfa; padding-top:20px; color: #999;">
            © <?php echo date("Y"); ?> Voyage Blue Amusement Park. All rights reserved.
        </p>
    </footer>

</body>
</html>