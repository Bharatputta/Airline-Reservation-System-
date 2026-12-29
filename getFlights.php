<?php
header("Content-Type: application/json");
include "db.php";

$from = $_GET['from'] ?? '';
$to   = $_GET['to'] ?? '';
$date = $_GET['date'] ?? '';

$flights = [];

/* =====================
   CITY TO IATA MAP
===================== */
$cityToIata = [
    "New York" => "JFK",
    "London"   => "LHR",
    "Delhi"    => "DEL",
    "Mumbai"   => "BOM"
];

$dep_iata = $cityToIata[$from] ?? '';
$arr_iata = $cityToIata[$to] ?? '';

/* =====================
   API FLIGHTS
===================== */

$apiKey = "your api key"; // no spaces, no enter

if ($dep_iata && $arr_iata) {

    $url = "https://api.aviationstack.com/v1/flights?access_key=$apiKey&dep_iata=$dep_iata&arr_iata=$arr_iata&limit=5";

    $response = file_get_contents($url);

    if ($response !== FALSE) {

        $apiData = json_decode($response, true);

        if (!empty($apiData['data'])) {

            foreach ($apiData['data'] as $f) {
                $flights[] = [
                    "airline"   => $f['airline']['name'] ?? 'Unknown',
                    "flight_no" => $f['flight']['iata'] ?? '',
                    "from"      => $from,
                    "to"        => $to,
                    "date"      => $f['departure']['scheduled'] ?? '',
                    "source"    => "API"
                ];
            }

        }
    }
}

/* =====================
   DB FLIGHTS
===================== */

$sql = "SELECT * FROM flights 
        WHERE from_city='$from' 
        AND to_city='$to' 
        AND available_seats > 0";

$result = mysqli_query($conn, $sql);

while ($row = mysqli_fetch_assoc($result)) {
    $flights[] = [
        "id"        => $row['id'],
        "airline"   => $row['airline'],
        "flight_no" => $row['flight_no'],
        "from"      => $row['from_city'],
        "to"        => $row['to_city'],
        "date"      => $row['flight_date'],
        "seats"     => $row['available_seats'],
        "source"    => "DB"
    ];
}

echo json_encode($flights);
