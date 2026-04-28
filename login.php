<?php
session_start();

$error_message = "";
$success_message = "";

// 1. Check for errors from login_process.php
if (isset($_GET['success']) && $_GET['success'] == "account_created") {
    $success_message = "Registration successful! Please wait for an admin to approve your account.";
}

if (isset($_GET['error'])) {
    if ($_GET['error'] == "not_verified") {
        $error_message = "Your account is not verified. Please check your email for the code.";
    } 
    // MODIFIED: This matches the "pending" error sent from login_process.php
    elseif ($_GET['error'] == "pending_admin" || $_GET['error'] == "pending") {
        $error_message = "Your account is still pending. Please wait for an administrator to approve your access.";
    } 
    else {
        $error_message = "Invalid email or password. Please try again.";
    }
}

// 2. Check for success messages
if (isset($_GET['verified']) && $_GET['verified'] == 1) {
    $success_message = "Account verified successfully! You can now log in.";
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login | Voyage Blue</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0077C0;
            --dark-blue: #002D50;
            --light-blue: #F0F9FF;
            --text-gray: #4A4A4A;
            --white: #ffffff;
            --bg-footer: #F0F7FC;
            --card-bg: #f8fbfe; 
        }

        /* Error Message Styling */
        .error-box {
            background-color: #ffe6e6;
            color: #d93025;
            padding: 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #f5c6cb;
        }

        /* Success Message Styling */
        .success-box {
            background-color: #e6ffed;
            color: #28a745;
            padding: 12px;
            border-radius: 12px;
            font-size: 0.85rem;
            margin-bottom: 20px;
            text-align: center;
            border: 1px solid #c3e6cb;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background-color: #ffffff; 
            color: var(--text-gray);
            overflow-x: hidden;
        }

        /* --- Header --- */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 5%;
            background: var(--white);
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            position: relative;
            z-index: 10;
        }
        .logo { font-weight: 700; color: var(--primary-blue); font-size: 1.2rem; text-decoration: none; }

        /* --- Full Screen Slideshow Setup --- */
        .split-container {
            display: flex;
            min-height: 100vh; 
            width: 100%;
            position: relative;
        }

        .slideshow-side {
            position: absolute; 
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            z-index: 1;
            overflow: hidden;
        }

        .slide {
            position: absolute;
            width: 100%;
            height: 100%;
            opacity: 0;
            transition: opacity 1s ease-in-out;
            background-size: cover;
            background-position: center;
        }
        .slide.active { opacity: 1; }

        .slide-overlay {
            position: absolute;
            top: 50px; 
            left: 50px;
            color: white;
            text-shadow: 0 2px 15px rgba(0,0,0,0.8);
            z-index: 2;
            max-width: 500px;
        }
        
        .slide-overlay h1 {
            font-size: 3rem;
            margin-bottom: 10px;
        }

        /* --- Right Side: Form Area --- */
        .form-side {
            flex: 1;
            display: flex;
            align-items: center;
            justify-content: flex-end; 
            padding: 40px 10%; 
            position: relative;
            z-index: 5; 
            background-color: transparent; 
        }

        /* --- The Login Card --- */
        .login-card {
            width: 100%;
            max-width: 420px;
            background: var(--card-bg);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.2);
            border: 1px solid rgba(255, 255, 255, 0.3);
            backdrop-filter: blur(5px); 
        }

        h2 { color: var(--dark-blue); margin-bottom: 8px; font-weight: 700; }
        .subtitle { font-size: 0.9rem; color: #666; margin-bottom: 30px; }

        .form-group { margin-bottom: 20px; }
        
        label { 
            display: block; 
            font-size: 0.85rem; 
            margin-bottom: 8px; 
            color: var(--dark-blue);
            font-weight: 600;
        }

        input {
            width: 100%;
            padding: 14px;
            border: 1px solid #d0e0eb;
            border-radius: 12px;
            outline: none;
            transition: 0.3s;
            background: white;
        }

        input:focus { 
            border-color: var(--primary-blue); 
            box-shadow: 0 0 0 4px rgba(0, 119, 192, 0.1); 
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
            margin-top: 10px;
            font-size: 1rem;
        }

        .btn-login:hover { 
            background: var(--dark-blue); 
            transform: translateY(-1px);
        }

        .footer-text {
            margin-top: 25px;
            font-size: 0.9rem;
            text-align: center;
            color: #777;
        }

        .footer-text a {
            color: var(--primary-blue);
            text-decoration: none;
            font-weight: 600;
        }

        .back-home {
            display: block;
            text-align: center;
            margin-top: 20px;
            font-size: 0.8rem;
            color: #999;
            text-decoration: none;
        }

        /* --- Footer --- */
        footer { 
            background: var(--bg-footer); 
            padding: 60px 8% 30px; 
            border-top: 1px solid #ddecfa;
            position: relative;
            z-index: 10;
        }
        .footer-grid { display: grid; grid-template-columns: 2fr 1fr 1fr; gap: 40px; }
        @media (max-width: 768px) { .footer-grid { grid-template-columns: 1fr; } }
        
        @media (max-width: 900px) {
            .form-side { justify-content: center; padding: 40px 5%; }
            .slide-overlay { left: 20px; top: 20px; }
            .slide-overlay h1 { font-size: 2rem; }
        }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="logo">Voyage Blue</a>
    
</nav>

<div class="split-container">
    <div class="slideshow-side">
        <div class="slide active" style="background-image: url('images/dolphin.png');">
            <div class="slide-overlay">
                <h1>Dolphin Lagoon</h1>
                <p>Welcome back to the blue. Your aquatic adventure awaits.</p>
            </div>
        </div>
        <div class="slide" style="background-image: url('images/shark.png');">
            <div class="slide-overlay">
                <h1>The Abyss</h1>
                <p>Elite members get exclusive night-dive viewing access.</p>
            </div>
        </div>
        <div class="slide" style="background-image: url('images/fish.png');">
            <div class="slide-overlay">
                <h1>Jellyfish Cove</h1>
                <p>Login to view your saved conservation galleries.</p>
            </div>
        </div>
    </div>

    <div class="form-side">
        <div class="login-card">
            <h2>Member Login</h2>
            <p class="subtitle">Access your Voyage Elite dashboard and perks.</p>

            <?php if ($error_message): ?>
                <div class="error-box"><?php echo $error_message; ?></div>
            <?php endif; ?>

            <?php if ($success_message): ?>
                <div class="success-box"><?php echo $success_message; ?></div>
            <?php endif; ?>

            <form action="login_process.php" method="POST">
                <div class="form-group">
                    <label>Email Address</label>
                    <input type="email" name="email" placeholder="email@example.com" required>
                </div>

                <div class="form-group">
                    <label>Password</label>
                    <input type="password" name="password" placeholder="••••••••" required>
                </div>

                <button type="submit" class="btn-login">Sign In</button>
            </form>

            <div class="footer-text">
                New to Voyage Blue? <a href="register.php">Create Account</a>
            </div>

            <a href="index.php" class="back-home">← Return to Homepage</a>
        </div>
    </div>
</div>

<footer>
    <div class="footer-grid">
        <div>
            <div class="logo">Voyage Blue</div>
            <p style="margin-top:15px; font-size: 0.85rem;">Dedicated to the preservation and celebration of marine life through immersive experiences.</p>
        </div>
        <div>
            <h4 style="margin-bottom: 20px;">Discovery</h4>
            <p style="font-size: 0.85rem; margin-bottom: 8px;">Animal Exhibits</p>
            <p style="font-size: 0.85rem; margin-bottom: 8px;">Plan Your Visit</p>
        </div>
        <div>
            <h4 style="margin-bottom: 20px;">Contact</h4>
            <p style="font-size: 0.85rem;">walli@voyageblue.com</p>
            <p style="font-size: 0.85rem; margin-top:8px;">Cebu, Philippines</p>
        </div>
    </div>
    <p style="text-align:center; margin-top:40px; padding-top:20px; border-top:1px solid #ddecfa; font-size: 0.8rem; color: #999;">
        © 2026 Voyage Blue Amusement Park. All rights reserved.
    </p>
</footer>

<script>
    let currentSlide = 0;
    const slides = document.querySelectorAll('.slide');

    function nextSlide() {
        slides[currentSlide].classList.remove('active');
        currentSlide = (currentSlide + 1) % slides.length;
        slides[currentSlide].classList.add('active');
    }

    setInterval(nextSlide, 5000);
</script>

</body>
</html>