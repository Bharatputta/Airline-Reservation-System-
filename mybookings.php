<?php
session_start();
include "db.php";

// Protect page
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// ONE correct SQL query (with payment status)
$sql = "
SELECT 
    b.id AS booking_id,
    f.flight_no,
    f.airline,
    f.from_city,
    f.to_city,
    f.flight_date,
    p.payment_status
FROM bookings b
JOIN flights f ON b.flight_id = f.id
LEFT JOIN payments p ON b.id = p.booking_id
WHERE b.user_id = $user_id
";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>My Bookings</title>
</head>
<body>

<h2>My Bookings</h2>

<a href="search_flights.php">Search Flights</a> |
<a href="logout.php">Logout</a>

<hr>

<?php
if (mysqli_num_rows($result) == 0) {
    echo "No bookings found.";
} else {
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<b>Booking ID:</b> " . $row['booking_id'] . "<br>";
        echo "<b>Flight No:</b> " . $row['flight_no'] . "<br>";
        echo "<b>Airline:</b> " . $row['airline'] . "<br>";
        echo "<b>From:</b> " . $row['from_city'] . "<br>";
        echo "<b>To:</b> " . $row['to_city'] . "<br>";
        echo "<b>Date:</b> " . $row['flight_date'] . "<br>";
        echo "<b>Payment Status:</b> " . ($row['payment_status'] ?? 'Pending') . "<br>";
        echo "<hr>";
    }
}
?>

</body>
</html>
