<?php
session_start();
require 'db_config.php';

// Check if user is logged in (optional, but good for tracking who sent what)
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$current_name = $_SESSION['full_name'] ?? 'Guest';
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Guest Feedback | Voyage Blue</title>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <script src="https://unpkg.com/lucide@latest"></script>
    <style>
        :root {
            --primary: #0ea5e9;
            --dark-bg: #0f172a;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
            background: #f0f9ff;
            display: flex;
            justify-content: center;
            align-items: center;
            min-height: 100vh;
            margin: 0;
        }

        .feedback-card {
            background: white;
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 10px 25px rgba(0,0,0,0.05);
            width: 100%;
            max-width: 500px;
            text-align: center;
        }

        .logo { font-size: 1.5rem; font-weight: 800; color: var(--primary); margin-bottom: 10px; }
        h1 { font-size: 1.5rem; color: var(--dark-bg); margin-bottom: 10px; }
        p { color: #64748b; margin-bottom: 30px; font-size: 0.95rem; }

        .star-rating {
            display: flex;
            flex-direction: row-reverse;
            justify-content: center;
            gap: 10px;
            margin-bottom: 25px;
        }

        .star-rating input { display: none; }

        .star-rating label {
            cursor: pointer;
            color: #e2e8f0;
            transition: 0.2s;
        }

        .star-rating label:hover,
        .star-rating label:hover ~ label,
        .star-rating input:checked ~ label {
            color: #f59e0b;
        }

        textarea {
            width: 100%;
            padding: 15px;
            border: 1px solid #e2e8f0;
            border-radius: 12px;
            font-family: inherit;
            resize: none;
            margin-bottom: 20px;
            outline: none;
        }

        textarea:focus { border-color: var(--primary); }

        .btn-submit {
            background: var(--primary);
            color: white;
            border: none;
            width: 100%;
            padding: 14px;
            border-radius: 12px;
            font-weight: 700;
            font-size: 1rem;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-submit:hover { background: #0284c7; transform: translateY(-2px); }
        
        .back-link { margin-top: 20px; display: block; color: #94a3b8; text-decoration: none; font-size: 0.85rem; }
    </style>
</head>
<body>

<div class="feedback-card">
    <div class="logo">Voyage Blue</div>
    <h1>Share Your Experience</h1>
    <p>How was your visit to the park today, <?php echo explode(' ', $current_name)[0]; ?>?</p>

    <form action="submit_feedback.php" method="POST">
        <div class="star-rating">
            <input type="radio" id="star5" name="rating" value="5" required/><label for="star5"><i data-lucide="star" style="width: 32px; height: 32px; fill: currentColor;"></i></label>
            <input type="radio" id="star4" name="rating" value="4" /><label for="star4"><i data-lucide="star" style="width: 32px; height: 32px; fill: currentColor;"></i></label>
            <input type="radio" id="star3" name="rating" value="3" /><label for="star3"><i data-lucide="star" style="width: 32px; height: 32px; fill: currentColor;"></i></label>
            <input type="radio" id="star2" name="rating" value="2" /><label for="star2"><i data-lucide="star" style="width: 32px; height: 32px; fill: currentColor;"></i></label>
            <input type="radio" id="star1" name="rating" value="1" /><label for="star1"><i data-lucide="star" style="width: 32px; height: 32px; fill: currentColor;"></i></label>
        </div>

        <textarea name="comment" rows="5" placeholder="Tell us what you liked or what we can improve..." required></textarea>
        
        <button type="submit" class="btn-submit">Submit Feedback</button>
    </form>

    <a href="index.php" class="back-link">← Back to Home</a>
</div>

<script>lucide.createIcons();</script>
</body>
</html>