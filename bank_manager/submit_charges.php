<?php
session_start();
if (!isset($_SESSION['bank_manager'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Check if the form is submitted
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Get the form data
    $car_company = $_POST['car_company'];
    $car_name = $_POST['car_name'];

    // Fetch the car ID based on the selected car name
    $car_query = "SELECT id FROM car_inventory WHERE car_name = '$car_name' AND car_company = '$car_company'";
    $car_result = mysqli_query($conn, $car_query);
    $car_data = mysqli_fetch_assoc($car_result);
    $car_id = $car_data['id'];

    $processing_charges = $_POST['processing_charges'];
    $estimated_tax = $_POST['estimated_tax'];
    $user_income_estimation_charges = $_POST['user_income_estimation_charges'];
    $documentation_charges = $_POST['documentation_charges'];

    // Check if there are already charges set for this car
    $check_query = "SELECT * FROM car_charges WHERE car_id = '$car_id'";
    $check_result = mysqli_query($conn, $check_query);

    if (mysqli_num_rows($check_result) > 0) {
        // Update the existing charges
        $update_query = "UPDATE car_charges SET 
                         processing_charges = '$processing_charges', 
                         estimated_tax = '$estimated_tax',
                         user_income_estimation_charges = '$user_income_estimation_charges',
                         documentation_charges = '$documentation_charges'
                         WHERE car_id = '$car_id'";
        if (mysqli_query($conn, $update_query)) {
            echo "<script>alert('Charges updated successfully!'); window.location='dashboard.php';</script>";
        } else {
            echo "Error updating charges: " . mysqli_error($conn);
        }
    } else {
        // Insert new charges
        $insert_query = "INSERT INTO car_charges (car_id, processing_charges, estimated_tax, user_income_estimation_charges, documentation_charges)
                         VALUES ('$car_id', '$processing_charges', '$estimated_tax', '$user_income_estimation_charges', '$documentation_charges')";
        if (mysqli_query($conn, $insert_query)) {
            echo "<script>alert('Charges submitted successfully!'); window.location='dashboard.php';</script>";
        } else {
            echo "Error inserting charges: " . mysqli_error($conn);
        }
    }
}
?>
