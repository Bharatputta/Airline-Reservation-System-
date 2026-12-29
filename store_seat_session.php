<?php
session_start();

if (isset($_POST['seat'])) {
    $_SESSION['selected_seats'] = $_POST['seat'];
    $_SESSION['seat_price'] = $_POST['seat_price'];
    echo "saved";
} else {
    echo "no data";
}
?>