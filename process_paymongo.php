<?php
session_start();
// Load the Composer autoloader
require 'vendor/autoload.php'; 

use Paymongo\PaymongoClient;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Collect data from the form
    $type = isset($_POST['ticket_type']) ? $_POST['ticket_type'] : 'General Admission';
    $total_price = (float)$_POST['amount']; // Total: (qty * unit_price)
    $quantity = (int)$_POST['quantity']; 
    
    // Calculate price for ONE item in cents
    $unit_price = $total_price / $quantity;
    $unit_price_in_cents = (int)round($unit_price * 100); 

    // API Key
    $apiKey = 'sk_test_WA1iR3tWf1ErF4DhSwQPF3mA';

    // --- DIRECT CURL REPLACEMENT ---
    $payload = [
        'data' => [
            'attributes' => [
                'send_email_receipt' => true,
                'show_description' => true,
                'show_line_items' => true,
                'description' => "Voyage Blue Ticket Purchase",
                'line_items' => [
                    [
                        'currency' => 'PHP',
                        'amount' => $unit_price_in_cents, 
                        'description' => $type,
                        'name' => $type,
                        'quantity' => $quantity 
                    ]
                ],
                'payment_method_types' => ['gcash', 'paymaya', 'card'],
                'success_url' => "http://localhost/VoyageBlue/success.php?type=" . urlencode($type) . "&price=" . $total_price . "&qty=" . $quantity,
                'cancel_url' => "http://localhost/VoyageBlue/ticket.php"
            ]
        ]
    ];

    $ch = curl_init('https://api.paymongo.com/v1/checkout_sessions');
    curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
    curl_setopt($ch, CURLOPT_POST, true);
    curl_setopt($ch, CURLOPT_POSTFIELDS, json_encode($payload));
    curl_setopt($ch, CURLOPT_HTTPHEADER, [
        'Content-Type: application/json',
        'Accept: application/json',
        'Authorization: Basic ' . base64_encode($apiKey)
    ]);

    $response = curl_exec($ch);
    $result = json_decode($response, true);
    curl_close($ch);

    // Redirect logic
    if (isset($result['data']['attributes']['checkout_url'])) {
        header("Location: " . $result['data']['attributes']['checkout_url']);
        exit();
    } else {
        echo "<h3>PayMongo Error</h3>";
        echo "<p style='color:red;'>Detail: " . htmlspecialchars($result['errors'][0]['detail'] ?? 'Unknown Error') . "</p>";
        // Uncomment below if you need to see the full raw error during testing
        // echo "<pre>"; print_r($result); echo "</pre>";
    }
    // --- END REPLACEMENT ---
}