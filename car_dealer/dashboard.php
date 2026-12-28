<?php

include('../includes/header.php');

if (!isset($_SESSION['car_dealer'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Car Dealer Dashboard</title>
    <style>
        .dashboard-container {
            width: 700px;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px 0px #000;
            margin-top: 50px;
        }
        select, input[type="number"], input[type="text"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        button {
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Car Dealer Dashboard</h2>

        <!-- Add New Car -->
        <h3>Add New Car</h3>
        <form method="POST" action="submit_car_info.php">
            <label for="car_company">Car Company:</label>
            <input type="text" name="car_company" required><br>

            <label for="car_name">Car Name:</label>
            <input type="text" name="car_name" required><br>

            <label for="car_price">Car Price (USD):</label>
            <input type="number" name="car_price" required><br>

            <button type="submit">Submit Car</button>

<!-- Manage Cars Button -->
<div style="text-align: center; margin-top: 20px;">
    <a href="manage_cars.php" class="manage-cars-button">Manage Cars</a>
</div>

<style>
    .manage-cars-button {
        padding: 10px 20px;
        background-color: #007bff;
        color: white;
        text-align: center;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
        transition: background-color 0.3s ease;
    }
    .manage-cars-button:hover {
        background-color: #0056b3;
    }
</style>
        
        </form>
    </div>

</body>
</html>
