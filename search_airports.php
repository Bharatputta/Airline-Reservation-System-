<?php
include "db.php";

if(isset($_GET['query'])) {

    $search = $_GET['query'];

    $stmt = $conn->prepare("
        SELECT airport_name, city, country, iata_code 
        FROM airports
        WHERE airport_name LIKE ?
        OR city LIKE ?
        OR iata_code LIKE ?
        ORDER BY city ASC
        LIMIT 10
    ");

    $like = "%$search%";
    $stmt->bind_param("sss", $like, $like, $like);
    $stmt->execute();

    $result = $stmt->get_result();

    while($row = $result->fetch_assoc()) {
        echo "
        <div class='airport-item p-3 hover:bg-gray-100 cursor-pointer'
             data-iata='{$row['iata_code']}'>
            <strong>{$row['city']} ({$row['iata_code']})</strong><br>
            <small>{$row['airport_name']}, {$row['country']}</small>
        </div>
        ";
    }
}
?>