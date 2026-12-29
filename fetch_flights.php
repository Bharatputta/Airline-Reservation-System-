<?php
$apiKey = "your api key";

$url = "http://api.aviationstack.com/v1/flights?access_key=$apiKey&limit=5";

$response = file_get_contents($url);

if ($response === false) {
    die("API connection failed");
}

$data = json_decode($response, true);

echo "<pre>";
print_r($data);
echo "</pre>";

