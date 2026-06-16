<?php
session_start();
include "config.php";

// Make sure user is logged in
if (!isset($_SESSION['user_id'])) {
    echo "<script>alert('Unauthorized access.'); window.location.href='login_user.html';</script>";
    exit;
}

$userId = $_SESSION['user_id'];
$recordId = $_GET['RECORD_ID'] ?? null;

if ($recordId && is_numeric($recordId)) {
    // Check if this record belongs to the logged-in user
    $stmtCheck = $conn->prepare("SELECT * FROM FINANCIAL_RECORD WHERE RECORD_ID = ? AND USER_ID = ?");
    $stmtCheck->bind_param("ii", $recordId, $userId);
    $stmtCheck->execute();
    $result = $stmtCheck->get_result();

    if ($result->num_rows > 0) {
        // Proceed to delete
        $stmtDelete = $conn->prepare("DELETE FROM FINANCIAL_RECORD WHERE RECORD_ID = ?");
        $stmtDelete->bind_param("i", $recordId);

        if ($stmtDelete->execute()) {
            echo "<script>alert('Record deleted successfully.'); window.location.href='History.php';</script>";
        } else {
            echo "<script>alert('Error deleting record: " . $stmtDelete->error . "'); window.location.href='History.php';</script>";
        }

        $stmtDelete->close();
    } else {
        echo "<script>alert('Invalid record or unauthorized.'); window.location.href='History.php';</script>";
    }

    $stmtCheck->close();
} else {
    echo "<script>alert('Invalid request.'); window.location.href='History.php';</script>";
}
?>
