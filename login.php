<?php
session_start();
require 'db.php';
$message = "";

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $stmt = $conn->prepare("SELECT User_ID, Username, Password_Hash FROM USERS WHERE Username = ?");
    $stmt->bind_param("s", $_POST['username']);
    $stmt->execute();
    $user = $stmt->get_result()->fetch_assoc();

    if ($user && password_verify($_POST['password'], $user['Password_Hash'])) {
        $_SESSION['user_id'] = $user['User_ID'];
        $_SESSION['username'] = $user['Username'];
        header("Location: home.php");
        exit;
    } else {
        $message = "Wrong username or password.";
    }
}
?>
<!DOCTYPE html>
<html>
<head><title>Login</title><link rel="stylesheet" href="style.css"></head>
<body>
<div class="box">
    <h2>Login</h2>
    <?php if (isset($_GET['registered'])) echo "<p class='ok'>Account created. Please log in.</p>"; ?>
    <p class="msg"><?php echo $message; ?></p>
    <form method="POST">
        Username <input type="text" name="username" required>
        Password <input type="password" name="password" required>
        <button type="submit">Login</button>
    </form>
    <p>No account? <a href="register.php">Register</a></p>
</div>
</body>
</html>