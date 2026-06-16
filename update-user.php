<?php
include("config.php");

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $id = $_POST['id'];
    $firstname = $_POST['firstname'];
    $lastname = $_POST['lastname'];
    $email = $_POST['email'];
    $phoneNum = $_POST['phoneNum'];
    $password = $_POST['password'];

    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    $stmt = $conn->prepare("UPDATE REGISTRATION SET FIRSTNAME=?, LASTNAME=?, EMAIL=?, PHONE_NUM=?, PASSWORD=? WHERE REGISTRATION_ID=?"); 
    $stmt->bind_param("sssssi",$firstname,$lastname,$email,$phoneNum,$hashed_password,$id);

    if ($stmt->execute()) {
        echo "<script>alert('User updated successfully!'); window.location.href = 'user-profile.php';</script>";
    } else {
        echo "Update error: " . mysqli_error($conn);
    }

    $stmt->close();
}
?>
