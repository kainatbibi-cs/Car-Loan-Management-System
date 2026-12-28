<?php
session_start();

// Check if the visitor is logged in
if (!isset($_SESSION['visitor'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Get the loan application ID
if (isset($_GET['id'])) {
    $loan_id = $_GET['id'];

    // Delete the loan application
    $delete_query = "DELETE FROM car_loans WHERE id = '$loan_id' AND visitor_username = '{$_SESSION['visitor']}'";
    
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Loan application deleted successfully!'); window.location='view_loans.php';</script>";
    } else {
        echo "Error deleting data: " . mysqli_error($conn);
    }
} else {
    echo "Invalid request.";
}
?>
