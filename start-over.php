<?php
session_start();
unset($_SESSION['income']);
unset($_SESSION['spending']);
unset($_SESSION['balance']);

unset($_SESSION['categories']['academic']);
unset($_SESSION['categories']['food']);
unset($_SESSION['categories']['transport']);
unset($_SESSION['categories']['tech']);
unset($_SESSION['categories']['care']);

header("Location: start.html")
?>