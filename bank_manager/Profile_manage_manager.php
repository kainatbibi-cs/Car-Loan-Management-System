<?php
session_start();
if (!isset($_SESSION['bank_manager'])) {
    header('Location: login.php');
    exit();
}

include('../config/database.php');

// Fetch bank manager information
$manager_username = $_SESSION['bank_manager'];
$query = "SELECT * FROM bank_managers WHERE username = '$manager_username'";
$result = mysqli_query($conn, $query);
$manager = mysqli_fetch_assoc($result);

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Update bank manager information
    $manager_name = $_POST['manager_name'];
    $manager_email = $_POST['manager_email'];
    $manager_branch = $_POST['manager_branch'];
    
    $update_query = "UPDATE bank_managers SET name = '$manager_name', email = '$manager_email', branch = '$manager_branch' WHERE username = '$manager_username'";
    mysqli_query($conn, $update_query);
    
    // Redirect to the same page to show updated information
    header('Location: manage_manager.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Manage Bank Manager Information</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background-color: #f4f4f4;
        }
        .dashboard-container {
            width: 80%;
            margin: auto;
            background-color: white;
            padding: 20px;
            border-radius: 8px;
            box-shadow: 0px 0px 10px 0px #000;
            margin-top: 50px;
        }
        input[type="text"], input[type="email"] {
            width: 100%;
            padding: 10px;
            margin: 10px 0;
            border: 1px solid #ccc;
            border-radius: 4px;
        }
        button {
            padding: 10px 20px;
            background-color: #007bff;
            color: white;
            border: none;
            cursor: pointer;
            border-radius: 5px;
        }
        button:hover {
            background-color: #0069d9;
        }
    </style>
</head>
<body>
    <div class="dashboard-container">
        <h2>Manage Your Information</h2>
        <form method="POST" action="">
            <label for="manager_name">Name:</label>
            <input type="text" id="manager_name" name="manager_name" value="<?php echo htmlspecialchars($manager['name']); ?>" required>
            
            <label for="manager_email">Email:</label>
            <input type="email" id="manager_email" name="manager_email" value="<?php echo htmlspecialchars($manager['email']); ?>" required>
            
            <label for="manager_branch">Bank Branch:</label>
            <input type="text" id="manager_branch" name="manager_branch" value="<?php echo htmlspecialchars($manager['branch']); ?>" required>
            
            <button type="submit">Update Information</button>
        </form>
    </div>
</body>
</html>
