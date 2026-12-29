<?php
function getUserMiles($conn, $user_id) {
    $result = $conn->query("
        SELECT SUM(f.distance) AS total_distance 
        FROM bookings b
        JOIN flights f ON b.flight_id = f.id
        WHERE b.user_id = '$user_id'
    ");

    $row = $result->fetch_assoc();
    return $row['total_distance'] ?? 0;
}

function getUserTier($miles) {
    if ($miles >= 20000) return "Platinum";
    elseif ($miles >= 10000) return "Gold";
    elseif ($miles >= 5000) return "Silver";
    else return "Basic";
}
?>