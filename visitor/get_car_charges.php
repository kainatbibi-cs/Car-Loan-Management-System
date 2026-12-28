<?php
include('../config/database.php');

// Get the car ID from the URL parameter
$car_id = isset($_GET['car_id']) ? intval($_GET['car_id']) : 0;

// Fetch the charges for the selected car
$query = "SELECT * FROM car_charges WHERE car_id = '$car_id'";
$result = mysqli_query($conn, $query);
if (!$result) {
    die("Database query failed: " . mysqli_error($conn));
}

// Check if the car exists in the `car_charges` table
if (mysqli_num_rows($result) > 0) {
    $car_charges = mysqli_fetch_assoc($result);

    // Fetch car price from car_inventory
    $car_query = "SELECT car_price FROM car_inventory WHERE id = '$car_id'";
    $car_result = mysqli_query($conn, $car_query);
    
    if (mysqli_num_rows($car_result) > 0) {
        $car_data = mysqli_fetch_assoc($car_result);
        
        // Assuming a loan duration of 12 months
        $loan_duration_in_months = 12; 
        $monthly_installment = $car_data['car_price'] / $loan_duration_in_months;

        // Add monthly installment to the response
        $car_charges['monthly_installment'] = round($monthly_installment, 2);

        // Send the response as JSON
        echo json_encode($car_charges);
    } else {
        echo json_encode(["error" => "Car price not found."]);
    }
} else {
    echo json_encode(["error" => "No charges found for this car."]);
}
?>
