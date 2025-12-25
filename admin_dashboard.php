<?php
include 'db_connect.php';
?>
<!DOCTYPE html>
<html>
<head>
    <title>Admin Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container wide">
        <?php include 'admin_nav.php'; ?>
        
        <h2>Dashboard Overview</h2>
        <p>Welcome, Administrator.</p>

        <?php
        $cars_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM cars"))['total'];
        $cust_count = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM customers"))['total'];
        $res_count  = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM reservations"))['total'];
        $rev_data   = mysqli_fetch_assoc(mysqli_query($conn, "SELECT SUM(payment) as total FROM reservations WHERE status='completed'"))['total'];  
        ?>

        <div class="dashboard-grid">
            <div class="stat-box">
                <h3><?php echo $cars_count; ?></h3>
                <p>Total Cars</p>
            </div>

            <div class="stat-box">
                <h3><?php echo $cust_count; ?></h3>
                <p>Customers</p>
            </div>

            <div class="stat-box">
                <h3><?php echo $res_count; ?></h3>
                <p>Reservations</p>
            </div>

            <div class="stat-box">
                <h3>$<?php echo $rev_data; ?></h3>
                <p>Total Revenue</p>
            </div>
        </div>
    </div>
</body>
</html>