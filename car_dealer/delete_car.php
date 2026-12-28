<?php
session_start();
if (!isset($_SESSION['car_dealer'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

if (isset($_GET['id'])) {
    $car_id = $_GET['id'];

    // Delete car from database
    $delete_query = "DELETE FROM car_inventory WHERE id = '$car_id'";
    if (mysqli_query($conn, $delete_query)) {
        header('Location: car_dealer_dashboard.php?deleted=1');
        exit();
    } else {
        echo "Error deleting car: " . mysqli_error($conn);
    }
}
?>
