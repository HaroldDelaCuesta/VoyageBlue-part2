<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Join Voyage Blue | Register</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0077C0;
            --dark-blue: #002D50;
            --light-blue: #F0F9FF;
            --accent-gold: #FFD700;
            --text-gray: #4A4A4A;
            --white: #ffffff;
            --bg-footer: #F0F7FC;
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: #f8fbfe;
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
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.05);
            position: relative;
            z-index: 10;
        }

        .logo {
            font-weight: 700;
            color: var(--primary-blue);
            font-size: 1.2rem;
            text-decoration: none;
        }

        /* --- Split Layout --- */
        .register-container {
            display: flex;
            min-height: 85vh;
            width: 100%;
        }

        /* --- Left Side: Slideshow --- */
        .slideshow-side {
            flex: 1.2;
            position: relative;
            overflow: hidden;
            display: none;
            /* Hidden on mobile */
        }

        @media (min-width: 900px) {
            .slideshow-side {
                display: block;
            }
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

        .slide.active {
            opacity: 1;
        }

        .slide-overlay {
            position: absolute;
            bottom: 50px;
            left: 50px;
            color: white;
            text-shadow: 0 2px 10px rgba(0, 0, 0, 0.5);
            z-index: 2;
        }

        /* --- Right Side: Form --- */
        .form-side {
            flex: 1;
            background: var(--white);
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 40px;
        }

        .form-box {
            width: 100%;
            max-width: 400px;
        }

        h2 {
            color: var(--dark-blue);
            margin-bottom: 10px;
        }

        p.subtitle {
            font-size: 0.9rem;
            margin-bottom: 30px;
            color: #777;
        }

        .form-group {
            margin-bottom: 15px;
        }

        label {
            display: block;
            font-size: 0.85rem;
            font-weight: 600;
            margin-bottom: 5px;
        }

        input {
            width: 100%;
            padding: 12px;
            border: 1px solid #ddd;
            border-radius: 8px;
            outline: none;
            transition: 0.3s;
        }

        input:focus {
            border-color: var(--primary-blue);
            box-shadow: 0 0 5px rgba(0, 119, 192, 0.1);
        }

        .btn-register {
            width: 100%;
            padding: 14px;
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 8px;
            font-weight: 700;
            cursor: pointer;
            margin-top: 10px;
        }

        /* --- Footer --- */
        footer {
            background: var(--bg-footer);
            padding: 40px 8%;
            border-top: 1px solid #ddecfa;
        }

        .footer-grid {
            display: grid;
            grid-template-columns: 2fr 1fr 1fr;
            gap: 40px;
        }
    </style>
</head>

<body>

    <nav>
        <a href="index.php" class="logo">Voyage Blue</a>
        <a href="login.php"
            style="text-decoration:none; color:var(--primary-blue); font-weight:600; font-size:0.9rem;">Sign In</a>
    </nav>

    <div class="register-container">
        <div class="slideshow-side">
            <div class="slide active" style="background-image: url('images/dolphin.png');">
                <div class="slide-overlay">
                    <h1>Dolphin Lagoon</h1>
                    <p>Experience the grace of our Pacific residents.</p>
                </div>
            </div>
            <div class="slide" style="background-image: url('images/shark.png');">
                <div class="slide-overlay">
                    <h1>Shark Frontier</h1>
                    <p>Meet the ocean's most misunderstood predators.</p>
                </div>
            </div>
            <div class="slide" style="background-image: url('images/fish.png');">
                <div class="slide-overlay">
                    <h1>Coral Gardens</h1>
                    <p>Vibrant life at every corner of the reef.</p>
                </div>
            </div>
        </div>

        <div class="form-side">
            <div class="form-box">
                <h2>Start Your Journey</h2>
                <p class="subtitle">Create an account to access Elite member benefits.</p>

                <form action="register_process.php" method="POST">
                    <div class="form-group">
                        <label>Full Name</label>
                        <input type="text" name="full_name" placeholder="Juan Dela Cruz" required>
                    </div>

                    <div class="form-group">
                        <label>Email Address</label>
                        <input type="email" name="email" placeholder="juan@example.com" required>
                    </div>

                    <div class="form-group">
                        <label>Create Password</label>
                        <input type="password" name="password" placeholder="••••••••" required>
                    </div>

                    <button type="submit" class="btn-register">Create Account</button>
                </form>

                <p style="text-align:center; margin-top:20px; font-size:0.85rem;">
                    Already have an account? <a href="login.php"
                        style="color:var(--primary-blue); font-weight:600; text-decoration:none;">Login here</a>
                </p>
            </div>
        </div>
    </div>

    <footer>
        <div class="footer-grid">
            <div>
                <div class="logo">Voyage Blue</div>
                <p style="margin-top:10px; font-size:0.8rem;">Connecting people to the wonder of the ocean.</p>
            </div>
            <div>
                <h5 style="margin-bottom:10px;">Quick Links</h5>
                <p style="font-size:0.8rem;">Membership Details</p>
                <p style="font-size:0.8rem;">Privacy Policy</p>
            </div>
            <div>
                <h5 style="margin-bottom:10px;">Help</h5>
                <p style="font-size:0.8rem;">Contact Support</p>
                <p style="font-size:0.8rem;">FAQ</p>
            </div>
        </div>
    </footer>

    <script>
        // Simple Slideshow Logic
        let currentSlide = 0;
        const slides = document.querySelectorAll('.slide');

        function nextSlide() {
            slides[currentSlide].classList.remove('active');
            currentSlide = (currentSlide + 1) % slides.length;
            slides[currentSlide].classList.add('active');
        }

        setInterval(nextSlide, 5000); // Change image every 5 seconds
    </script>

</body>

</html>