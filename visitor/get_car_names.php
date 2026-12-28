<?php
include('../config/database.php');

$car_company = mysqli_real_escape_string($conn, $_GET['car_company']);

$query = "SELECT id, car_name FROM car_inventory WHERE car_company = '$car_company'";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Database query failed: " . mysqli_error($conn));
}

$car_names = [];
while ($car = mysqli_fetch_assoc($result)) {
    $car_names[] = $car;
}

echo json_encode($car_names);
?>
