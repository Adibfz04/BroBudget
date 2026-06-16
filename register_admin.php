<?php
session_start();
include("config.php");

$firstname = $_POST["firstname"];
$lastname = $_POST["lastname"];
$email = $_POST["email"];
$password = $_POST["password"];

// Hash the password
$hashed_password = password_hash($password, PASSWORD_DEFAULT);

// Use prepared statement to avoid SQL injection
$sql = "INSERT INTO ADMINS (FIRSTNAME, LASTNAME, EMAIL, PASSWORD) VALUES (?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("ssss", $firstname, $lastname, $email, $hashed_password);
    $result = $stmt->execute();

    if ($result) {
        $_SESSION['new_users'] = [
            'firstname'=> $firstname,
            'lastname'=> $lastname,
            'email'=> $email
        ];

        echo "<script>
            alert('Register admin successful.');
            window.location.href = 'admin_profile.php';
        </script>";
    } else {
        echo "<script>
            alert('Registration failed. Please try again...');
            window.location.href = 'register_admin.html';
        </script>";
    }

    $stmt->close();
} else {
    echo "<script>
        alert('SQL error: " . mysqli_error($conn) . "');
        window.location.href = 'register_admin.html';
    </script>";
}

$conn->close();
?>
