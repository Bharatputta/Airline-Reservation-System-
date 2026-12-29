<?php
session_start();
include 'db.php';

// Check request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    die("Invalid request");
}

// Get data
$flight_id = $_SESSION['flight_id'] ?? 0;
$passenger_name = $_SESSION['passenger_name'] ?? 'Guest';

$selectedMeals = $_POST['selected_meals'] ?? '';
$mealTotal = $_POST['meal_total'] ?? 0;

// Validation
if (empty($selectedMeals)) {
    die("No meals selected");
}

// Convert JSON to array
$meals = json_decode($selectedMeals, true);

if (!$meals) {
    die("Invalid meal data");
}

// Ensure booking_id exists
if(empty($_SESSION['booking_id'])){
    die("Booking ID missing. Flow error!");
}

$booking_id = $_SESSION['booking_id'];

$stmt = $conn->prepare("
    INSERT INTO passenger_meals (booking_id, passenger_name, meal_name, price)
    VALUES (?, ?, ?, ?)
");

foreach ($meals as $meal) {
    $name = $meal['name'];
    $price = $meal['price'];

    $stmt->bind_param("sssi", $booking_id, $passenger_name, $name, $price);
    $stmt->execute();
}

// Save total in session
$_SESSION['meal_total'] = $mealTotal;
$_SESSION['selected_meals'] = $meals;

// Redirect to payment page
header("Location: payment.php");
exit();
?>