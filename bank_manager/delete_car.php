<?php
session_start();
if (!isset($_SESSION['bank_manager'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

if (isset($_GET['id'])) {
    $car_id = $_GET['id'];
    $delete_query = "DELETE FROM car_inventory WHERE id = '$car_id'";
    
    if (mysqli_query($conn, $delete_query)) {
        header('Location: manage_cars.php?deleted=1');
    } else {
        echo "Error deleting car: " . mysqli_error($conn);
    }
}
?>
