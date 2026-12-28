<?php
// Ensure the session is started
session_start();

// Check if the admin is logged in
if (!isset($_SESSION['admin'])) {
    // If not logged in, redirect to the login page
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Fetch Bank Managers and Car Dealers
$managers_query = "SELECT * FROM bank_managers";
$managers_result = mysqli_query($conn, $managers_query);

$dealers_query = "SELECT * FROM car_dealers";
$dealers_result = mysqli_query($conn, $dealers_query);

// Include the header with navigation and logout button
include('../includes/header.php');
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Admin Dashboard</title>
    <style>
        .dashboard-container {
            width: 90%;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px 0px #000;
            margin-top: 50px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        table, th, td {
            border: 1px solid #ddd;
        }
        th, td {
            padding: 12px;
            text-align: left;
        }
        button {
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            border-radius: 5px;
            cursor: pointer;
        }
        button:hover {
            background-color: #0069d9;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome, <?php echo $_SESSION['admin']; ?> (Admin)!</h2>

        <h3>Manage Bank Managers</h3>
        <table>
            <tr>
                <th>Name</th>
                <th>Branch</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            <?php while ($manager = mysqli_fetch_assoc($managers_result)) { ?>
            <tr>
                <td><?php echo $manager['name']; ?></td>
                <td><?php echo $manager['branch']; ?></td>
                <td><?php echo $manager['email']; ?></td>
                <td>
                    <a href="edit_manager.php?id=<?php echo $manager['id']; ?>">Edit</a> | 
                    <a href="delete_manager.php?id=<?php echo $manager['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <h3>Manage Car Dealers</h3>
        <table>
            <tr>
                <th>Name</th>
                <th>Email</th>
                <th>Actions</th>
            </tr>
            <?php while ($dealer = mysqli_fetch_assoc($dealers_result)) { ?>
            <tr>
                <td><?php echo $dealer['name']; ?></td>
                <td><?php echo $dealer['email']; ?></td>
                <td>
                    <a href="edit_dealer.php?id=<?php echo $dealer['id']; ?>">Edit</a> | 
                    <a href="delete_dealer.php?id=<?php echo $dealer['id']; ?>" onclick="return confirm('Are you sure?')">Delete</a>
                </td>
            </tr>
            <?php } ?>
        </table>

        <a href="add_manager.php"><button>Add New Bank Manager</button></a>
        <a href="add_dealer.php"><button>Add New Car Dealer</button></a>
        <a href="#"><button>Bank Manager Information</button></a>
        <a href="#"><button> Car Dealer Information</button></a>
        <a href="manage_loans.php"><button>Manage Visitor Loan Applications</button></a>


    </div>
</body>
</html>
