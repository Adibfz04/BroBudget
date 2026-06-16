<?php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    $email = $_POST['email'];
    $newPassword = $_POST['new_password'];

    // Check if the email exists first
    $checkSql = "SELECT * FROM REGISTRATION WHERE EMAIL = ?";
    $checkStmt = $conn->prepare($checkSql);
    $checkStmt->bind_param("s", $email);
    $checkStmt->execute();
    $result = $checkStmt->get_result();

    if ($result->num_rows === 0) {
        echo "<script>alert('Email not found. Please try again.'); window.location.href='login_admin_page.php';</script>";
        exit;
    }

    // Email exists, proceed with password update
    $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
    $updateSql = "UPDATE REGISTRATION SET PASSWORD = ? WHERE EMAIL = ?";
    $updateStmt = $conn->prepare($updateSql);
    $updateStmt->bind_param("ss", $hashedPassword, $email);

    if ($updateStmt->execute()) {
        echo "<script>alert('Password reset successfully!'); window.location.href='login_user.html';</script>";
    } else {
        echo "<script>alert('Error resetting password.'); window.location.href='login_user.html';</script>";
    }

    $checkStmt->close();
    $updateStmt->close();
}
?>
