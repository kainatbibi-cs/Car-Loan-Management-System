<?php
// Start the session if not already started
if (session_status() == PHP_SESSION_NONE) {
    session_start();
}

// Function to check the role of the user and provide the Logout link
function getRoleNavigation() {
    if (isset($_SESSION['admin'])) {
        return [
            'Logout' => '../admin/logout.php'
        ];
    } elseif (isset($_SESSION['bank_manager'])) {
        return [
            'Logout' => '../bank_manager/logout.php'
        ];
    } elseif (isset($_SESSION['car_dealer'])) {
        return [
            'Logout' => '../car_dealer/logout.php'
        ];
    } elseif (isset($_SESSION['visitor'])) {
        return [
            'Logout' => '../visitor/logout.php'
        ];
    } else {
        return [];
    }
}

$navLinks = getRoleNavigation();

if (empty($navLinks)) {
    // If no user is logged in, redirect to the login page
    header('Location: ../index.php');
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <title>Dashboard</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 0;
            padding: 0;
            background-color: #f4f4f4;
        }
        .navbar {
            background-color: #007bff;
            color: white;
            padding: 15px;
            text-align: right;
        }
        .navbar a {
            color: white;
            text-decoration: none;
            font-size: 18px;
            padding: 10px 20px;
            background-color: #ff4757;
            border-radius: 5px;
            transition: background-color 0.3s ease;
        }
        .navbar a:hover {
            background-color: #ff6b81;
        }
        .navbar .logout {
            margin-right: 20px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <?php foreach ($navLinks as $name => $url) { ?>
            <a href="<?php echo $url; ?>" class="logout"><?php echo $name; ?></a>
        <?php } ?>
    </div>
</body>
</html>
