<?php
// Correct the path to the database file
require_once('../config/database.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $branch = $_POST['branch'];
    $email = $_POST['email'];
    $username = $_POST['username'];
    $password = $_POST['password'];

    // Insert the new manager into the database
    $query = "INSERT INTO bank_managers (name, branch, email, username, password) VALUES ('$name', '$branch', '$email', '$username', '$password')";
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Bank Manager added successfully!'); window.location='dashboard.php';</script>";
    } else {
        echo "<script>alert('Failed to add Bank Manager.');</script>";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Add Bank Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
            margin: 0;
            padding: 0;
        }
        .form-container {
            width: 400px;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px 0px #000;
            margin-top: 50px;
        }
        input[type="text"], input[type="email"], input[type="password"] {
            width: 100%;
            padding: 10px;
            margin: 5px 0;
            border-radius: 5px;
            border: 1px solid #ddd;
        }
        button {
            width: 100%;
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
    <div class="form-container">
        <h2>Add Bank Manager</h2>
        <form method="POST" action="">
            <label for="name">Name:</label>
            <input type="text" name="name" required><br>

            <label for="branch">Branch:</label>
            <input type="text" name="branch" required><br>

            <label for="email">Email:</label>
            <input type="email" name="email" required><br>

            <label for="username">Username:</label>
            <input type="text" name="username" required><br>

            <label for="password">Password:</label>
            <input type="password" name="password" required><br>

            <button type="submit">Add Manager</button>
        </form>
    </div>
</body>
</html>
