<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Fetch the car details for editing
if (isset($_GET['id'])) {
    $car_id = $_GET['id'];
    $query = "SELECT * FROM car_inventory WHERE id = '$car_id'";
    $result = mysqli_query($conn, $query);
    $car = mysqli_fetch_assoc($result);
}

// Handle form submission for updating the car
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update_car'])) {
    $car_company = $_POST['car_company'];
    $car_name = $_POST['car_name'];
    $car_price = $_POST['car_price'];

    $update_query = "UPDATE car_inventory SET car_company = '$car_company', car_name = '$car_name', car_price = '$car_price' WHERE id = '$car_id'";
    mysqli_query($conn, $update_query);
    header('Location: manage_cars.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Car</title>
    <style>
        /* You can reuse the CSS styles from manage_cars.php or create new styles */
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Car</h2>

        <form method="POST" action="">
            <label for="car_company">Car Company:</label>
            <input type="text" name="car_company" value="<?php echo htmlspecialchars($car['car_company']); ?>" required>

            <label for="car_name">Car Name:</label>
            <input type="text" name="car_name" value="<?php echo htmlspecialchars($car['car_name']); ?>" required>

            <label for="car_price">Car Price (USD):</label>
            <input type="number" name="car_price" value="<?php echo htmlspecialchars($car['car_price']); ?>" required>

            <button type="submit" name="update_car">Update Car</button>
        </form>

        <a href="manage_cars.php" class="back-button">Back to Manage Cars</a>
    </div>
</body>
</html>
