<?php
$host = 'localhost';
$db = 'voyageblue'; // Ensure there are no extra spaces here // Your specific database name
$user = 'root';     // Default for XAMPP/WAMP
$pass = '';         // Default for XAMPP/WAMP is empty
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
     $pdo = new PDO($dsn, $user, $pass, $options);
} catch (\PDOException $e) {
     // If connection fails, show the error
     die("Connection failed: " . $e->getMessage());
}
?>