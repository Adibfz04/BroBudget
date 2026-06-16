<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Use prepared statement
    $stmt = $conn->prepare("UPDATE ADMINS SET FIRSTNAME = ?, LASTNAME = ?, EMAIL = ?, PASSWORD = ? WHERE ADMIN_ID = ?");
    $stmt->bind_param("ssssi", $firstname, $lastname, $email, $hashed_password, $id);

    if ($stmt->execute()) {
        echo "<script>alert('Admin updated successfully!'); window.location.href = 'admin_profile.php';</script>";
    } else {
        echo "<script>alert('Update error: " . $stmt->error . "'); window.location.href = 'admin_profile.php';</script>";
    }

    $stmt->close();
}
?>
