<?php
session_start();
include "config.php"; 

$id = $_SESSION['user_id'] ?? null;

if ($id) {
    $sql = "DELETE FROM REGISTRATION WHERE REGISTRATION_ID = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("i", $id);

    if ($stmt->execute()) {
        session_destroy();
        echo "<script>alert('Account deleted successfully.'); window.location.href='home.html';</script>";
    } else {
        echo "<script>alert('Error deleting account: " . $stmt->error . "'); window.location.href='my-profile.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('User not found.'); window.location.href='my-profile.php';</script>";
}
?>
