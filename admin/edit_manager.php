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

    // Fetch the manager's data
    $query = "SELECT * FROM bank_managers WHERE id = '$manager_id'";
    $result = mysqli_query($conn, $query);

    // Check if manager exists
    if ($result && mysqli_num_rows($result) > 0) {
        $manager = mysqli_fetch_assoc($result);

        // Handle form submission
        if ($_SERVER["REQUEST_METHOD"] == "POST") {
            $name = $_POST['name'];
            $branch = $_POST['branch'];
            $email = $_POST['email'];

            // Update the manager's details in the database
            $update_query = "UPDATE bank_managers SET name = '$name', branch = '$branch', email = '$email' WHERE id = '$manager_id'";
            if (mysqli_query($conn, $update_query)) {
                echo "<script>alert('Bank Manager updated successfully!'); window.location='dashboard.php';</script>";
            } else {
                echo "<script>alert('Error updating Bank Manager.');</script>";
            }
        }
    } else {
        echo "<script>alert('Manager not found.'); window.location='dashboard.php';</script>";
        exit();
    }
} else {
    echo "<script>alert('No manager ID provided.'); window.location='dashboard.php';</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Edit Bank Manager</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            background-color: #f9f9f9;
        }
        h2 {
            color: #333;
            text-align: center;
        }
        form {
            background-color: #fff;
            padding: 30px;
            border-radius: 5px;
            box-shadow: 0 0 15px rgba(0, 0, 0, 0.2);
            max-width: 400px;
            margin: auto;
        }
        label {
            display: block;
            margin-bottom: 10px;
            font-weight: bold;
            color: #555;
        }
        input[type="text"],
        input[type="email"] {
            width: 100%;
            padding: 12px;
            margin-bottom: 20px;
            border: 1px solid #ccc;
            border-radius: 4px;
            transition: border 0.3s;
        }
        input[type="text"]:focus,
        input[type="email"]:focus {
            border: 1px solid #28a745;
            outline: none;
        }
        button {
            padding: 12px 15px;
            background-color: #28a745;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background-color 0.3s;
            width: 100%;
        }
        button:hover {
            background-color: #218838;
        }
        .back-button {
            background-color: #007bff;
            margin-top: 10px;
        }
        .back-button:hover {
            background-color: #0056b3;
        }
    </style>
</head>
<body>
    <h2>Edit Bank Manager</h2>
    <form method="POST" action="">
        <label for="name">Name:</label>
        <input type="text" name="name" value="<?php echo htmlspecialchars($manager['name']); ?>" required>

        <label for="branch">Branch:</label>
        <input type="text" name="branch" value="<?php echo htmlspecialchars($manager['branch']); ?>" required>

        <label for="email">Email:</label>
        <input type="email" name="email" value="<?php echo htmlspecialchars($manager['email']); ?>" required>

        <button type="submit">Update Manager</button>
    </form>
    <form method="GET" action="dashboard.php" style="margin-top: 20px;">
        <button type="submit" class="back-button">Back to Dashboard</button>
    </form>
</body>
</html>
