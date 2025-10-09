<?php
session_start();
if (!isset($_SESSION["user_pakar"])) {
	header("Location: ../loginpakar.php"); // Perbaiki path
	exit;
}

unset($_SESSION['user_pakar']);
header('location:../loginpakar.php'); // Perbaiki path
exit;
