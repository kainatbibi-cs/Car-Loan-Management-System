<?php
include('../includes/header.php');

if (!isset($_SESSION['visitor'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Fetch available car companies from car_inventory
$company_query = "SELECT DISTINCT car_company FROM car_inventory";
$company_result = mysqli_query($conn, $company_query);
if (!$company_result) {
    die("Database query failed: " . mysqli_error($conn));
}

// Set default values for non-editable fields
$processing_charges = "Select a car";
$estimated_tax = "Select a car";
$user_income_estimation_charges = "Select a car";
$documentation_charges = "Select a car";
$monthly_installment = "Select a car";
?>


<!DOCTYPE html>
<html lang="en">
<head>
    <title>Visitor Dashboard</title>
    <style>
        .dashboard-container {
            width: 700px;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px 0px #000;
            margin-top: 50px;
        }
        select, input[type="number"], label {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        .non-editable-label {
            display: block;
            margin-top: 10px;
            font-weight: bold;
        }
        .non-editable {
            background-color: #e9e9e9;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            display: block;
        }
        button {
            padding: 10px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
        }
        button:hover {
            background-color: #0069d9;
        }
    </style>
    <script>
        function updateCarNames(company) {
            fetch('get_car_names.php?car_company=' + company)
                .then(response => response.json())
                .then(data => {
                    const carNameSelect = document.querySelector('[name="car_id"]');
                    carNameSelect.innerHTML = '<option value="">-- Select a Car --</option>';
                    data.forEach(car => {
                        const option = document.createElement('option');
                        option.value = car.id;
                        option.textContent = car.car_name;
                        carNameSelect.appendChild(option);
                    });
                })
                .catch(error => console.error('Error fetching car names:', error));
        }

        function updateCharges(carId) {
            const installmentYears = document.querySelector('[name="installment_years"]').value;
            
            fetch('get_car_charges.php?car_id=' + carId + '&installment_years=' + installmentYears)
                .then(response => response.json())
                .then(data => {
                    // Display the fetched charges
                    document.getElementById('processing_charges').innerText = data.processing_charges;
                    document.getElementById('estimated_tax').innerText = data.estimated_tax;
                    document.getElementById('user_income_estimation_charges').innerText = data.user_income_estimation_charges;
                    document.getElementById('documentation_charges').innerText = data.documentation_charges;
                    document.getElementById('monthly_installment').innerText = data.monthly_installment;

                    // Update hidden input values
                    document.getElementById('hidden_processing_charges').value = data.processing_charges;
                    document.getElementById('hidden_estimated_tax').value = data.estimated_tax;
                    document.getElementById('hidden_user_income_estimation_charges').value = data.user_income_estimation_charges;
                    document.getElementById('hidden_documentation_charges').value = data.documentation_charges;
                    document.getElementById('hidden_monthly_installment').value = data.monthly_installment;
                })
                .catch(error => console.error('Error fetching charges:', error));
        }
    </script>
</head>
<body>
    <div class="dashboard-container">
        <h2>Welcome, Visitor!</h2>

        <!-- Correctly structured form -->
        <form method="POST" action="submit_car_loan.php">
            <!-- Editable Fields -->

            <!-- Car Company Dropdown -->
            <label for="car_company">Car Company:</label>
            <select name="car_company" required onchange="updateCarNames(this.value)">
                <option value="">-- Select a Car Company --</option>
                <?php while ($company = mysqli_fetch_assoc($company_result)) { ?>
                    <option value="<?php echo $company['car_company']; ?>"><?php echo $company['car_company']; ?></option>
                <?php } ?>
            </select><br>

            <!-- Car Name Dropdown (will be populated dynamically) -->
            <label for="car_name">Car Name:</label>
            <select name="car_id" required onchange="updateCharges(this.value)">
                <option value="">-- Select a Car --</option>
                <!-- Car names will be populated dynamically via JavaScript -->
            </select><br>

            <label for="installment_years">Installment Years:</label>
            <select name="installment_years" required>
                <option value="1">1 year</option>
                <option value="2">2 years</option>
                <option value="3">3 years</option>
                <option value="5">5 years</option>
            </select><br>

            <label for="advance_deposit">Advance Deposit (USD):</label>
            <input type="number" name="advance_deposit" required><br>

            <label for="car_delivery">Car Delivery (Months):</label>
            <input type="number" name="car_delivery" required><br>

            <!-- Non-Editable Fields -->
            <h3>Loan Charges and Details</h3>
            <label class="non-editable-label">Processing Charges (USD):</label>
            <span id="processing_charges" class="non-editable"><?php echo $processing_charges; ?></span>

            <label class="non-editable-label">Estimated Tax (USD):</label>
            <span id="estimated_tax" class="non-editable"><?php echo $estimated_tax; ?></span>

            <label class="non-editable-label">Income Estimation Charges (USD):</label>
            <span id="user_income_estimation_charges" class="non-editable"><?php echo $user_income_estimation_charges; ?></span>

            <label class="non-editable-label">Documentation Charges (USD):</label>
            <span id="documentation_charges" class="non-editable"><?php echo $documentation_charges; ?></span>

            <label class="non-editable-label">Monthly Installment (USD):</label>
            <span id="monthly_installment" class="non-editable"><?php echo $monthly_installment; ?></span>

            <!-- Hidden inputs for non-editable fields to pass values on form submission -->
            <input type="hidden" name="processing_charges" id="hidden_processing_charges">
            <input type="hidden" name="estimated_tax" id="hidden_estimated_tax">
            <input type="hidden" name="user_income_estimation_charges" id="hidden_user_income_estimation_charges">
            <input type="hidden" name="documentation_charges" id="hidden_documentation_charges">
            <input type="hidden" name="monthly_installment" id="hidden_monthly_installment">

            <!-- Submit Button -->
            <button type="submit">Submit Loan Application</button>
        </form>
<!-- Manage Cars Button -->
<div style="text-align: center; margin-top: 20px;">
    <a href="view_loans.php" class="manage-cars-button">View Loans for Visitors</a> 
</div>

<style>
    .manage-cars-button {
        padding: 12px 25px; /* Increased padding for better touch target */
        background-color: #007bff;
        color: white;
        text-align: center;
        border: none;
        border-radius: 5px;
        text-decoration: none;
        display: inline-block;
        transition: background-color 0.3s ease, transform 0.2s ease; /* Added transform for scaling */
        font-size: 16px; /* Increased font size for readability */
        box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); /* Added shadow for depth */
    }
    .manage-cars-button:hover {
        background-color: #0056b3;
        transform: scale(1.05); /* Slight scaling effect on hover */
    }
    .manage-cars-button:active {
        transform: scale(0.95); /* Scale down effect when clicked */
    }
</style>


    </div>
</body>
</html>
