<?php
session_start();
require "db.php";
$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = trim($_POST["username"]);
    $pass = $_POST["password"];

    if ($user == "" || $pass == "") {
        $error = "Please fill in all fields";
    } else {
        // Search for the account by username
        $stmt = $conn->prepare("SELECT * FROM users WHERE username = ?");
        $stmt->execute([$user]);
        $row = $stmt->fetch(PDO::FETCH_ASSOC);

        if (!$row || !password_verify($pass, $row["password"])) {
            $error = "Invalid username or password";
        } elseif ($row["status"] != "active") {
            $error = "This account is inactive";
        } else {
            // Create the session
            session_regenerate_id(true);
            $_SESSION["user_id"] = $row["user_id"];
            $_SESSION["name"] = $row["name"];
            $_SESSION["role"] = $row["role"];
            header("Location: dashboard.php");
            exit;
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Login</title>
    <style>
        body { font-family: Arial; background: #f2f4f7; }
        form { width: 300px; margin: 100px auto; padding: 25px; background: #fff; border-radius: 8px; }
        input, button { width: 100%; padding: 10px; margin-top: 10px; box-sizing: border-box; }
        button { background: #1f5fbf; color: #fff; border: 0; }
        p { color: red; }
    </style>
</head>
<body>
    <form method="post">
        <h2>Login</h2>
        <p><?= $error ?></p>
        <input type="text" name="username" placeholder="Username">
        <input type="password" name="password" placeholder="Password">
        <button type="submit">Login</button>
    </form>
</body>
</html>