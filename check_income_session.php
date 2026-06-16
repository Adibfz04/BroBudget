<?php
session_start();
echo isset($_SESSION['income']) ? 'true' : 'false';
?>
