<?php
session_start();
if (!isset($_SESSION['bank_manager'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Fetch car data along with charges from the inventory
$car_query = "
    SELECT 
        ci.id AS car_id,
        ci.car_company,
        ci.car_name,
        ci.car_price,
        cc.processing_charges,
        cc.estimated_tax,
        cc.user_income_estimation_charges,
        cc.documentation_charges
    FROM 
        car_inventory ci
    LEFT JOIN 
        car_charges cc
    ON 
        ci.id = cc.car_id";
$car_result = mysqli_query($conn, $car_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Cars</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .dashboard-container {
            width: 80%;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px 0px #000;
            margin-top: 50px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            border: 1px solid #ddd;
            padding: 10px;
            text-align: left;
        }
        th {
            background-color: #f2f2f2;
        }
        button {
            padding: 5px 10px;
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
        <h2>Manage Car Inventory</h2>
        <table>
            <thead>
                <tr>
                    <th>Car ID</th>
                    <th>Car Company</th>
                    <th>Car Name</th>
                    <th>Car Price (USD)</th>
                    <th>Processing Charges (USD)</th>
                    <th>Estimated Tax (USD)</th>
                    <th>User Income Estimation Charges (USD)</th>
                    <th>Documentation Charges (USD)</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($car = mysqli_fetch_assoc($car_result)) { ?>
                    <tr>
                        <td><?php echo $car['car_id']; ?></td>
                        <td><?php echo $car['car_company']; ?></td>
                        <td><?php echo $car['car_name']; ?></td>
                        <td><?php echo $car['car_price']; ?></td>
                        <td><?php echo $car['processing_charges'] ?? 'N/A'; ?></td>
                        <td><?php echo $car['estimated_tax'] ?? 'N/A'; ?></td>
                        <td><?php echo $car['user_income_estimation_charges'] ?? 'N/A'; ?></td>
                        <td><?php echo $car['documentation_charges'] ?? 'N/A'; ?></td>
                        <td>
                            <button onclick="window.location.href='edit_car.php?id=<?php echo $car['car_id']; ?>'">Edit</button>
                            <button onclick="confirmDelete(<?php echo $car['car_id']; ?>)">Delete</button>
                        </td>
                    </tr>
                <?php } ?>
            </tbody>
        </table>
    </div>

    <script>
        function confirmDelete(carId) {
            if (confirm("Are you sure you want to delete this car?")) {
                window.location.href = 'delete_car.php?id=' + carId;
            }
        }
    </script>
</body>
</html>
