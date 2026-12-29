<?php
session_start();

if (isset($_POST['meals'])) {
    $_SESSION['selected_meals'] = $_POST['meals'];
    $_SESSION['meal_total'] = $_POST['meal_total'];
}
?>