<?php
session_start();
var_dump($_SESSION);
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <title>Voyage Blue Amusement Park | Tickets & Exhibits</title>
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

        /* --- Profile Dropdown Styling --- */
        .profile-container {
            position: relative;
            display: inline-block;
        }

        .btn-profile {
            text-decoration: none;
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 0.9rem;
            display: flex;
            align-items: center;
            gap: 8px;
            cursor: pointer;
            padding: 5px 10px;
            border-radius: 8px;
            transition: 0.3s;
        }

        .btn-profile:hover { background: var(--light-blue); }

        .profile-dropdown {
            display: none;
            position: absolute;
            right: 0;
            top: 100%;
            background: white;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.1);
            border-radius: 12px;
            overflow: hidden;
            z-index: 1100;
            border: 1px solid #eee;
        }

        .profile-dropdown a {
            color: var(--text-gray);
            padding: 12px 16px;
            text-decoration: none;
            display: block;
            font-size: 0.85rem;
            transition: 0.2s;
        }

        .profile-dropdown a:hover { background: var(--light-blue); color: var(--primary-blue); }
        .profile-container:hover .profile-dropdown { display: block; }

        /* Rest of your existing styles */
        * { box-sizing: border-box; margin: 0; padding: 0; }

        body {
            font-family: 'Inter', sans-serif;
            line-height: 1.6;
            color: var(--text-gray);
            overflow-x: hidden;
        }

        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 5%;
            background: var(--white);
            position: absolute; 
            width: 100%;
            top: 0;
            z-index: 1000;
            border-bottom: 1px solid rgba(255,255,255,0.2); 
            background: rgba(255, 255, 255, 0.9); 
            backdrop-filter: blur(5px);
        }

        .logo { font-weight: 700; color: var(--primary-blue); font-size: 1.2rem; }
        .nav-links a { text-decoration: none; color: var(--text-gray); margin: 0 15px; font-size: 0.9rem; }

        .btn-login-nav {
            text-decoration: none;
            color: var(--primary-blue);
            font-weight: 600;
            font-size: 0.9rem;
            margin-right: 20px;
            transition: 0.3s;
        }

        .btn-login-nav:hover { color: var(--dark-blue); }

        .btn-ticket {
            background: var(--primary-blue);
            color: white;
            padding: 10px 20px;
            border-radius: 5px;
            text-decoration: none;
            font-weight: 600;
        }

        .slider-container { position: relative; width: 100%; height: 100vh; overflow: hidden; }
        .slides { display: flex; width: 500%; height: 100%; transition: transform 0.8s ease-in-out; animation: slide 20s infinite ease-in-out; }
        .slide { width: 20%; height: 100%; position: relative; background-size: cover; background-position: center; background-repeat: no-repeat; }

        .slide-content {
            position: absolute; top: 55%; left: 50%; transform: translate(-50%, -50%);
            text-align: center; color: white; width: 80%; padding: 20px; text-shadow: 0 2px 10px rgba(0,0,0,0.5);
        }

        .slide-content h1 { font-size: clamp(2.5rem, 8vw, 4.5rem); font-weight: 800; margin-bottom: 10px; }
        .slide-content p { font-size: clamp(1rem, 2vw, 1.5rem); }

        #s1:checked~.slides { transform: translateX(0); animation: none; }
        #s2:checked~.slides { transform: translateX(-20%); animation: none; }
        #s3:checked~.slides { transform: translateX(-40%); animation: none; }
        #s4:checked~.slides { transform: translateX(-60%); animation: none; }
        #s5:checked~.slides { transform: translateX(-80%); animation: none; }

        .slider-nav { position: absolute; bottom: 40px; left: 50%; transform: translateX(-50%); display: flex; gap: 15px; z-index: 10; }
        .slider-nav label { width: 15px; height: 15px; border-radius: 50%; background: rgba(255, 255, 255, 0.4); cursor: pointer; border: 2px solid white; }
        input[name="slide"] { display: none; }

        #s1:checked~.slider-nav label[for="s1"],
        #s2:checked~.slider-nav label[for="s2"],
        #s3:checked~.slider-nav label[for="s3"],
        #s4:checked~.slider-nav label[for="s4"],
        #s5:checked~.slider-nav label[for="s5"] { background: white; width: 40px; border-radius: 10px; }

        @keyframes slide {
            0%, 15% { transform: translateX(0); }
            20%, 35% { transform: translateX(-20%); }
            40%, 55% { transform: translateX(-40%); }
            60%, 75% { transform: translateX(-60%); }
            80%, 95% { transform: translateX(-80%); }
            100% { transform: translateX(0); }
        }

        .section-padding { padding: 100px 8%; text-align: center; }
        .ticket-grid { display: grid; grid-template-columns: repeat(3, 1fr); gap: 25px; margin-top: 50px; }

        @media (max-width: 900px) { .ticket-grid { grid-template-columns: 1fr; } }

        .ticket-card {
            background: white; border: 1px solid #eee; padding: 40px 25px; border-radius: 15px;
            transition: 0.3s; display: flex; flex-direction: column; box-shadow: 0 4px 15px rgba(0,0,0,0.02);
        }

        .ticket-card:hover { border-color: var(--primary-blue); transform: translateY(-8px); box-shadow: 0 10px 25px rgba(0,0,0,0.1); }
        .ticket-card.featured { border: 2px solid var(--primary-blue); position: relative; background: #fdfdff; }
        .price-tag { font-size: 2.5rem; font-weight: 800; color: #1a1a1a; margin: 15px 0; }
        .ticket-card h3 { color: var(--primary-blue); font-size: 1.1rem; text-transform: uppercase; letter-spacing: 1px; }
        .ticket-card ul { list-style: none; text-align: left; margin: 20px 0; flex-grow: 1; font-size: 0.95rem; }
        .ticket-card li { margin-bottom: 12px; display: flex; align-items: flex-start; }
        .ticket-card li::before { content: "✓"; color: var(--primary-blue); margin-right: 10px; font-weight: bold; }
        .btn-select { background: #f0f0f0; color: #333; padding: 14px; border-radius: 8px; text-decoration: none; font-weight: 700; transition: 0.3s; text-align: center; }
        .featured .btn-select { background: var(--primary-blue); color: white; }
        .badge { position: absolute; top: -12px; left: 50%; transform: translateX(-50%); background: var(--primary-blue); color: white; padding: 4px 18px; border-radius: 20px; font-size: 0.8rem; font-weight: 600; }

        footer { background: var(--bg-footer); padding: 80px 8% 30px; border-top: 1px solid #ddecfa; font-size: 0.9rem; color: var(--dark-blue); }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 40px; text-align: left; }
        .footer-grid h4 { margin-bottom: 25px; }
        .footer-grid p, .footer-grid li { color: var(--text-gray); margin-bottom: 12px; list-style: none; }
    </style>
</head>

<body>

    <nav>
    <div class="logo">Voyage Blue</div>
    <div class="nav-links">
        <a href="exhibits.php">Exhibits</a><a href="experiences.php">Experiences</a><a href="conservation.php">Conservation</a><a href="Announcements.php">Announcements</a>
    </div>
    <div style="display: flex; align-items: center;">
        
        <?php if (!empty($_SESSION['user_id'])): ?>
            <div class="profile-container">
                <a class="btn-profile">
                    👤 Profile ▾
                </a>
                <div class="profile-dropdown">
                    <?php if (isset($_SESSION['role']) && $_SESSION['role'] === 'admin'): ?>
                        <a href="admin_dashboard.php">Admin Dashboard</a>
                        
                    <?php elseif (isset($_SESSION['role']) && $_SESSION['role'] === 'staff'): ?>
                        <a href="staff_dashboard.php">Staff Dashboard</a>
                        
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

    <section class="slider-container">
        <input type="radio" name="slide" id="s1" checked>
        <input type="radio" name="slide" id="s2">
        <input type="radio" name="slide" id="s3">
        <input type="radio" name="slide" id="s4">
        <input type="radio" name="slide" id="s5">

        <div class="slides">
            <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/fish.png');">
                <div class="slide-content">
                    <h1>Tropical Reef Discovery</h1>
                    <p>Explore the vibrant colors of our massive coral ecosystems.</p>
                </div>
            </div>
            <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/shark.png');">
                <div class="slide-content">
                    <h1>Predators of the Deep</h1>
                    <p>Walk through our 280-degree glass tunnel as sharks glide overhead.</p>
                </div>
            </div>
            <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/jellyfish.png');">
                <div class="slide-content">
                    <h1>Jellyfish Forest</h1>
                    <p>Experience the mesmerizing glow of the world's rarest jellyfish.</p>
                </div>
            </div>
            <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/dolphin.png');">
                <div class="slide-content">
                    <h1>Dolphin Lagoon</h1>
                    <p>Interact with our intelligent and playful dolphins.</p>
                </div>
            </div>
            <div class="slide" style="background-image: linear-gradient(rgba(0,0,0,0.3), rgba(0,0,0,0.3)), url('images/penguins.png');">
                <div class="slide-content">
                    <h1>Arctic Frontier</h1>
                    <p>Meet our colony of Gentoo penguins in their icy habitat.</p>
                </div>
            </div>
        </div>

        <div class="slider-nav">
            <label for="s1"></label>
            <label for="s2"></label>
            <label for="s3"></label>
            <label for="s4"></label>
            <label for="s5"></label>
        </div>
    </section>

    <section class="section-padding">
        <h2>Available Tickets</h2>
        <p>Choose your desired ticket for your underwater adventure.</p>

        <div class="ticket-grid">
            <div class="ticket-card">
                <h3>Aqualand Pass</h3>
                <div class="price-tag">₱450</div>
                <ul>
                    <li>Ideal for small groups or families (2-4 People)</li>
                    <li>Full Access at the Pearl Org</li>
                    <li>Individual digital photo souvenirs</li>
                </ul>
                <a href="login.php" class="btn-select">Book Now</a>
            </div>

            <div class="ticket-card featured">
                <div class="badge">Most Popular</div>
                <h3>Blue Hour Pass</h3>
                <div class="price-tag">₱2,500</div>
                <ul>
                    <li>High energy group adventures (5-10 People)</li>
                    <li>Full access at the Blue House</li>
                    <li>4 Special rides and attraction priority access</li>
                    <li>Complimentary snacks/lunch for all members</li>
                </ul>
                <a href="login.php" class="btn-select">Book Now</a>
            </div>

            <div class="ticket-card">
                <h3>Moonlight Pass</h3>
                <div class="price-tag">₱650</div>
                <ul>
                    <li>Nightlife exclusive tour for individual guests</li>
                    <li>Full Access at the Night Show</li>
                    <li>Inclusive snack and drink bundle</li>
                </ul>
                <a href="login.php" class="btn-select">Book Now</a>
            </div>

            <div class="ticket-card">
                <h3>Bluefin Pass</h3>
                <div class="price-tag">₱250</div>
                <ul>
                    <li>The "Starter" for most budget plans</li>
                    <li>Full Access at the Pearl Org floor</li>
                    <li>1 Digital photo souvenir</li>
                </ul>
                <a href="login.php" class="btn-select">Book Now</a>
            </div>

            <div class="ticket-card featured" style="border-color: #FF6B6B;">
                <div class="badge" style="background: #FF6B6B;">Best Rated for Couples</div>
                <h3>Sea Breeze Pass</h3>
                <div class="price-tag">₱800</div>
                <ul>
                    <li>Romantic, quiet, and highly recommended for 2 people</li>
                    <li>Full access to all evening exhibits</li>
                    <li>1 Complimentary drink at the "Deep Sea" Lounge</li>
                </ul>
                <a href="login.php" class="btn-select" style="background: #FF6B6B; color: white;">Book Now</a>
            </div>

            <div class="ticket-card">
                <h3>Golden Agers Pass</h3>
                <div class="price-tag">₱500</div>
                <ul>
                    <li>Comfort, accessibility, and respect (60+ People)</li>
                    <li>Full access at the Pearl Org floor</li>
                    <li>Personalized assistance throughout the tour</li>
                </ul>
                <a href="login.php" class="btn-select">Book Now</a>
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