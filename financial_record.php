<?php
session_start();
include 'config.php';

if (!isset($_SESSION['user_id'])) {
    echo "Not logged in!";
    exit();
}

mysqli_query($conn, "INSERT INTO report () VALUES ()");
$reportId = mysqli_insert_id($conn);
$_SESSION['report_id'] = $reportId;
 
$income = $_SESSION['income'];
$spending = $_SESSION['spending'];
$balance = $_SESSION['balance'];
$userId = $_SESSION['user_id']; 
$academicAmount = $_SESSION['categories']['academic'] ?? 0;
$foodAmount = $_SESSION['categories']['food'] ?? 0;
$transportAmount = $_SESSION['categories']['transport'] ?? 0;
$techAmount = $_SESSION['categories']['tech'] ?? 0;
$careAmount = $_SESSION['categories']['care'] ?? 0;

$sql = "INSERT INTO financial_record (INCOME, SPENDING, BALANCE, USER_ID, REPORT_ID, ACADEMIC_AMOUNT, FOOD_AMOUNT, TRANSPORT_AMOUNT, TECH_AMOUNT, CARE_AMOUNT) 
VALUES ('$income', '$spending', '$balance', '$userId', '$reportId','$academicAmount', '$foodAmount', '$transportAmount', '$techAmount', '$careAmount')";

if (mysqli_query($conn, $sql)) {
    unset($_SESSION['income']);
    unset($_SESSION['spending']);
    unset($_SESSION['balance']);
    unset($_SESSION['categories']);
    unset($_SESSION['top_spending']);
    unset($_SESSION['last_logged_category']);

    echo "<script>
                alert('Record saved successfully!');
                window.location.href = 'start.html';
        </script>";
} else {
    echo "Error: " . mysqli_error($conn);
}
?>
