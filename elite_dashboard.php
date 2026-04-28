<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Elite Portal | Voyage Blue</title>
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
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        
        body { 
            font-family: 'Inter', sans-serif; 
            background: linear-gradient(135deg, #002D50 0%, #0077C0 100%);
            color: var(--text-gray);
            min-height: 100vh;
        }

        /* --- Header --- */
        nav {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 20px 5%;
            background: var(--white);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }
        .logo { font-weight: 700; color: var(--primary-blue); font-size: 1.2rem; text-decoration: none; }
        .nav-links a { color: var(--primary-blue); text-decoration: none; margin-left: 20px; font-weight: 600; font-size: 0.9rem; }

        .container { max-width: 1100px; margin: 40px auto; padding: 0 20px; }

        .welcome-header { color: white; margin-bottom: 30px; }

        /* --- Grid Layout --- */
        .dashboard-grid {
            display: grid;
            grid-template-columns: 350px 1fr;
            gap: 30px;
        }

        /* --- Schedule Section --- */
        .content-card {
            background: white;
            padding: 30px;
            border-radius: 24px;
            box-shadow: 0 10px 30px rgba(0,0,0,0.2);
        }

        .content-card h2 { color: var(--dark-blue); margin-bottom: 20px; font-size: 1.2rem; }

        .schedule-table {
            width: 100%;
            border-collapse: collapse;
        }

        .schedule-table th {
            text-align: left;
            padding: 12px;
            border-bottom: 2px solid var(--light-blue);
            color: var(--primary-blue);
            font-size: 0.85rem;
            text-transform: uppercase;
        }

        .schedule-table td {
            padding: 15px 12px;
            border-bottom: 1px solid #eee;
            font-size: 0.9rem;
        }

        .event-tag {
            padding: 4px 10px;
            background: var(--light-blue);
            color: var(--primary-blue);
            border-radius: 6px;
            font-weight: 600;
            font-size: 0.75rem;
        }

        /* --- Membership Card --- */
        .membership-card {
            background: #f8fbfe;
            padding: 30px;
            border-radius: 24px;
            height: 220px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            border: 1px solid #ddecfa;
        }

        .btn-discount {
            display: block;
            background: var(--dark-blue);
            color: white;
            text-align: center;
            padding: 15px;
            border-radius: 12px;
            text-decoration: none;
            font-weight: 700;
            margin-top: 20px;
        }

        @media (max-width: 900px) {
            .dashboard-grid { grid-template-columns: 1fr; }
        }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="logo">Voyage Blue</a>
    <div class="nav-links">
        <a href="logout.php">Sign Out</a>
    </div>
</nav>

<div class="container">
    <div class="welcome-header">
        <h1>Elite Member Portal</h1>
        <p>Your exclusive access to Voyage Blue.</p>
    </div>

    <div class="dashboard-grid">
        <div class="sidebar">
            <div class="membership-card">
                <div>
                    <p style="color: var(--primary-blue); font-weight: 800; font-size: 0.7rem; text-transform: uppercase;">Elite Member</p>
                    <h3 style="color: var(--dark-blue); margin-top: 10px;">Juan Dela Cruz</h3>
                </div>
                <p style="font-family: monospace; color: #999;">VB-ELITE-2026-88</p>
            </div>
            <a href="plan.php" class="btn-discount">Use 15% Discount</a>
        </div>

        <div class="content-card">
            <h2>Exclusive Elite Event Schedule</h2>
            <table class="schedule-table">
                <thead>
                    <tr>
                        <th>Time</th>
                        <th>Event</th>
                        <th>Location</th>
                        <th>Status</th>
                    </tr>
                </thead>
                <tbody>
                    <tr>
                        <td>08:30 AM</td>
                        <td><b>Private Sunrise Feeding</b></td>
                        <td>Dolphin Lagoon</td>
                        <td><span class="event-tag">Elite Only</span></td>
                    </tr>
                    <tr>
                        <td>11:00 AM</td>
                        <td><b>Behind-the-Glass Tour</b></td>
                        <td>The Abyss</td>
                        <td><span class="event-tag">VVIP</span></td>
                    </tr>
                    <tr>
                        <td>03:30 PM</td>
                        <td><b>Meet the Trainers</b></td>
                        <td>Marine Lab</td>
                        <td><span class="event-tag">Reservation Req.</span></td>
                    </tr>
                    <tr>
                        <td>06:00 PM</td>
                        <td><b>Elite Twilight Lounge</b></td>
                        <td>Sky Deck</td>
                        <td><span class="event-tag">Open Bar</span></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </div>
</div>

</body>
</html>