<?php
session_start();
require "db.php";

// Only the accountant can manage customers
if (!isset($_SESSION["user_id"])) {
    header("Location: login.php");
    exit;
}
if ($_SESSION["role"] != "accountant") {
    die("Access denied. <a href='dashboard.php'>Back</a>");
}

$error = "";
$success = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = trim($_POST["name"]);
    $phone = trim($_POST["phone"]);
    $address = trim($_POST["address"]);

    if ($name == "" || $phone == "") {
        $error = "Name and phone are required";
    } else {
        // Check that the customer does not already exist
        $stmt = $conn->prepare("SELECT customer_id FROM customers WHERE phone = ?");
        $stmt->execute([$phone]);

        if ($stmt->fetch()) {
            $error = "Customer already exists";
        } else {
            $stmt = $conn->prepare("INSERT INTO customers (name, phone, address) VALUES (?, ?, ?)");
            $stmt->execute([$name, $phone, $address]);
            $success = "Customer added successfully";
        }
    }
}

$customers = $conn->query("SELECT * FROM customers ORDER BY customer_id DESC")->fetchAll(PDO::FETCH_ASSOC);
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Add Customer</title>
    <style>
        body { font-family: Arial; width: 600px; margin: 40px auto; }
        input, button { width: 100%; padding: 10px; margin-top: 10px; box-sizing: border-box; }
        button { background: #1f5fbf; color: #fff; border: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 25px; }
        th, td { border: 1px solid #ccc; padding: 8px; text-align: left; }
    </style>
</head>
<body>
    <a href="dashboard.php">Back to Dashboard</a>
    <h2>Add Customer</h2>
    <p style="color:red"><?= $error ?></p>
    <p style="color:green"><?= $success ?></p>

    <form method="post">
        <input type="text" name="name" placeholder="Customer name">
        <input type="text" name="phone" placeholder="Phone">
        <input type="text" name="address" placeholder="Address">
        <button type="submit">Save</button>
    </form>

    <table>
        <tr><th>Name</th><th>Phone</th><th>Address</th></tr>
        <?php foreach ($customers as $c): ?>
        <tr>
            <td><?= htmlspecialchars($c["name"]) ?></td>
            <td><?= htmlspecialchars($c["phone"]) ?></td>
            <td><?= htmlspecialchars($c["address"]) ?></td>
        </tr>
        <?php endforeach; ?>
    </table>
</body>
</html>