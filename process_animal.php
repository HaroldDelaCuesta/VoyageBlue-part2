<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $species = $_POST['species'];
    $exhibit_name = $_POST['exhibit_name'];
    $description = $_POST['description'];

    // Handle Image Upload
    $target_dir = "uploads/exhibits/";
    if (!file_exists($target_dir)) mkdir($target_dir, 0777, true);
    
    $file_name = time() . "_" . basename($_FILES["animal_image"]["name"]);
    $target_file = $target_dir . $file_name;

    if (move_uploaded_file($_FILES["animal_image"]["tmp_name"], $target_file)) {
        $stmt = $pdo->prepare("INSERT INTO animals (species, exhibit_name, description, image_path) VALUES (?, ?, ?, ?)");
        $stmt->execute([$species, $exhibit_name, $description, $target_file]);
        header("Location: staff_dashboard.php?success=1");
    } else {
        echo "Error uploading image.";
    }
}
?>