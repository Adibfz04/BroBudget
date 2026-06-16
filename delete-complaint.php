<?php
include 'config.php';

// Make sure the ID exists in the GET parameters
if (isset($_GET['complaint_id']) && is_numeric($_GET['complaint_id'])) {
    $complaint_id = intval($_GET['complaint_id']);

    // Prepare the SQL statement
    $stmt = $conn->prepare("DELETE FROM complaint WHERE COMPLAINT_ID = ?");
    $stmt->bind_param("i", $complaint_id);

    if ($stmt->execute()) {
        echo "<script>alert('Complaint deleted successfully.'); window.location.href='admin-complaint.php';</script>";
    } else {
        echo "<script>alert('Error deleting complaint: " . $stmt->error . "'); window.location.href='admin-complaint.php';</script>";
    }

    $stmt->close();
} else {
    echo "<script>alert('Invalid complaint ID.'); window.location.href='admin-complaint.php';</script>";
}

$conn->close();
?>
