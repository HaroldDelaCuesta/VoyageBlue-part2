<?php
session_start();
require 'db_config.php';

// 1. Security Check
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php?msg=Please login to checkout");
    exit();
}

if (!isset($_POST['ticket_type'])) {
    header("Location: ticket.php");
    exit();
}

// 2. Fetch User Details
$user_id = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM members WHERE id = ?");
$stmt->execute([$user_id]);
$user = $stmt->fetch();

// 3. Get Ticket Data
$ticket_type = $_POST['ticket_type'];
$price = (float)$_POST['amount'];

// 4. Fetch Admin Events for the Calendar
$events = [];
try {
    // MODIFIED: Fetching 'description' as well for the popup
    $eventStmt = $pdo->query("SELECT title, event_date as start, event_description as description FROM admin_events");
    $events = $eventStmt->fetchAll(PDO::FETCH_ASSOC);
} catch (PDOException $e) {
    // Table might not exist yet, fallback to empty
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Complete Your Purchase | Voyage Blue</title>
    <link rel="icon" type="image/x-icon" href="assets/favicon.ico">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600;700&family=Space+Mono&display=swap" rel="stylesheet">
    
    <script src='https://cdn.jsdelivr.net/npm/fullcalendar@6.1.8/index.global.min.js'></script>
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
    <script src="https://unpkg.com/lucide@latest"></script>

    <script src="https://unpkg.com/@popperjs/core@2"></script>
    <script src="https://unpkg.com/tippy.js@6"></script>
    <link rel="stylesheet" href="https://unpkg.com/tippy.js@6/dist/tippy.css" />

    <style>
        :root {
            --primary-blue: #0077C0;
            --dark-blue: #002D50;
            --light-blue: #F0F9FF;
            --text-gray: #4A4A4A;
            --white: #ffffff;
        }

        * { box-sizing: border-box; margin: 0; padding: 0; }
        body { font-family: 'Inter', sans-serif; background: #f4f7f9; color: var(--text-gray); padding-bottom: 50px; }

        nav {
            display: flex; justify-content: space-between; align-items: center;
            padding: 20px 5%; background: rgba(255, 255, 255, 0.9);
            position: fixed; width: 100%; top: 0; z-index: 1000;
            border-bottom: 1px solid #eee; backdrop-filter: blur(5px);
        }
        .logo { font-weight: 700; color: var(--primary-blue); font-size: 1.2rem; text-decoration: none; }

        .checkout-wrapper {
            max-width: 1200px; margin: 120px auto 60px;
            display: grid; grid-template-columns: 1.2fr 0.8fr; gap: 30px; padding: 0 20px;
        }

        .panel {
            background: var(--white); padding: 30px; border-radius: 20px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.02); border: 1px solid #eef2f6; margin-bottom: 30px;
        }

        .ticket-visual {
            width: 100%; height: 200px; border-radius: 15px; margin-bottom: 25px;
            padding: 25px; color: white; position: relative; overflow: hidden;
            display: flex; flex-direction: column; justify-content: space-between;
            box-shadow: 0 10px 20px rgba(0,0,0,0.1);
            transition: all 0.5s ease;
        }

        .design-general { background: linear-gradient(135deg, #0077C0, #002D50); }
        .design-vip { background: linear-gradient(135deg, #1e1e1e, #434343); border: 1px solid #FFD700; }
        .design-family { background: linear-gradient(135deg, #059669, #064e3b); }

        .ticket-visual::after {
            content: ""; position: absolute; top: -50%; right: -20%;
            width: 300px; height: 300px; background: rgba(255,255,255,0.1);
            border-radius: 50%; pointer-events: none;
        }

        .ticket-header { display: flex; justify-content: space-between; align-items: flex-start; z-index: 1; }
        .ticket-chip { width: 40px; height: 30px; background: rgba(255,255,255,0.2); border-radius: 5px; }
        .ticket-type-label { font-size: 0.7rem; text-transform: uppercase; letter-spacing: 2px; font-weight: 700; opacity: 0.8; }
        
        .ticket-number { font-family: 'Space Mono', monospace; font-size: 1.2rem; z-index: 1; letter-spacing: 1px; }
        .ticket-footer { display: flex; justify-content: space-between; align-items: flex-end; z-index: 1; }
        .ticket-holder { font-size: 0.85rem; font-weight: 600; text-transform: uppercase; }

        #calendar { margin-top: 20px; font-size: 0.85rem; height: 450px; }
        #map { height: 250px; border-radius: 15px; margin-top: 20px; border: 1px solid #ddd; }

        .ticket-receipt { border: 2px dashed #ddecfa; padding: 20px; border-radius: 12px; margin-bottom: 30px; }
        .receipt-row { display: flex; justify-content: space-between; margin-bottom: 10px; }
        .receipt-total { 
            display: flex; justify-content: space-between; margin-top: 15px; padding-top: 15px; 
            border-top: 2px solid #eee; font-size: 1.5rem; font-weight: 800; color: var(--primary-blue);
        }

        .promo-box { background: #f8fafc; padding: 15px; border-radius: 12px; margin: 20px 0; border: 1px dashed #cbd5e1; }
        .promo-input-group { display: flex; gap: 10px; margin-top: 10px; }
        .promo-input { flex: 1; padding: 10px; border: 1px solid #ddd; border-radius: 8px; }
        .btn-apply { background: var(--dark-blue); color: white; border: none; padding: 0 15px; border-radius: 8px; cursor: pointer; }

        .btn-proceed {
            background: var(--primary-blue); color: white; width: 100%; padding: 18px;
            border: none; border-radius: 10px; font-size: 1.1rem; font-weight: 700;
            cursor: pointer; transition: 0.3s;
        }
        .btn-proceed:hover { background: var(--dark-blue); transform: translateY(-2px); }

        /* Custom styling for the popup */
        .tippy-box[data-theme~='voyage'] {
            background-color: var(--dark-blue);
            color: white;
            padding: 5px;
            border-radius: 8px;
            font-size: 0.8rem;
        }

        @media (max-width: 950px) { .checkout-wrapper { grid-template-columns: 1fr; } }
    </style>
</head>
<body>

<nav>
    <a href="index.php" class="logo">Voyage Blue</a>
    <div class="nav-links"><span style="font-size: 0.85rem; color: #999;">Secure Checkout</span></div>
</nav>

<div class="checkout-wrapper">
    <div class="left-col">
        <div class="panel">
            <h2 style="color: var(--dark-blue); display: flex; align-items: center; gap: 10px;">
                <i data-lucide="calendar-days"></i> Select Visit Date
            </h2>
            <div id="calendar"></div>
        </div>

        <div class="panel">
            <h2 style="color: var(--dark-blue); display: flex; align-items: center; gap: 10px;">
                <i data-lucide="map-pin"></i> Park Location
            </h2>
            <div id="map"></div>
        </div>
    </div>

    <div class="right-col">
        <div class="panel">
            <?php 
                $designClass = 'design-general';
                if(stripos($ticket_type, 'VIP') !== false) $designClass = 'design-vip';
                if(stripos($ticket_type, 'Family') !== false) $designClass = 'design-family';
            ?>
            <div class="ticket-visual <?php echo $designClass; ?>" id="ticket-card">
                <div class="ticket-header">
                    <div class="ticket-type-label"><?php echo htmlspecialchars($ticket_type); ?></div>
                    <div class="ticket-chip"></div>
                </div>
                <div class="ticket-number">VB-<?php echo strtoupper(substr(md5(time()), 0, 12)); ?></div>
                <div class="ticket-footer">
                    <div class="ticket-holder">
                        <small style="display:block; opacity:0.7; font-weight:400;">Guest Name</small>
                        <?php echo htmlspecialchars($user['full_name']); ?>
                    </div>
                    <i data-lucide="waves" style="opacity:0.5;"></i>
                </div>
            </div>

            <h2 style="font-size: 1.2rem; margin-bottom: 20px;">Order Summary</h2>
            
            <div class="ticket-receipt">
                <div class="receipt-row" style="align-items: center; margin: 10px 0;">
                    <span>Quantity:</span>
                    <div style="display: flex; align-items: center; gap: 15px; background: #f1f5f9; padding: 5px 15px; border-radius: 50px;">
                        <button type="button" onclick="updateQty(-1)" style="border:none; background:none; cursor:pointer; font-size: 1.2rem; color: var(--primary-blue); font-weight: bold;">−</button>
                        <span id="display-qty" style="font-weight: 700;">1</span>
                        <button type="button" onclick="updateQty(1)" style="border:none; background:none; cursor:pointer; font-size: 1.2rem; color: var(--primary-blue); font-weight: bold;">+</button>
                    </div>
                </div>

                <div class="promo-box">
                    <p style="font-size: 0.75rem; font-weight: 700;">PROMO CODE</p>
                    <div class="promo-input-group">
                        <input type="text" id="promo-code" class="promo-input" placeholder="e.g. VOYAGE10">
                        <button type="button" class="btn-apply" onclick="applyPromo()">Apply</button>
                    </div>
                    <p id="promo-msg" style="font-size: 0.7rem; margin-top: 5px;"></p>
                </div>

                <div class="receipt-row" id="discount-row" style="display: none; color: #15803d;">
                    <span>Member Discount:</span>
                    <strong id="discount-amt">-₱0.00</strong>
                </div>

                <div class="receipt-total">
                    <span>Total</span>
                    <span id="total-price-display">₱<?php echo number_format($price, 2); ?></span>
                </div>
            </div>

            <form action="process_paymongo.php" method="POST" id="checkout-form">
                <input type="hidden" name="ticket_type" value="<?php echo htmlspecialchars($ticket_type); ?>">
                <input type="hidden" name="amount" id="final-amount" value="<?php echo $price; ?>">
                <input type="hidden" name="quantity" id="final-qty" value="1">
                <input type="hidden" name="visit_date" id="selected-visit-date" value="" required>
                <button type="submit" class="btn-proceed" id="pay-btn" disabled title="Select a visit date first">
                    Complete Booking
                </button>
            </form>
        </div>
    </div>
</div>

<script>
    lucide.createIcons();

    // Map Init
    const map = L.map('map').setView([10.2975, 123.9619], 13);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png').addTo(map);
    L.marker([10.2975, 123.9619]).addTo(map).bindPopup('<b>Voyage Blue Park</b>').openPopup();

    // Calendar Init
    document.addEventListener('DOMContentLoaded', function() {
        const calendarEl = document.getElementById('calendar');
        const calendar = new FullCalendar.Calendar(calendarEl, {
            initialView: 'dayGridMonth',
            selectable: true,
            events: <?php echo json_encode($events); ?>,
            
            // MODIFIED: Added eventDidMount to handle the hover popups
            eventDidMount: function(info) {
                tippy(info.el, {
                    content: `<strong>${info.event.title}</strong><br>${info.event.extendedProps.description || 'No additional details.'}`,
                    allowHTML: true,
                    theme: 'voyage',
                    placement: 'top',
                });
            },

            dateClick: function(info) {
                document.querySelectorAll('.fc-daygrid-day').forEach(el => el.style.background = '');
                info.dayEl.style.background = '#e0f2fe';
                document.getElementById('selected-visit-date').value = info.dateStr;
                document.getElementById('pay-btn').disabled = false;
                document.getElementById('pay-btn').title = "Proceed to Pay";
            }
        });
        calendar.render();
    });

    // Pricing Logic
    const unitPrice = <?php echo $price; ?>;
    let currentQty = 1;
    let discount = 0;

    function updateQty(change) {
        currentQty += change;
        if (currentQty < 1) currentQty = 1;
        calculateTotal();
    }

    async function applyPromo() {
        const codeInput = document.getElementById('promo-code');
        const code = codeInput.value.toUpperCase();
        const msg = document.getElementById('promo-msg');
        
        if (!code) return;

        try {
            const response = await fetch('verify_promo.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/json' },
                body: JSON.stringify({ code: code })
            });

            const data = await response.json();

            if (data.success) {
                discount = (data.type === 'percentage') ? (data.value / 100) : data.value;
                msg.innerText = "✓ Promo Applied Successfully!";
                msg.style.color = "#15803d";
                codeInput.style.borderColor = "#15803d";
            } else {
                discount = 0;
                msg.innerText = "✗ " + data.message;
                msg.style.color = "#e11d48";
                codeInput.style.borderColor = "#e11d48";
            }
            calculateTotal();
        } catch (error) {
            console.error("Error verifying promo:", error);
        }
    }

    function calculateTotal() {
        let subtotal = currentQty * unitPrice;
        let discountValue = (discount < 1) ? (subtotal * discount) : discount;
        let finalTotal = subtotal - discountValue;

        document.getElementById('display-qty').innerText = currentQty;
        document.getElementById('total-price-display').innerText = '₱' + finalTotal.toLocaleString(undefined, {minimumFractionDigits: 2});
        
        document.getElementById('discount-row').style.display = discount > 0 ? 'flex' : 'none';
        document.getElementById('discount-amt').innerText = '-₱' + discountValue.toFixed(2);

        document.getElementById('final-qty').value = currentQty;
        document.getElementById('final-amount').value = finalTotal;
    }
</script>

</body>
</html>