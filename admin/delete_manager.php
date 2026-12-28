<?php
session_start();
if (!isset($_SESSION['admin'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Get manager ID from URL
if (isset($_GET['id'])) {
    $manager_id = $_GET['id'];

    // Delete the manager from the database
    $delete_query = "DELETE FROM bank_managers WHERE id = '$manager_id'";
    if (mysqli_query($conn, $delete_query)) {
        echo "<script>alert('Bank Manager deleted successfully!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Error deleting Bank Manager.');</script>";
    }
}
?>
