<?php
include 'db_connect.php';
session_start();

if (!isset($_GET['car_id'])) {
    header("Location: customer_dashboard.php");
    exit();
}

$car_id = $_GET['car_id'];
$ssn = $_SESSION['user_ssn'];

$q = mysqli_query($conn, "SELECT * FROM cars WHERE car_id='$car_id'");
$car = mysqli_fetch_assoc($q);
$price = $car['price'];
$model = $car['model'];

if (isset($_POST['confirm'])) {
    $s = $_POST['start_date'];
    $e = $_POST['end_date'];
    
    $diff = strtotime($e) - strtotime($s);
    $days = abs(round($diff / 86400)); 
    if ($days == 0) $days = 1; 
    $pay = $days * $price;

    $sql1 = "INSERT INTO reservations (customer_ssn, car_id, start_date, end_date, payment, status) 
             VALUES ('$ssn', '$car_id', '$s', '$e', '$pay', 'pending')";
    

    $sql2 = "UPDATE cars SET status='rented' WHERE car_id='$car_id'";

    if (mysqli_query($conn, $sql1) && mysqli_query($conn, $sql2)) {
        echo "<script>alert('Reservation Sent. Cost: $$pay'); window.location='customer_dashboard.php';</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>
<!DOCTYPE html>
<html>
<head><link rel="stylesheet" href="style.css"></head>
<body>
    <div class="container narrow">
        <div class="nav"><a href="customer_dashboard.php">Back to Dashboard</a></div>
        <h2>Reserve: <?php echo $model; ?></h2>
        
        <form method="POST" class="form-col">
            <label>Pickup Date:</label> 
            <input type="date" name="start_date" required>
            
            <label>Return Date:</label> 
            <input type="date" name="end_date" required>
            
            <p><strong>Rate:</strong> $<?php echo $price; ?> / day</p>
            <p style="color:#007bff; font-size:13px;">Note: Status will be PENDING until Admin accepts.</p>
            
            <button type="submit" name="confirm" class="btn-reserve">Submit Request</button>
        </form>
    </div>
</body>
</html>