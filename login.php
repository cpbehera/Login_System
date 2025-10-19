<?php
session_start();
include('db_connect.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $username = $_POST['username'];
    $password = $_POST['password'];

    $query = $conn->prepare("SELECT * FROM users WHERE username = ?");
    $query->bind_param("s", $username);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows == 1) {
        $user = $result->fetch_assoc();
        if (password_verify($password, $user['password'])) {
            $_SESSION['username'] = $username;
            header("Location: dashboard.php");
            exit;
        } else {
            $error = "Invalid password!";
        }
    } else {
        $error = "User not found!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Login</title>
  <link rel="stylesheet" href="style.css">
</head>
<body>

<form method="POST">
  <h2>Login</h2>
  <input type="text" name="username" placeholder="Enter Username" required>
  <input type="password" name="password" placeholder="Enter Password" required>
  <button type="submit">Login</button>
  <?php if (!empty($error)) echo "<p style='color:red;'>$error</p>"; ?>
  <p>Don’t have an account? <a href="register.php">Register here</a></p>
</form>
</body>
