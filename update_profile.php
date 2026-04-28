<?php
session_start();
require 'db_config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_SESSION['user_id'])) {
    $userId = $_SESSION['user_id'];
    $fullName = $_POST['full_name'];
    $email = $_POST['email'];
    
    // 1. Handle File Upload
    if (isset($_FILES['profile_image']) && $_FILES['profile_image']['error'] == 0) {
        $targetDir = "images/profiles/";
        
        // Create the folder if it doesn't exist
        if (!file_exists($targetDir)) { 
            mkdir($targetDir, 0777, true); 
        }
        
        $fileExtension = pathinfo($_FILES['profile_image']['name'], PATHINFO_EXTENSION);
        $fileName = "admin_" . $userId . "_" . time() . "." . $fileExtension;
        $targetFile = $targetDir . $fileName;
        
        if (move_uploaded_file($_FILES['profile_image']['tmp_name'], $targetFile)) {
            // Update the profile picture path in the database
            $stmt = $pdo->prepare("UPDATE members SET profile_pic = ? WHERE id = ?");
            $stmt->execute([$targetFile, $userId]);

            // UPDATE SESSION IMAGE: This fixes the top-right nav picture
            $_SESSION['profile_pic'] = $targetFile;
        }
    }

    // 2. Update Name and Email in Database
    $stmt = $pdo->prepare("UPDATE members SET full_name = ?, email = ? WHERE id = ?");
    $stmt->execute([$fullName, $email, $userId]);

    // UPDATE SESSION NAME: This fixes the "Leon S. Kennedy" text in the nav
    $_SESSION['full_name'] = $fullName;

    // 3. Redirect back to settings with a success flag
    header("Location: admin_settings.php?success=1");
    exit();
}
?>