<?php
session_start();
include 'db.php';

$booking_id = $_POST['booking_id'];
$amount = $_POST['amount'];

$date = date("Y-m-d H:i:s");

$stmt = $conn->prepare("
INSERT INTO payments (booking_id, amount, payment_date, status)
VALUES (?, ?, ?, 'paid')
");

$stmt->bind_param("sis", $booking_id, $amount, $date);
$stmt->execute();

header("Location: success.php");
exit();
?>