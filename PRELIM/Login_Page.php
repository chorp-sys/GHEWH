<?php
session_start();

// Mock Up Credentials :)
$valid_username = "admin";
$valid_password = "password123";

$error = "";

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $user = $_POST['username'];
    $pass = $_POST['password'];

    if ($user === $valid_username && $pass === $valid_password) {
        $_SESSION['loggedin'] = true;
        header("Location: dashboard.php");
        exit;
    } else {
        $error = "Invalid username or password!";
    }
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Simple Login</title>
</head>
<body>
    <h2>Login</h2>
    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
    
    <form method="post" action="">
        <label>Username:</label><br>
        <input type="text" name="username" required><br><br>
        
        <label>Password:</label><br>
        <input type="password" name="password" required><br><br>
        
        <button type="submit">Login</button>
    </form>
</body>
</html>
2. The Protected Page (dashboard.php)
You want to make sure people can't just type the URL and skip the login. This script checks for the session.

PHP
<?php
session_start();

if (!isset($_SESSION['loggedin'])) {
    header("Location: login.php");
    exit;
}
?>

<!DOCTYPE html>
<html>
<body>
    <h1>Welcome to the Dashboard!</h1>
    <p>You are logged in.</p>
    <a href="logout.php">Logout</a>
</body>
</html>