<?php

include('../includes/header.php');

if (!isset($_SESSION['bank_manager'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Fetch all cars from car_inventory
$cars_query = "SELECT * FROM car_inventory";
$cars_result = mysqli_query($conn, $cars_query);

// Fetch manager's non-editable details
$manager_username = $_SESSION['bank_manager'];
$manager_query = "SELECT * FROM bank_managers WHERE username = '$manager_username'";
$manager_result = mysqli_query($conn, $manager_query);
$manager_data = mysqli_fetch_assoc($manager_result);

// Fetch car dealer's non-editable details (assuming you want to show the first dealer)
$dealer_query = "SELECT * FROM car_dealers LIMIT 1"; // You can modify this to fetch the relevant dealer
$dealer_result = mysqli_query($conn, $dealer_query);
$dealer_data = mysqli_fetch_assoc($dealer_result);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Bank Manager Dashboard</title>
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
        select, input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .non-editable {
            background-color: #e9e9e9;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
        }
        button {
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0069d9;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome, <?php echo $manager_data['name']; ?> (Bank Manager)</h2>

        <!-- Editable Fields -->
<form method="POST" action="submit_charges.php">
    <!-- Car Company Dropdown -->
    <label for="car_company">Select Car Company:</label>
    <select name="car_company" id="car_company" required>
        <option value="">Select Company</option>
        <?php 
        $companies_query = "SELECT DISTINCT car_company FROM car_inventory";
        $companies_result = mysqli_query($conn, $companies_query);
        while ($company = mysqli_fetch_assoc($companies_result)) { ?>
            <option value="<?php echo $company['car_company']; ?>"><?php echo $company['car_company']; ?></option>
        <?php } ?>
    </select>
    <br>

    <!-- Car Name Dropdown -->
    <label for="car_name">Select Car Name:</label>
    <select name="car_name" id="car_name" required>
        <option value="">Select Car</option>
        <?php 
        $cars_result = mysqli_query($conn, $cars_query); // Fetch all cars again
        while ($car = mysqli_fetch_assoc($cars_result)) { ?>
            <option value="<?php echo $car['car_name']; ?>"><?php echo $car['car_name']; ?></option>
        <?php } ?>
    </select>
    <br>

    <label for="processing_charges">Processing Charges (USD):</label>
    <input type="number" name="processing_charges" required><br>

    <label for="estimated_tax">Estimated Tax (USD):</label>
    <input type="number" name="estimated_tax" required><br>

    <label for="user_income_estimation_charges">User's Income Estimation Charges (USD):</label>
    <input type="number" name="user_income_estimation_charges" required><br>

    <label for="documentation_charges">Documentation Charges (USD):</label>
    <input type="number" name="documentation_charges" required><br>

    <!-- Non-Editable Fields -->
    <h3>Manager and Dealer Information (Non-Editable)</h3>
    <label>Manager’s Name:</label>
    <div class="non-editable"><?php echo $manager_data['name']; ?></div><br>

    <label>Manager’s Bank Branch:</label>
    <div class="non-editable"><?php echo $manager_data['branch']; ?></div><br>

    <label>Manager’s Email ID:</label>
    <div class="non-editable"><?php echo $manager_data['email']; ?></div><br>

    <label>Car Dealer's Name:</label>
    <div class="non-editable"><?php echo $dealer_data['name']; ?></div><br>

    <label>Car Dealer's Email ID:</label>
    <div class="non-editable"><?php echo $dealer_data['email']; ?></div><br>
    
    <button type="submit">Submit Charges</button>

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

