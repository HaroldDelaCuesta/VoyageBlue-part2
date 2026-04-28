<?php
// Database connection
$conn = new mysqli("localhost", "root", "", "voyageblue");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $memberID = $_POST['memberID'];
    
    // Check if member exists and is Elite
    $stmt = $conn->prepare("SELECT status FROM members WHERE membership_no = ?");
    $stmt->bind_param("s", $memberID);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($result->num_rows > 0) {
        $user = $result->fetch_assoc();
        if ($user['status'] == 'Elite') {
            echo json_encode(['success' => true, 'discount' => 67.50]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Status is not Elite.']);
        }
    } else {
        echo json_encode(['success' => false, 'message' => 'Invalid Membership ID.']);
    }
}
?>