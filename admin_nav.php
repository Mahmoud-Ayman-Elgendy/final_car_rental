<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Redirect if not logged in
if (!isset($_SESSION['admin'])) {
    header("Location: admin_login.php");
    exit();
}
?>
<div class="nav">
    <a href="admin_dashboard.php">Dashboard</a>
    <a href="admin_cars.php">Cars</a>
    <a href="admin_reservations.php">Reservations</a>
    <a href="admin_customers.php">Customers</a>
    <a href="admin_reports.php">Reports</a>
    
    <a href="logout.php" onclick="return confirm('Are you sure you want to Log Out?');" style="color:#dc3545;">Logout</a>
</div>