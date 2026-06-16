<?php
session_start();
include('config.php');

$id = $_SESSION['user_id'];
$complaint = $_POST['complaint'];
$sql = "INSERT INTO COMPLAINT(DESCRIPTION,USER_ID) 
        VALUES ('$complaint','$id')";
 
// Send SQL Command
$sendsql = mysqli_query($conn, $sql);

// Check result
if ($sendsql) {
    echo "<script> alert('We will review it really soon.'); window.location.href = 'my-profile.php';</script>";
} else {
    echo "<script> alert('Submission failed. Please try again...". mysqli_error($conn)."'); window.location.href = 'complaint.php';</script>";
}
?>