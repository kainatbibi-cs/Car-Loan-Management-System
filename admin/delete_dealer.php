<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Get dealer ID from URL
if (isset($_GET['id'])) {
    $dealer_id = $_GET['id'];

    // Delete the dealer from the database
    $delete_query = "DELETE FROM car_dealers WHERE id = '$dealer_id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Car Dealer deleted successfully!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting Car Dealer.');</script>";
    }
}
?>
