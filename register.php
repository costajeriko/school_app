<?php
require 'db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $username = trim($_POST['username']);
    $email    = trim($_POST['email']);
    $password = $_POST['password'];

    if ($username == "" || $email == "" || $password == "") {
        $message = "Please fill all fields.";
    } else {
        $hash = password_hash($password, PASSWORD_DEFAULT);
        try {
            $stmt = $conn->prepare("INSERT INTO USERS (Username, Email, Password_Hash) VALUES (?, ?, ?)");
            $stmt->bind_param("sss", $username, $email, $hash);
            $stmt->execute();
            header("Location: login.php?registered=1");
            exit;
        } catch (mysqli_sql_exception $e) {
            $message = "Username or email already exists.";
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Register</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="box">
    <h2>Create Account</h2>
    <p class="msg"><?php echo $message; ?></p>
    <form method="POST">
        Username <input type="text" name="username" required>
        Email <input type="email" name="email" required>
        Password <input type="password" name="password" required>
        <button type="submit">Register</button>
    </form>
    <p>Already have an account? <a href="login.php">Login</a></p>
</div>
</body>
</html>