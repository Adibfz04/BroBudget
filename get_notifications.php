<?php
session_start();
include "config.php";

$email = $_SESSION['email'];

// Get the user's ID
$user_sql = "SELECT REGISTRATION_ID FROM REGISTRATION WHERE EMAIL = '$email'";
$user_result = $conn->query($user_sql);
$user = $user_result->fetch_assoc();
$user_id = $user['REGISTRATION_ID'];

// Get all complaints with replies
$notif_sql = "SELECT COMPLAINT_ID, DESCRIPTION, REPLY, DATE_TIME, IS_READ 
              FROM COMPLAINT 
              WHERE USER_ID = '$user_id' AND REPLY IS NOT NULL 
              ORDER BY DATE_TIME DESC";

$notif_result = $conn->query($notif_sql);
$notifications = [];

while ($row = $notif_result->fetch_assoc()) {
    $notifications[] = $row;
}

// Optionally mark all as read
$conn->query("UPDATE COMPLAINT SET IS_READ = 1 WHERE USER_ID = '$user_id' AND REPLY IS NOT NULL");

header('Content-Type: application/json');
echo json_encode($notifications);
?>
