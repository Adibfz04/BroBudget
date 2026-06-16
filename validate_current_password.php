<?php
session_start();
include "config.php";

if ($_SERVER["REQUEST_METHOD"] === "POST") {
    if (empty($_POST["current_password"])) {
        echo "missing password";
        exit;
    }

    $email = $_SESSION["email"];
    $currentPassword = $_POST["current_password"];

    // Use prepared statement
    $sql = "SELECT PASSWORD FROM REGISTRATION WHERE EMAIL = ?";
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result && $result->num_rows > 0) {
        $row = $result->fetch_assoc();

        // Verify using password_verify
        if (password_verify($currentPassword, $row['PASSWORD'])) {
            echo "valid";
        } else {
            echo "invalid";
        }
    } else {
        echo "user not found";
    }

    $stmt->close();
}
$conn->close();
?>
