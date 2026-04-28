<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Conservation | Voyage Blue</title>
    <link rel="icon" type="image/png" href="images/favicon.png">
    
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
        .conserve-hero {
            height: 50vh;
            background: linear-gradient(rgba(0,45,80,0.6), rgba(0,45,80,0.6)), url('images/ocean-rescue.png');
            background-size: cover; background-position: center;
            display: flex; flex-direction: column; justify-content: center; align-items: center;
            color: white; text-align: center;
        }
        .conserve-hero h1 { font-size: 3.5rem; margin-bottom: 15px; }

        /* --- Main Content --- */
        .section-padding { padding: 80px 8%; }

        .mission-grid {
            display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 40px;
            margin-top: 50px;
        }

        .mission-card {
            padding: 40px; border-radius: 20px; background: var(--light-blue);
            text-align: center; transition: 0.3s;
        }
        .mission-card:hover { transform: translateY(-5px); background: #e1f2ff; }
        .mission-icon { font-size: 2.5rem; margin-bottom: 20px; display: block; }
        .mission-card h3 { color: var(--dark-blue); margin-bottom: 15px; }

        /* --- CTA Section --- */
        .cta-section {
            background: var(--dark-blue); color: white; text-align: center; border-radius: 30px;
            padding: 60px; margin: 40px 8%;
        }
        .cta-section h2 { font-size: 2.2rem; margin-bottom: 20px; }
        .btn-white {
            display: inline-block; background: white; color: var(--dark-blue);
            padding: 12px 30px; border-radius: 8px; text-decoration: none;
            font-weight: 700; margin-top: 25px; transition: 0.3s;
        }
        .btn-white:hover { background: var(--light-blue); transform: scale(1.05); }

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

    <header class="conserve-hero">
        <h1>Protecting Our Blue Planet</h1>
        <p>Every ticket purchased supports vital research and ocean rescue missions.</p>
    </header>

    <section class="section-padding">
        <div style="text-align: center; max-width: 800px; margin: 0 auto;">
            <h2 style="color: var(--dark-blue); font-size: 2.5rem;">Our Core Pillars</h2>
            <p>At Voyage Blue, we believe that education is the first step toward conservation. Here is how we are making a difference today.</p>
        </div>

        <div class="mission-grid">
            <div class="mission-card">
                <span class="mission-icon">🌊</span>
                <h3>Plastic-Free Oceans</h3>
                <p>We've removed over 50,000 tons of marine debris through our annual coastal cleanup initiatives and local partnerships.</p>
            </div>
            <div class="mission-card">
                <span class="mission-icon">🐢</span>
                <h3>Rescue & Rehab</h3>
                <p>Our state-of-the-art veterinary clinic treats injured sea turtles and marine mammals, returning them to the wild.</p>
            </div>
            <div class="mission-card">
                <span class="mission-icon">🧬</span>
                <h3>Coral Research</h3>
                <p>Voyage Blue scientists are pioneers in heat-resistant coral breeding to help combat the effects of rising sea temperatures.</p>
            </div>
        </div>
    </section>

    <div class="cta-section">
        <h2>Want to get involved?</h2>
        <p>From joining a local beach cleanup to adopting a sea turtle, your support helps us keep the ocean healthy for generations to come.</p>
        <div style="display: flex; justify-content: center; gap: 20px;">
            <a href="https://teamwater.org/" class="btn-white" style="background: var(--accent-pink); color: white; border: none;">Donate Now</a>
        </div>
    </div>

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

</body>
</html>