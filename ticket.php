<?php
session_start();
require 'db_config.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buy Tickets | Voyage Blue</title>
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

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; line-height: 1.6; color: var(--text-gray); background: #fcfcfc; }
        
        /* --- Navigation Bar --- */
        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 5%; background: rgba(255, 255, 255, 0.9);
            position: fixed; width: 100%; top: 0; z-index: 1000;
            border-bottom: 1px solid #eee; backdrop-filter: blur(5px);
        }
        .logo { font-weight: 700; color: var(--primary-blue); font-size: 1.2rem; text-decoration: none; }
        .nav-links a { text-decoration: none; color: var(--text-gray); margin: 0 15px; font-size: 0.9rem; }
        
        /* --- Profile Dropdown --- */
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
        .btn-ticket { background: var(--primary-blue); color: white; padding: 10px 20px; border-radius: 5px; text-decoration: none; font-weight: 600; }

        /* --- Ticket Section (3 Columns) --- */
        .section-padding { padding: 120px 8% 80px; text-align: center; }
        
        .ticket-grid { 
        display: grid;
        grid-template-columns: repeat(3, 1fr); /* Forces 3 tickets per row */
        gap: 25px;
        padding: 20px;
        }

        .ticket-card {
            background: white; border: 1px solid #eee; padding: 40px 25px; border-radius: 15px;
            transition: 0.3s; display: flex; flex-direction: column; position: relative;
        }
        .ticket-card:hover { transform: translateY(-8px); box-shadow: 0 10px 25px rgba(0,0,0,0.05); border-color: var(--primary-blue); }
        
        .price-tag { font-size: 2.5rem; font-weight: 800; color: #1a1a1a; margin: 15px 0; }
        .ticket-card h3 { color: var(--primary-blue); font-size: 1.1rem; text-transform: uppercase; letter-spacing: 1px; }
        
        .ticket-card ul { list-style: none; text-align: left; margin: 20px 0; flex-grow: 1; font-size: 0.9rem; }
        .ticket-card li { margin-bottom: 12px; display: flex; align-items: flex-start; }
        .ticket-card li::before { content: "✓"; color: var(--primary-blue); margin-right: 10px; font-weight: bold; }
        
        .btn-submit { 
            background: #f0f0f0; color: #333; padding: 14px; border-radius: 8px; 
            border: none; font-weight: 700; cursor: pointer; transition: 0.3s; width: 100%;
        }
        .featured { border: 2px solid var(--primary-blue); background: #fdfdff; }
        .featured .btn-submit { background: var(--primary-blue); color: white; }
        
        .badge { 
            position: absolute; top: -12px; left: 50%; transform: translateX(-50%); 
            background: var(--primary-blue); color: white; padding: 4px 18px; 
            border-radius: 20px; font-size: 0.8rem; font-weight: 600;
        }

        /* Responsive Fix: Switch to 1 column on mobile */
        @media (max-width: 1024px) { .ticket-grid { grid-template-columns: repeat(2, 1fr); } }
        @media (max-width: 768px) { .ticket-grid { grid-template-columns: 1fr; } }

        /* --- Footer --- */
        footer { background: var(--bg-footer); padding: 80px 8% 30px; border-top: 1px solid #ddecfa; font-size: 0.9rem; margin-top: 50px; }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr 1fr; gap: 40px; }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="logo">Voyage Blue</a>
    <div class="nav-links">
        <a href="exhibits.php">Exhibits</a><a href="experiences.php">Experiences</a><a href="conservation.php">Conservation</a><a href="plan.php">Plan Your Visit</a>
    </div>
    <div style="display: flex; align-items: center;">
        <?php if (!empty($_SESSION['user_id'])): ?>
            <div class="profile-container">
                <a class="btn-profile">👤 Profile ▾</a>
                <div class="profile-dropdown">
                    <a href="user_dashboard.php">My Account</a>
                    <a href="logout.php" style="color: #d93025;">Logout</a>
                </div>
            </div>
        <?php else: ?>
            <a href="login.php" style="text-decoration:none; color:var(--primary-blue); margin-right:20px; font-weight:600;">Login</a>
        <?php endif; ?>
        <a href="ticket.php" class="btn-ticket" style="margin-left: 10px;">Buy Tickets</a>
    </div>
</nav>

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
            <form action="checkout.php" method="POST">
                <input type="hidden" name="ticket_type" value="AQUALAND PASS">
                <input type="hidden" name="amount" value="450">
                <button type="submit" class="btn-submit">Select</button>
            </form>
        </div>

        <div class="ticket-card featured">
            <div class="badge">Most Popular</div>
            <h3>Blue Hour Pass</h3>
            <div class="price-tag">₱2,500</div>
            <ul>
                <li>High energy group adventures (5-10 People)</li>
                <li>Full access at the Blue House</li>
                <li>4 Special rides & attraction priority access</li>
                <li>Complimentary snacks/lunch for all members</li>
            </ul>
            <form action="checkout.php" method="POST">
                <input type="hidden" name="ticket_type" value="BLUE HOUR PASS">
                <input type="hidden" name="amount" value="2500">
                <button type="submit" class="btn-submit">Select</button>
            </form>
        </div>

        <div class="ticket-card">
            <h3>Moonlight Pass</h3>
            <div class="price-tag">₱650</div>
            <ul>
                <li>Nightlife exclusive tour for individual guests</li>
                <li>Full Access at the Night Show</li>
                <li>Inclusive snack and drink bundle</li>
            </ul>
            <form action="checkout.php" method="POST">
                <input type="hidden" name="ticket_type" value="MOONLIGHT PASS">
                <input type="hidden" name="amount" value="650">
                <button type="submit" class="btn-submit">Select</button>
            </form>
        </div>

        <div class="ticket-card">
            <h3>Bluefin Pass</h3>
            <div class="price-tag">₱250</div>
            <ul>
                <li>The "Starter" for most budget plans</li>
                <li>Full Access at the Pearl Org floor</li>
                <li>1 Digital photo souvenir</li>
            </ul>
            <form action="checkout.php" method="POST">
                <input type="hidden" name="ticket_type" value="BLUEFIN PASS">
                <input type="hidden" name="amount" value="250">
                <button type="submit" class="btn-submit">Select</button>
            </form>
        </div>

        <div class="ticket-card featured" style="border-color: var(--accent-pink);">
            <div class="badge" style="background: var(--accent-pink);">Best Rated for Couples</div>
            <h3>Sea Breeze Pass</h3>
            <div class="price-tag">₱800</div>
            <ul>
                <li>Romantic, quiet, for 2 people</li>
                <li>Full access to all evening exhibits</li>
                <li>1 Complimentary drink at "Deep Sea" Lounge</li>
            </ul>
            <form action="checkout.php" method="POST">
                <input type="hidden" name="ticket_type" value="SEA BREEZE PASS">
                <input type="hidden" name="amount" value="800">
                <button type="submit" class="btn-submit" style="background: var(--accent-pink); color: white;">Select</button>
            </form>
        </div>

        <div class="ticket-card">
            <h3>Golden Agers Pass</h3>
            <div class="price-tag">₱500</div>
            <ul>
                <li>Comfort and respect (60+ People)</li>
                <li>Full access at the Pearl Org floor</li>
                <li>Personalized assistance throughout the tour</li>
            </ul>
            <form action="checkout.php" method="POST">
                <input type="hidden" name="ticket_type" value="GOLDEN AGERS PASS">
                <input type="hidden" name="amount" value="500">
                <button type="submit" class="btn-submit">Select</button>
            </form>
        </div>
    </div>
</section>

<footer>
    <div class="footer-grid">
        <div>
            <div class="logo">Voyage Blue</div>
            <p style="margin-top:15px;">Inspiring conservation through education and research.</p>
        </div>
        <div><h4>Visit</h4><ul><li>Hours & Location</li><li>Accessibility</li></ul></div>
        <div><h4>Learn</h4><ul><li>Our Animals</li><li>Conservation</li></ul></div>
        <div><h4>Support</h4><ul><li>Membership</li><li>Donate</li></ul></div>
    </div>
    <p style="text-align:center; margin-top:40px; padding-top:20px; color: #999;">
        © <?php echo date("Y"); ?> Voyage Blue Amusement Park. All rights reserved.
    </p>
</footer>

</body>
</html>