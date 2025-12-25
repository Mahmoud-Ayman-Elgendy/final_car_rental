<?php
include 'db_connect.php';
session_start();

if (isset($_POST['login'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];

    $sql = "SELECT * FROM customers WHERE email='$email' AND password='$pass'";
    $result = mysqli_query($conn, $sql);

    if (mysqli_num_rows($result) == 1) {
        $row = mysqli_fetch_assoc($result);
        
        $_SESSION['user_ssn'] = $row['ssn'];
        $_SESSION['user_name'] = $row['fname']; 
        
        header("Location: customer_dashboard.php"); 
        exit();
    } else {
        $error = "Wrong email or password";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customer Login</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container sm">
        <div class="nav"><a href="index.php">Home</a></div>
        <h2>Customer Login</h2>
        <form method="POST" class="form-col">
            <input type="email" name="email" placeholder="Email" required>
            <input type="password" name="password" placeholder="Password" required>
            <button type="submit" name="login" class="btn-login">Login</button>
        </form>
        <?php if(isset($error)) echo "<p class='alert alert-error'>".$error."</p>"; ?>
        <p>New here? <a href="customer_register.php">Create Account</a></p>
    </div>
</body>
</html>