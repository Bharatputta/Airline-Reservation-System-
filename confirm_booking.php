<?php
include "db.php";

if (!isset($_POST['flight_id'])) {
    die("Flight ID missing");
}

$flight_id = $_POST['flight_id'];

// Insert booking (basic)
$sql = "INSERT INTO bookings (flight_id, booking_date)
        VALUES ($flight_id, NOW())";

mysqli_query($conn, $sql);

// Reduce seat count
mysqli_query(
    $conn,
    "UPDATE flights SET available_seats = available_seats - 1 WHERE id = $flight_id"
);

echo "Booking successful 🎉";
echo "<br><a href='search_flights.php'>Back to search</a>";
