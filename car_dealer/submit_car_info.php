<?php
session_start();

// Ensure the car dealer is logged in
if (!isset($_SESSION['car_dealer'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $car_company = $_POST['car_company'];
    $car_name = $_POST['car_name'];
    $car_price = $_POST['car_price'];

    // Insert the car details into the car_inventory table
    $insert_query = "INSERT INTO car_inventory (dealer_username, car_company, car_name, car_price)
                     VALUES ('" . $_SESSION['car_dealer'] . "', '$car_company', '$car_name', '$car_price')";
    mysqli_query($conn, $insert_query);

    echo "<script>alert('Car information submitted successfully!'); window.location='dashboard.php';</script>";
}
?>
