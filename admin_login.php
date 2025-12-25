<?php
session_start();
if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    if ($email == "admin@admin.com" && $pass == "admin") {
        $_SESSION['admin'] = true;       
        header("Location: admin_dashboard.php"); 
        exit();
    } else {
        $error = "Invalid Admin Credentials";
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="container sm">
        <div class="nav"><a href="index.php">Home</a></div>
        <h2>Admin Login</h2>
        <form method="POST" class="form-col">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn-login">Login</button>
        </form>
        <?php if(isset($error)) echo "<p class='alert alert-error'>".$error."</p>"; ?>
    </div>
</body>
</html>