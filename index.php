<?php
session_start();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Employee Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>

    <!-- Navbar -->
    <div class="navbar">
        <a href="index.php">Home</a>
        <a href="dashboard.php">Dashboard</a>
        <a href="login.php">Login</a>
        <a href="register.php">Register</a>
    </div>

    <!-- Main Content -->
    <div class="container">
        <h2>Welcome to Employee Management System</h2>
        <p>This system allows admins to manage employee records easily.</p>

        <?php if (isset($_SESSION['username'])): ?>
            <p>You are logged in as <strong><?php echo $_SESSION['username']; ?></strong></p>
            <a href="logout.php"><button>Logout</button></a>
        <?php else: ?>
            <p><a href="login.php"><button>Login</button></a> or
            <a href="register.php"><button>Register</button></a></p>
        <?php endif; ?>
    </div>

    <!-- Footer -->
    <div class="footer">
        <p>&copy; <?php echo date("Y"); ?> Employee Management System</p>
    </div>

</body>
</html>
