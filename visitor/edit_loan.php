<?php
session_start();

// Check if the visitor is logged in
if (!isset($_SESSION['visitor'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Get the loan application ID
$loan_id = isset($_GET['id']) ? $_GET['id'] : null;

if ($loan_id) {
    // Fetch the loan details
    $query = "SELECT * FROM car_loans WHERE id = '$loan_id' AND visitor_username = '{$_SESSION['visitor']}'";
    $result = mysqli_query($conn, $query);

    if ($result && mysqli_num_rows($result) > 0) {
        $loan = mysqli_fetch_assoc($result);
    } else {
        echo "Loan application not found.";
        exit();
    }
} else {
    echo "Invalid loan ID.";
    exit();
}

// Update the loan application
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $car_company = $_POST['car_company'];
    $car_name = $_POST['car_name'];
    $installment_years = $_POST['installment_years'];
    $advance_deposit = $_POST['advance_deposit'];
    $car_delivery = $_POST['car_delivery'];

    $update_query = "UPDATE car_loans SET car_company = '$car_company', car_name = '$car_name', 
                     installment_years = '$installment_years', advance_deposit = '$advance_deposit', 
                     car_delivery = '$car_delivery' WHERE id = '$loan_id' AND visitor_username = '{$_SESSION['visitor']}'";
    
    if (mysqli_query($conn, $update_query)) {
        echo "<script>alert('Loan application updated successfully!'); window.location='view_loans.php';</script>";
    } else {
        echo "Error updating data: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Loan Application</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f9f9f9;
            margin: 0;
            padding: 0;
        }
        .form-container {
            width: 50%;
            margin: 50px auto;
            background: #fff;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }
        h2 {
            text-align: center;
            color: #333;
        }
        form {
            display: flex;
            flex-direction: column;
            gap: 15px;
        }
        label {
            font-weight: bold;
            color: #555;
        }
        input[type="text"], input[type="number"] {
            padding: 10px;
            font-size: 16px;
            border: 1px solid #ccc;
            border-radius: 5px;
            width: 100%;
            box-sizing: border-box;
        }
        button {
            padding: 10px 15px;
            font-size: 16px;
            background-color: #007bff;
            color: #fff;
            border: none;
            border-radius: 5px;
            cursor: pointer;
            transition: background-color 0.3s ease;
        }
        button:hover {
            background-color: #0056b3;
        }
        .form-container {
            animation: fadeIn 0.5s ease-in-out;
        }
        @keyframes fadeIn {
            from {
                opacity: 0;
                transform: translateY(-20px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }
    </style>
</head>
<body>
    <div class="form-container">
        <h2>Edit Loan Application</h2>
        <form method="POST" action="">
            <label for="car_company">Car Company:</label>
            <input type="text" name="car_company" value="<?php echo isset($loan) ? htmlspecialchars($loan['car_company']) : ''; ?>" required>

            <label for="car_name">Car Name:</label>
            <input type="text" name="car_name" value="<?php echo isset($loan) ? htmlspecialchars($loan['car_name']) : ''; ?>" required>

            <label for="installment_years">Installment Years:</label>
            <input type="number" name="installment_years" value="<?php echo isset($loan) ? htmlspecialchars($loan['installment_years']) : ''; ?>" required>

            <label for="advance_deposit">Advance Deposit (USD):</label>
            <input type="number" name="advance_deposit" value="<?php echo isset($loan) ? htmlspecialchars($loan['advance_deposit']) : ''; ?>" required>

            <label for="car_delivery">Car Delivery (Months):</label>
            <input type="number" name="car_delivery" value="<?php echo isset($loan) ? htmlspecialchars($loan['car_delivery']) : ''; ?>" required>

            <button type="submit">Update Application</button>
        </form>
    </div>
</body>
</html>
