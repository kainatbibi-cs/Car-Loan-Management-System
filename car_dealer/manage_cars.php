<?php
session_start();
if (!isset($_SESSION['car_dealer'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Handle car deletion
if (isset($_GET['delete_id'])) {
    $car_id = $_GET['delete_id'];
    $delete_query = "DELETE FROM car_inventory WHERE id = '$car_id'";
    if (mysqli_query($conn, $delete_query)) {
        header('Location: manage_cars.php?deleted=1');
        exit();
    } else {
        echo "Error deleting car: " . mysqli_error($conn);
    }
}

// Fetch all cars from the database
$query = "SELECT * FROM car_inventory";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Cars</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 800px;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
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
        .edit-btn, .delete-btn {
            color: white;
            padding: 5px 10px;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        .edit-btn {
            background-color: #007bff;
        }
        .delete-btn {
            background-color: #dc3545;
        }
        .edit-btn:hover {
            background-color: #0056b3;
        }
        .delete-btn:hover {
            background-color: #c82333;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Manage Cars</h2>

        <?php if (isset($_GET['deleted'])): ?>
            <p style="color: green;">Car deleted successfully.</p>
        <?php endif; ?>

        <table>
            <tr>
                <th>Car Company</th>
                <th>Car Name</th>
                <th>Car Price (USD)</th>
                <th>Actions</th>
            </tr>
            <?php while ($car = mysqli_fetch_assoc($result)): ?>
            <tr>
                <td><?php echo htmlspecialchars($car['car_company']); ?></td>
                <td><?php echo htmlspecialchars($car['car_name']); ?></td>
                <td><?php echo htmlspecialchars($car['car_price']); ?></td>
                <td>
                    <a href="edit_car.php?id=<?php echo $car['id']; ?>" class="edit-btn">Edit</a>
                    <a href="?delete_id=<?php echo $car['id']; ?>" class="delete-btn" onclick="return confirm('Are you sure you want to delete this car?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>
    </div>
<!-- Back to Dashboard Button -->
<div style="text-align: center; margin-top: 20px;">
    <a href="dashboard.php" class="back-button">Back to Dashboard</a>
</div>

<style>
    .back-button {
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
    .back-button:hover {
        background-color: #0056b3;
    }
</style>

</body>
</html>
