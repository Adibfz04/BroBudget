<?php
session_start();
include("config.php");

// Get form input
$firstname = $_POST["firstname"];
$lastname = $_POST["lastname"];
$email = $_POST["email"];
$phoneNum = $_POST["phoneNum"];
$password = $_POST["password"];

// Hash the password
$hashedPassword = password_hash($password, PASSWORD_DEFAULT);

// Prepare SQL
$sql = "INSERT INTO REGISTRATION (FIRSTNAME, LASTNAME, EMAIL, PHONE_NUM, PASSWORD) VALUES (?, ?, ?, ?, ?)";
$stmt = $conn->prepare($sql);

if ($stmt) {
    $stmt->bind_param("sssss", $firstname, $lastname, $email, $phoneNum, $hashedPassword);
    $result = $stmt->execute();

    if ($result) {
        // Store basic user info in session (no password)
        $_SESSION['new_users'] = [
            'firstname' => $firstname,
            'lastname' => $lastname,
            'email' => $email,
            'phoneNum' => $phoneNum
        ];

        echo "<script>
            alert('Registration successful. Please continue your login :)');
            window.location.href = 'login_user.html';
        </script>";
    } else {
        echo "<script>
            alert('Registration failed. Please try again...');
            window.location.href = 'register.html';
        </script>";
    }

    $stmt->close();
} else {
    echo "<script>
        alert('Database error: " . htmlspecialchars($conn->error, ENT_QUOTES) . "');
        window.location.href = 'register.html';
    </script>";
}

$conn->close();
?>
