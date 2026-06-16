<?php
session_start();
include("config.php");

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection Error!" . $conn->connect_error);
}

$admin_id = $_POST["admin_id"];
$password = $_POST["password"];

// Only check by ADMIN_ID
$sql = "SELECT * FROM admins WHERE ADMIN_ID = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s", $admin_id);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows === 1) {
    $row = $result->fetch_assoc();
    
    // Get hashed password from DB
    $hashedPassword = $row['PASSWORD'];

    // Verify the entered password against the hashed one
    if (password_verify($password, $hashedPassword)) {
        $firstname = $row['FIRSTNAME'];
        $lastname = $row['LASTNAME'];

        $_SESSION['admin_firstname'] = $firstname;
        $_SESSION['admin_lastname'] = $lastname;
        $_SESSION['admin_id'] = $admin_id;

        echo "<script>
            alert('Welcome, " . htmlspecialchars($firstname, ENT_QUOTES) . " " . htmlspecialchars($lastname, ENT_QUOTES) . "!');
            window.location.href = 'adminpage.php';
        </script>";
    } else {
        // Password is incorrect
        echo "<script>
            alert('Invalid password.');
            window.location.href = 'login_admin_page.php';
        </script>";
    }
} else {
    // No user found
    echo "<script>
        alert('Admin ID not found.');
        window.location.href = 'login_admin_page.php';
    </script>";
}
?>
