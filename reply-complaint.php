<?php
include "config.php";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $complaintId = $_POST['complaint_id'];
    $reply = trim($_POST['reply']);

    $stmt = $conn->prepare("UPDATE COMPLAINT SET REPLY = ? WHERE COMPLAINT_ID = ?");
    $stmt->bind_param("si", $reply, $complaintId);

    if ($stmt->execute()) {
        echo "<script>alert('Complaint replied'); window.location.href = 'admin-complaint.php';</script>";
    } else {
        echo "<script>alert('Error updating reply'); window.location.href = 'admin-complaint.php'";
    }
}
?>
