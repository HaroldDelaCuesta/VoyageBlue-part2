<?php
session_start();
require 'db_config.php';

$error = "";
$success = "";

// Get email from URL (passed from register_process.php)
$email = isset($_GET['email']) ? $_GET['email'] : '';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user_otp = $_POST['otp'];
    $user_email = $_POST['email'];

    // Check if the code matches the email in the database
    $stmt = $pdo->prepare("SELECT id FROM members WHERE email = ? AND verification_code = ?");
    $stmt->execute([$user_email, $user_otp]);
    $user = $stmt->fetch();

    if ($user) {
        // Code matches! Mark user as verified and clear the code
        $update = $pdo->prepare("UPDATE members SET is_verified = 1, verification_code = NULL WHERE id = ?");
        $update->execute([$user['id']]);
        
        // Redirect to login with success message
        header("Location: login.php?verified=1");
        exit();
    } else {
        $error = "Invalid verification code. Please check your email.";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Verify Account | Voyage Blue</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&display=swap" rel="stylesheet">
    <style>
        :root {
            --primary-blue: #0077C0;
            --dark-blue: #002D50;
            --light-blue: #F0F9FF;
            --text-gray: #4A4A4A;
            --white: #ffffff;
            --card-bg: #f8fbfe;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #F0F9FF 0%, #ffffff 100%);
            height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            color: var(--text-gray);
        }

        .verify-card {
            width: 100%;
            max-width: 400px;
            background: var(--card-bg);
            padding: 40px;
            border-radius: 24px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.1);
            border: 1px solid rgba(0, 119, 192, 0.1);
            text-align: center;
        }

        .logo { font-weight: 700; color: var(--primary-blue); font-size: 1.5rem; text-decoration: none; margin-bottom: 20px; display: block; }
        h2 { color: var(--dark-blue); margin-bottom: 10px; }
        p { font-size: 0.9rem; color: #666; margin-bottom: 25px; line-height: 1.5; }

        .otp-input {
            width: 100%;
            padding: 15px;
            border: 2px solid #d0e0eb;
            border-radius: 12px;
            font-size: 1.5rem;
            letter-spacing: 8px;
            text-align: center;
            outline: none;
            transition: 0.3s;
            margin-bottom: 20px;
        }

        .otp-input:focus { border-color: var(--primary-blue); box-shadow: 0 0 0 4px rgba(0, 119, 192, 0.1); }

        .btn-verify {
            width: 100%;
            padding: 14px;
            background: var(--primary-blue);
            color: white;
            border: none;
            border-radius: 12px;
            font-weight: 700;
            cursor: pointer;
            transition: 0.3s;
        }

        .btn-verify:hover { background: var(--dark-blue); transform: translateY(-1px); }

        .error-msg {
            color: #d93025;
            background: #ffe6e6;
            padding: 10px;
            border-radius: 8px;
            font-size: 0.85rem;
            margin-bottom: 20px;
        }
    </style>
</head>
<body>

<div class="verify-card">
    <a href="index.php" class="logo">Voyage Blue</a>
    <h2>Check your email</h2>
    <p>We sent a 6-digit verification code to <br><strong><?php echo htmlspecialchars($email); ?></strong></p>

    <?php if ($error): ?>
        <div class="error-msg"><?php echo $error; ?></div>
    <?php endif; ?>

    <form action="verify.php" method="POST">
        <input type="hidden" name="email" value="<?php echo htmlspecialchars($email); ?>">
        <input type="text" name="otp" class="otp-input" placeholder="000000" maxlength="6" required autofocus>
        
        <button type="submit" class="btn-verify">Verify Account</button>
    </form>

    <p style="margin-top: 25px; font-size: 0.8rem;">
        Didn't receive the code? <a href="register.php" style="color: var(--primary-blue); text-decoration: none; font-weight: 600;">Try registering again</a>
    </p>
</div>

</body>
</html>