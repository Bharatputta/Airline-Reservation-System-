<?php
session_start();
include 'db.php';

// ✅ VALIDATION
if (!isset($_POST['flight_id']) || !isset($_POST['selected_seats']) || !isset($_POST['total_price'])) {
    die("Error: Flight data missing. Please go back and select flight again.");
}

$flight_id = $_POST['flight_id'];
$seats = explode(",", $_POST['selected_seats']);
$total_price = $_POST['total_price'];

// ✅ GENERATE UNIQUE BOOKING ID (NO DUPLICATE)
$booking_id = "AV" . time();

$passenger_name = $_SESSION['passenger_name'] ?? 'Passenger';
$meal = "None";

// ✅ GET FLIGHT DATA (VERY IMPORTANT)
$getFlight = $conn->prepare("SELECT from_city, to_city FROM flights WHERE id = ?");
$getFlight->bind_param("i", $flight_id);
$getFlight->execute();
$result = $getFlight->get_result();
$flightData = $result->fetch_assoc();

if (!$flightData) {
    die("Flight not found");
}

// SAVE cities in session
$_SESSION['from_city'] = $flightData['from_city'];
$_SESSION['to_city'] = $flightData['to_city'];

// ✅ LOOP SEATS
foreach ($seats as $seat) {

    // CHECK IF ALREADY BOOKED
    $check = $conn->prepare("
        SELECT id FROM passenger_seats 
        WHERE flight_id = ? AND seat_number = ?
    ");
    $check->bind_param("is", $flight_id, $seat);
    $check->execute();
    $res = $check->get_result();

    if ($res->num_rows > 0) {
        die("Seat already booked: " . $seat);
    }

    // INSERT SEAT
    $stmt = $conn->prepare("
        INSERT INTO passenger_seats
        (booking_id, flight_id, passenger_name, seat_number, meal, total_price)
        VALUES (?, ?, ?, ?, ?, ?)
    ");

    $stmt->bind_param("sisssd", $booking_id, $flight_id, $passenger_name, $seat, $meal, $total_price);
    $stmt->execute();
}

// ✅ SAVE EVERYTHING IN SESSION
$_SESSION['selected_seats'] = $_POST['selected_seats'];
$_SESSION['total_amount'] = $total_price;
$_SESSION['booking_id'] = $booking_id;
$_SESSION['flight_id'] = $flight_id;

// ✅ REDIRECT
header("Location: payment.php");
exit();
?>