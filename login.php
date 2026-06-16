<?php
session_start();
include("config.php");

$conn = new mysqli($servername, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection Error!" . $conn->connect_error);
}

$email = $_POST['email'];
$password = $_POST['password'];

$sql = "SELECT * FROM REGISTRATION WHERE email = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("s",$email);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    $row = $result->fetch_assoc();

    $hashed_password = $row['PASSWORD'];
    $_SESSION['user_id'] = $row['REGISTRATION_ID'];

    if (password_verify($password,$hashed_password)) {
        $_SESSION['firstname'] = $row['FIRSTNAME']; 
        $_SESSION['lastname'] = $row['LASTNAME'];
        $_SESSION['email'] = $row['EMAIL'];   
        $_SESSION['numphone'] = $row['PHONE_NUM'];

        $firstname = htmlspecialchars($row['FIRSTNAME'], ENT_QUOTES);
        $lastname = htmlspecialchars($row['LASTNAME'], ENT_QUOTES);

        echo "<script>
            alert('Welcome $firstname $lastname!');
            window.location.href = 'start.html';
        </script>";
    } else {
        echo "<script>
            alert('Invalid email or password.'); 
            window.location.href = 'login_user.html';
        </script>";
    }
} else {
    echo "<script>
        alert('Invalid email or password.'); 
        window.location.href = 'login_user.html';
    </script>";
}

$conn->close();
?>


