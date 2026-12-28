<?php
session_start();
include('../config/database.php');

// Fetch all loan applications
$query = "SELECT * FROM car_loans"; // Adjust table name as necessary
$result = mysqli_query($conn, $query);

// Fetching existing loan data for viewing
$query_status = "SELECT id, car_company, car_name, installment_years, advance_deposit, car_delivery, status FROM car_loans";
$result_status = mysqli_query($conn, $query_status);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Loans</title>
    <style>
        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }
        th, td {
            padding: 12px;
            border: 1px solid #ddd;
            text-align: left;
        }
        th {
            background-color: #007bff;
            color: white;
        }
        .button {
            padding: 5px 10px;
            color: white;
            text-decoration: none;
            border-radius: 3px;
            transition: background-color 0.3s ease;
        }
        .approve-button {
            background-color: #28a745;
        }
        .reject-button {
            background-color: #dc3545;
        }
        .approved {
            color: green;
            font-weight: bold;
        }
        .rejected {
            color: red;
            font-weight: bold;
        }
        .pending {
            color: orange;
            font-weight: bold;
        }
        .back-button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            text-align: center;
            border: none;
            border-radius: 5px;
            text-decoration: none;
            display: inline-block;
            transition: background-color 0.3s ease;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2 style="text-align: center;">View Loan Applications</h2>

    <h3>Loan Applications</h3>
    <table>
        <tr>
            <th>ID</th>
            <th>Car Company</th>
            <th>Car Name</th>
            <th>Installment Years</th>
            <th>Advance Deposit</th>
            <th>Car Delivery</th>
            <th>Status</th>
        </tr>
        <?php while ($loan = mysqli_fetch_assoc($result_status)) { ?>
        <tr>
            <td><?php echo $loan['id']; ?></td>
            <td><?php echo htmlspecialchars($loan['car_company']); ?></td>
            <td><?php echo htmlspecialchars($loan['car_name']); ?></td>
            <td><?php echo htmlspecialchars($loan['installment_years']); ?></td>
            <td><?php echo htmlspecialchars($loan['advance_deposit']); ?></td>
            <td><?php echo htmlspecialchars($loan['car_delivery']); ?></td>
            <td class="<?php echo strtolower($loan['status']); ?>">
                <?php echo $loan['status'] ? htmlspecialchars($loan['status']) : 'Pending'; ?>
            </td>
        </tr>
        <?php } ?>
    </table>
    <!-- Back to Dashboard Button -->
    <div style="text-align: center; margin-top: 20px;">
        <a href="dashboard.php" class="back-button">Back to Dashboard</a>
    </div>
</body>
</html>
