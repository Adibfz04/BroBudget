<?php
include("config.php");

$id = $_GET['REGISTRATION_ID'] ?? null;

if ($id && is_numeric($id)) {
    $conn->begin_transaction();

    try {
        // First, delete from child table
        $stmt1 = $conn->prepare("DELETE FROM FINANCIAL_RECORD WHERE USER_ID = ?");
        $stmt1->bind_param("i", $id);
        $stmt1->execute();
        $stmt1->close();

        // Then, delete from parent table
        $stmt2 = $conn->prepare("DELETE FROM REGISTRATION WHERE REGISTRATION_ID = ?");
        $stmt2->bind_param("i", $id);
        $stmt2->execute();
        $stmt2->close();

        $conn->commit();

        echo "<script>alert('User deleted successfully.'); window.location.href='user-profile.php';</script>";
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Error deleting user: " . $conn->error . "'); window.location.href='user-profile.php';</script>";
    }
} else {
    echo "<script>alert('Invalid user ID.'); window.location.href='user-profile.php';</script>";
}
?>
