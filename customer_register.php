<?php
include 'db_connect.php';

if (isset($_POST['register'])) {
    $ssn = $_POST['ssn'];
    $fname = $_POST['fname'];
    $lname = $_POST['lname'];
    $email = $_POST['email'];
    $phone = $_POST['phone'];
    $address = $_POST['address'];
    $pass = $_POST['password'];
    $confirm_pass = $_POST['confirm_password']; 

    if ($pass !== $confirm_pass) {
        $error = "Passwords do not match!";
    } else {
        $sql = "INSERT INTO customers (ssn, fname, lname, email, phone, address, password) 
                VALUES ('$ssn', '$fname', '$lname', '$email', '$phone', '$address', '$pass')";
        
        if (mysqli_query($conn, $sql)) {
            header("Location: customer_login.php");
            exit();
        } else {
            $error = "Error: " . mysqli_error($conn);
        }
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Customer Register</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container narrow">
        <div class="nav"><a href="index.php">Home</a></div>
        <h2>Customer Sign Up</h2>
        
        <?php if(isset($error)) echo "<p class='alert alert-error'>".$error."</p>"; ?>

        <form method="POST" class="form-col">
            <input type="text" name="ssn" placeholder="SSN" required>
            <input type="text" name="fname" placeholder="First Name" required>
            <input type="text" name="lname" placeholder="Last Name" required>
            <input type="text" name="phone" placeholder="Phone Number" required>
            <input type="text" name="address" placeholder="Address" required>
            <input type="email" name="email" placeholder="Email" required>
            
            <input type="password" name="password" placeholder="Password" required>
            <input type="password" name="confirm_password" placeholder="Confirm Password" required>
            
            <button type="submit" name="register" class="btn-login">Register</button>
        </form>
        <p>Already have an account? <a href="customer_login.php">Login</a></p>
    </div>
</body>
</html>