<?php
include("config.php");

$id = $_GET['ADMIN_ID'] ?? null;

if ($id && is_numeric($id)) {
    $conn->begin_transaction();

    try {
        $stmt = $conn->prepare("DELETE FROM ADMINS WHERE ADMIN_ID = ?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();

        $conn->commit();

        echo "<script>alert('Admin deleted successfully.'); window.location.href='admin_profile.php';</script>";
    } catch (Exception $e) {
        $conn->rollback();
        echo "<script>alert('Error deleting Admin: " . $conn->error . "'); window.location.href='admin_profile.php';</script>";
    }
} else {
    echo "<script>alert('Invalid admin ID.'); window.location.href='admin_profile.php';</script>";
}
?>
