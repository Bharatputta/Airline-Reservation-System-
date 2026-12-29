<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}

include "db.php";

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';
$date = $_GET['date'] ?? '';

// City to IATA mapping
$cityMap = [
    "New York" => "JFK",
    "London"   => "LHR",
    "Delhi"    => "DEL",
    "Mumbai"   => "BOM"
];

$from_iata = $cityMap[$from] ?? '';
$to_iata   = $cityMap[$to] ?? '';


echo "<h2>Available Flights</h2>";

/* ================================
   1️⃣ REAL-TIME FLIGHTS (API)
================================ */

$api_url = "http://api.aviationstack.com/v1/flights?access_key=597d23c926d6213e1cb491618c890e02
&dep_iata=$from_iata
&arr_iata=$to_iata
&limit=10";

$api_response = @file_get_contents($api_url);
$api_data = json_decode($api_response, true);

if (!empty($api_data['data'])) {

    echo "<h3>✈ Real-Time Flights</h3>";

    foreach ($api_data['data'] as $flight) {

        if (empty($flight['flight']['iata'])) continue;

        echo "<div style='border:1px solid #aaa;padding:10px;margin:10px'>";
        echo "<b>Airline:</b> " . $flight['airline']['name'] . "<br>";
        echo "<b>Flight No:</b> " . $flight['flight']['iata'] . "<br>";
        echo "<b>From:</b> " . $flight['departure']['airport'] . "<br>";
        echo "<b>To:</b> " . $flight['arrival']['airport'] . "<br>";
        echo "<b>Status:</b> " . $flight['flight_status'] . "<br>";

        echo "<a href='save_api_flight.php?flight_no="
            .$flight['flight']['iata']."'>Book Now</a>";

        echo "</div>";
    }
} else {
    echo "<p>No real-time flights found</p>";
}

/* ================================
   2️⃣ DATABASE FLIGHTS
================================ */


echo "<h3>🗂 Stored Flights</h3>";
$sql = "SELECT * FROM flights WHERE 1";

$sql = "SELECT * FROM flights WHERE available_seats > 0";

if ($from !== '') {
    $sql .= " AND from_city LIKE '%$from%'";
}
if ($to !== '') {
    $sql .= " AND to_city LIKE '%$to%'";
}
if ($date !== '') {
    $sql .= " AND flight_date = '$date'";
}

$result = mysqli_query($conn, $sql);

if ($result && mysqli_num_rows($result) > 0) {

    while ($row = mysqli_fetch_assoc($result)) {

        echo "<div style='border:1px solid #ccc;padding:10px;margin:10px'>";
        echo "<b>Airline:</b> {$row['airline']}<br>";
        echo "<b>Flight No:</b> {$row['flight_no']}<br>";
        echo "<b>From:</b> {$row['from_city']}<br>";
        echo "<b>To:</b> {$row['to_city']}<br>";
        echo "<b>Date:</b> {$row['flight_date']}<br>";
        echo "<b>Seats:</b> {$row['available_seats']}<br>";

        echo "<a href='book_flight.php?flight_id={$row['id']}'>Book Now</a>";
        echo "</div>";
    }

} else {
    echo "<p>No stored flights found</p>";
}
?>
