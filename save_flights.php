<?php
include "db.php";

$apiKey = "your api key";

$url = "http://api.aviationstack.com/v1/flights?access_key=$apiKey&limit=5";

$response = file_get_contents($url);
$data = json_decode($response, true);

foreach ($data['data'] as $flight) {

    $flight_date = $flight['flight_date'];
    $status = $flight['flight_status'];
    $airline = $flight['airline']['name'] ?? '';
    $flight_no = $flight['flight']['iata'] ?? '';

    $dep_airport = $flight['departure']['airport'] ?? '';
    $dep_iata = $flight['departure']['iata'] ?? '';
    $arr_airport = $flight['arrival']['airport'] ?? '';
    $arr_iata = $flight['arrival']['iata'] ?? '';

    $dep_time = $flight['departure']['scheduled'] ?? null;
    $arr_time = $flight['arrival']['scheduled'] ?? null;

    $sql = "INSERT INTO flights 
    (flight_date, flight_status, airline_name, flight_number,
     departure_airport, departure_iata,
     arrival_airport, arrival_iata,
     departure_time, arrival_time)
    VALUES
    ('$flight_date','$status','$airline','$flight_no',
     '$dep_airport','$dep_iata',
     '$arr_airport','$arr_iata',
     '$dep_time','$arr_time')";

    mysqli_query($conn, $sql);
}

echo "Flights saved successfully";
?>
