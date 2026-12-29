<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "airline_reservation";

$conn = mysqli_connect("127.0.0.1", "root", "", "airline_reservation", 3307);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
?>