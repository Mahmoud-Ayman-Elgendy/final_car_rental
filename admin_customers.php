<?php
include 'db_connect.php';

if (isset($_POST['delete_customer'])) {
    $target_ssn = $_POST['customer_ssn'];
    mysqli_query($conn, "DELETE FROM reservations WHERE customer_ssn='$target_ssn'");
    
    if(mysqli_query($conn, "DELETE FROM customers WHERE ssn='$target_ssn'")) {
        $msg = "Customer removed successfully.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Customers</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container wide">
        <?php include 'admin_nav.php'; ?>
        
        <h2>Customers</h2>
        <?php if(isset($msg)) echo "<p class='alert-success'>$msg</p>"; ?>

        <table>
            <tr>
                <th>SSN</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Address</th>
                <th>Action</th>
            </tr>
            <?php
            $sql = "SELECT * FROM customers";
            $cust_q = mysqli_query($conn, $sql);
            
            while($c = mysqli_fetch_assoc($cust_q)) {
                echo "<tr>";
                echo "<td>".$c['ssn']."</td>";
                echo "<td>".$c['fname']." ".$c['lname']."</td>";
                echo "<td>".$c['email']."</td>";
                echo "<td>".$c['phone']."</td>";
                echo "<td>".$c['address']."</td>"; 
                echo "<td>
                        <form method='POST' onsubmit='return confirm(\"Remove this customer?\");'>
                            <input type='hidden' name='customer_ssn' value='".$c['ssn']."'>
                            <button type='submit' name='delete_customer' class='btn-delete'>Remove</button>
                        </form>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>