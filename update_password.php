<?php 
session_start();
include 'config.php';

$id = $_SESSION['user_id'];
$currentPw = $_POST['current_password'];
$newPw = $_POST['new_password'];

if (!$id) {
    die("User not logged in.");
}

// Get current password from database
$sql = "SELECT PASSWORD FROM REGISTRATION WHERE REGISTRATION_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows !== 1) {
    die("User not found.");
}

$row = $result->fetch_assoc();
$storedPw = $row['PASSWORD'];

// Correct password check
if (!password_verify($currentPw, $storedPw)) {
    echo "Current password is incorrect.";
    exit;
}

// Hash and update new password
$hashedNewPw = password_hash($newPw, PASSWORD_DEFAULT);

$updateSql = "UPDATE REGISTRATION SET PASSWORD = ? WHERE REGISTRATION_ID = ?";
$updateStmt = $conn->prepare($updateSql);
$updateStmt->bind_param("si", $hashedNewPw, $id);

if ($updateStmt->execute()) {
    echo "Password updated successfully.";
} else {
    echo "Failed to update password.";
}

$stmt->close();
$updateStmt->close();
$conn->close();
?>
