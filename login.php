    <?php
        session_start();


        $correct_email = "choro@gmail.com";
        $correct_password_hash = password_hash("Bodgie23!", PASSWORD_DEFAULT);

        $error = "";

    if (isset($_POST['login'])) {
        $email = $_POST['email'];
        $password = $_POST['password'];

    
    if ($email === $correct_email && password_verify($password, $correct_password_hash)) {
        $_SESSION['user'] = $email;
        echo "Login successful! Welcome, " . $_SESSION['user'];
        header("Location: index.php");
        exit();
    } else {
        $error = "Invalid credentials. Please try again.";
    }
}
?>

<!DOCTYPE html>
<html>
<body>
    <h2>Login</h2>
    <?php if($error) echo "<p style='color:red;'>$error</p>"; ?>
    
    <form method="post" action="">
        <input type="email" name="email" placeholder="Email" required><br><br>
        <input type="password" name="password" placeholder="Password" required><br><br>
        <button type="submit" name="login">Login</button>
    </form>
</body>
</html>