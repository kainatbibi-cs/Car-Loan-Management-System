<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Handle form submission for adding a new car
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_car'])) {
    $car_company = $_POST['car_company'];
    $car_name = $_POST['car_name'];
    $car_price = $_POST['car_price'];

    $insert_query = "INSERT INTO car_inventory (car_company, car_name, car_price) VALUES ('$car_company', '$car_name', '$car_price')";
    mysqli_query($conn, $insert_query);
}

// Handle car deletion
if (isset($_GET['delete_id'])) {
    $delete_id = $_GET['delete_id'];
    $delete_query = "DELETE FROM car_inventory WHERE id = '$delete_id'";
    mysqli_query($conn, $delete_query);
}

// Fetch all cars from the database
$query = "SELECT * FROM car_inventory";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Cars</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 700px;
            margin: 50px auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        h3 {
            color: #007bff;
            margin-bottom: 10px;
        }
        label {
            display: block;
            margin: 10px 0 5px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"],
        input[type="number"],
        button {
            width: 100%;
            padding: 10px;
            margin-bottom: 15px;
            border: 1px solid #ddd;
            border-radius: 4px;
        }
        button {
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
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
        tr:hover {
            background-color: #f1f1f1;
        }
        .back-button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-decoration: none;
            border-radius: 5px;
            display: inline-block;
            transition: background-color 0.3s ease;
            text-align: center;
            margin: 20px auto;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Manage Cars</h2>

        <!-- Add New Car Form -->
        <form method="POST" action="">
            <h3>Add New Car</h3>
            <label for="car_company">Car Company:</label>
            <input type="text" name="car_company" required>

            <label for="car_name">Car Name:</label>
            <input type="text" name="car_name" required>

            <label for="car_price">Car Price (USD):</label>
            <input type="number" name="car_price" required>

            <button type="submit" name="add_car">Add Car</button>
        </form>

        <!-- View Cars -->
        <h3>Current Cars</h3>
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
                    <a href="edit_car.php?id=<?php echo $car['id']; ?>">Edit</a> |
                    <a href="?delete_id=<?php echo $car['id']; ?>" onclick="return confirm('Are you sure you want to delete this car?');">Delete</a>
                </td>
            </tr>
            <?php endwhile; ?>
        </table>

        <!-- Back to Dashboard Button -->
        <div style="text-align: center;">
            <a href="dashboard.php" class="back-button">Back to Dashboard</a>
        </div>
    </div>
</body>
</html>
