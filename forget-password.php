<!-- TESTING -->
<?php
include "config.php";

$email = $_POST['email'];

$sql = "SELECT * FROM REGISTRATION WHERE EMAIL = '$email'";
$result = $conn -> query($sql)


?>