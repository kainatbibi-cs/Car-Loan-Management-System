<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CLML - Car Loan Management System</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f8f9fa;
        }
        .header {
            background-color: #007bff;
            color: white;
            text-align: center;
            padding: 20px 0;
        }
        .header h1 {
            margin: 0;
            font-size: 36px;
        }
        .container {
            text-align: center;
            padding: 50px 0;
        }
        .container h2 {
            font-size: 28px;
            color: #333;
        }
        .container p {
            font-size: 18px;
            color: #666;
            margin-bottom: 40px;
        }
        .role-links {
            display: flex;
            justify-content: center;
            gap: 20px;
            flex-wrap: wrap;
        }
        .role-links a {
            padding: 15px 30px;
            text-decoration: none;
            background-color: #007bff;
            color: white;
            border-radius: 8px;
            font-size: 18px;
            transition: background-color 0.3s ease;
        }
        .role-links a:hover {
            background-color: #0056b3;
        }
        footer {
            text-align: center;
            padding: 20px 0;
            background-color: #007bff;
            color: white;
            position: fixed;
            bottom: 0;
            width: 100%;
        }
        @media (max-width: 600px) {
            .container h2 {
                font-size: 24px;
            }
            .role-links a {
                padding: 10px 20px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>

    <div class="header">
        <h1>CLML - Car Loan Management System</h1>
    </div>

    <div class="container">
        <h2>Welcome to XYZ Bank's Car Loan Management System</h2>
        <p>Please choose your role to proceed:</p>
        
        <div class="role-links">
            <a href="admin/login.php">Admin Login</a>
            <a href="bank_manager/login.php">Bank Manager Login</a>
            <a href="car_dealer/login.php">Car Dealer Login</a>
            <a href="visitor/login.php">Visitor Login</a>
        </div>
    </div>

    <footer>
        <p>&copy; 2024 XYZ Bank - Car Loan Management System</p>
    </footer>

</body>
</html>
