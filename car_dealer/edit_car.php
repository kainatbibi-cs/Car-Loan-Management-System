<?php
session_start();
if (!isset($_SESSION['car_dealer'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Update car details
    $car_id = $_POST['id'];
    $car_company = $_POST['car_company'];
    $car_name = $_POST['car_name'];
    $car_price = $_POST['car_price'];

    $update_query = "UPDATE car_inventory SET 
                     car_company = '$car_company', 
                     car_name = '$car_name', 
                     car_price = '$car_price' 
                     WHERE id = '$car_id'";
    
    if (mysqli_query($conn, $update_query)) {
        header('Location: manage_cars.php'); // Redirect to manage_cars.php
        exit();
    } else {
        echo "Error updating car: " . mysqli_error($conn);
    }
}

if (isset($_GET['id'])) {
    $car_id = $_GET['id'];
    $car_query = "SELECT * FROM car_inventory WHERE id = '$car_id'";
    $car_result = mysqli_query($conn, $car_query);
    $car = mysqli_fetch_assoc($car_result);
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
            margin: 0;
            padding: 20px;
        }
        .container {
            max-width: 600px;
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
        label {
            display: block;
            margin-bottom: 5px;
            color: #555;
        }
        input[type="text"],
        input[type="number"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0 15px;
            border-radius: 5px;
            border: 1px solid #ddd;
            box-sizing: border-box;
        }
        button {
            width: 100%;
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Edit Car Details</h2>
        <form method="POST" action="">
            <input type="hidden" name="id" value="<?php echo $car['id']; ?>">
            <label for="car_company">Car Company:</label>
            <input type="text" name="car_company" value="<?php echo $car['car_company']; ?>" required>

            <label for="car_name">Car Name:</label>
            <input type="text" name="car_name" value="<?php echo $car['car_name']; ?>" required>

            <label for="car_price">Car Price (USD):</label>
            <input type="number" name="car_price" value="<?php echo $car['car_price']; ?>" required>

            <button type="submit">Update Car</button>
        </form>
    </div>
</body>
</html>
