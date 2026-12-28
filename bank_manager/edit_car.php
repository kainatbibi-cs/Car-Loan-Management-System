<?php
session_start();
if (!isset($_SESSION['bank_manager'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update car and charges details securely using prepared statements
    $car_id = $_POST['id'];
    $car_company = $_POST['car_company'];
    $car_name = $_POST['car_name'];
    $car_price = $_POST['car_price'];
    $processing_charges = $_POST['processing_charges'];
    $estimated_tax = $_POST['estimated_tax'];
    $income_charges = $_POST['user_income_estimation_charges'];
    $documentation_charges = $_POST['documentation_charges'];

    // Update car details
    $update_car_query = "UPDATE car_inventory SET 
                         car_company = ?, 
                         car_name = ?, 
                         car_price = ? 
                         WHERE id = ?";
    $stmt = mysqli_prepare($conn, $update_car_query);
    mysqli_stmt_bind_param($stmt, "ssdi", $car_company, $car_name, $car_price, $car_id);
    mysqli_stmt_execute($stmt);

    // Update car charges
    $update_charges_query = "UPDATE car_charges SET 
                             processing_charges = ?, 
                             estimated_tax = ?, 
                             user_income_estimation_charges = ?, 
                             documentation_charges = ? 
                             WHERE car_id = ?";
    $stmt_charges = mysqli_prepare($conn, $update_charges_query);
    mysqli_stmt_bind_param($stmt_charges, "dddii", $processing_charges, $estimated_tax, $income_charges, $documentation_charges, $car_id);
    
    if (mysqli_stmt_execute($stmt_charges)) {
        header('Location: manage_cars.php?success=1');
        exit();
    } else {
        echo "Error updating charges: " . mysqli_error($conn);
    }
}

if (isset($_GET['id'])) {
    $car_id = $_GET['id'];
    
    // Fetch car details
    $car_query = "SELECT * FROM car_inventory WHERE id = ?";
    $stmt = mysqli_prepare($conn, $car_query);
    mysqli_stmt_bind_param($stmt, "i", $car_id);
    mysqli_stmt_execute($stmt);
    $result = mysqli_stmt_get_result($stmt);
    $car = mysqli_fetch_assoc($result);

    // Fetch car charges
    $charges_query = "SELECT * FROM car_charges WHERE car_id = ?";
    $stmt_charges = mysqli_prepare($conn, $charges_query);
    mysqli_stmt_bind_param($stmt_charges, "i", $car_id);
    mysqli_stmt_execute($stmt_charges);
    $result_charges = mysqli_stmt_get_result($stmt_charges);
    $charges = mysqli_fetch_assoc($result_charges);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Car</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .container {
            width: 80%;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px 0px #000;
            margin-top: 50px;
        }
        input[type="text"], input[type="number"] {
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
        button:hover {
            background-color: #0069d9;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Car Details and Charges</h2>
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo htmlspecialchars($car['id']); ?>">
            
            <label for="car_company">Car Company:</label>
            <input type="text" name="car_company" value="<?php echo htmlspecialchars($car['car_company']); ?>" required><br>

            <label for="car_name">Car Name:</label>
            <input type="text" name="car_name" value="<?php echo htmlspecialchars($car['car_name']); ?>" required><br>

            <label for="car_price">Car Price (USD):</label>
            <input type="number" name="car_price" value="<?php echo htmlspecialchars($car['car_price']); ?>" required><br>

            <h3>Car Charges</h3>
            <label for="processing_charges">Processing Charges (USD):</label>
            <input type="number" name="processing_charges" value="<?php echo htmlspecialchars($charges['processing_charges']); ?>" required><br>

            <label for="estimated_tax">Estimated Tax (USD):</label>
            <input type="number" name="estimated_tax" value="<?php echo htmlspecialchars($charges['estimated_tax']); ?>" required><br>

            <label for="user_income_estimation_charges">Income Estimation Charges (USD):</label>
            <input type="number" name="user_income_estimation_charges" value="<?php echo htmlspecialchars($charges['user_income_estimation_charges']); ?>" required><br>

            <label for="documentation_charges">Documentation Charges (USD):</label>
            <input type="number" name="documentation_charges" value="<?php echo htmlspecialchars($charges['documentation_charges']); ?>" required><br>

            <button type="submit">Update Car and Charges</button>
        </form>
    </div>
</body>
</html>
