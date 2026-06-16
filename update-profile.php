<?php 
session_start();
include "config.php";

$id = $_SESSION['user_id'];
$firstname = $_POST['firstname'];
$lastname = $_POST['lastname'];
$email = $_POST['email'];
$phoneNum = trim($_POST['numphone']) !== '' ? $_POST['numphone'] : "NOT SET";

// Prepared statement to prevent SQL injection
$stmt = $conn->prepare("UPDATE REGISTRATION SET FIRSTNAME = ?, LASTNAME = ?, EMAIL = ?, PHONE_NUM = ? WHERE REGISTRATION_ID = ?");
$stmt->bind_param("ssssi", $firstname, $lastname, $email, $phoneNum, $id);

if ($stmt->execute()) {
    // Update session data
    $_SESSION['firstname'] = $firstname;
    $_SESSION['lastname'] = $lastname;
    $_SESSION['email'] = $email;
    $_SESSION['numphone'] = $phoneNum;

    echo "<script>alert('Update profile successful'); window.location.href = 'my-profile.php';</script>";
} else {
    $error = $stmt->error;
    echo "<script>alert('Update failed: " . addslashes($error) . "'); window.history.back();</script>";
}
?>
