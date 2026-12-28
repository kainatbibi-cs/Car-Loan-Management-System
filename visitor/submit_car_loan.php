<?php
session_start();

// Check if the visitor is logged in
if (!isset($_SESSION['visitor'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Capture and process the car loan form data
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $car_company = mysqli_real_escape_string($conn, $_POST['car_company']);
    $car_name = mysqli_real_escape_string($conn, $_POST['car_id']); // Use car_id
    $installment_years = intval($_POST['installment_years']);
    $advance_deposit = floatval($_POST['advance_deposit']);
    $car_delivery = intval($_POST['car_delivery']);

    // Insert the data into the database
    $insert_query = "INSERT INTO car_loans (visitor_username, car_company, car_name, installment_years, advance_deposit, car_delivery) VALUES ('{$_SESSION['visitor']}', '$car_company', '$car_name', $installment_years, $advance_deposit, $car_delivery)";

    if (mysqli_query($conn, $insert_query)) {
        echo "<script>alert('Car loan application submitted successfully!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($conn) . "'); window.location='dashboard.php';</script>";
    }
}
?>
