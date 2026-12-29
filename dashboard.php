<?php
session_start();

// Prevent access without login
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Dashboard</title>
    <style>
        body { font-family: Arial; text-align: center; margin-top: 80px; }
        a { display: inline-block; margin: 8px; padding: 12px 20px; background: #1f5fbf; color: #fff; text-decoration: none; border-radius: 6px; }
    </style>
</head>
<body>
    <h2>Accounting and Invoice Management System</h2>
    <p>Welcome, <?= htmlspecialchars($_SESSION["name"]) ?> (<?= $_SESSION["role"] ?>)</p>
    <a href="add_customer.php">Add Customer</a>
    <a href="logout.php">Logout</a>
</body>
</html>