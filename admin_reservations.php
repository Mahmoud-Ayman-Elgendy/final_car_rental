<?php
include 'db_connect.php';

if (isset($_POST['update_res_status'])) {
    $id = $_POST['res_id'];
    $stat = $_POST['res_status']; 

    $db_status = ($stat == 'accepted') ? 'active' : $stat; 
    
    mysqli_query($conn, "UPDATE reservations SET status='$db_status' WHERE reservation_id='$id'");

    $find = mysqli_query($conn, "SELECT car_id FROM reservations WHERE reservation_id='$id'");
    $row = mysqli_fetch_assoc($find);
    $cid = $row['car_id'];

    if ($stat == 'cancelled' || $stat == 'completed') {
        mysqli_query($conn, "UPDATE cars SET status='active' WHERE car_id='$cid'");
        $msg = "Reservation ended. Car is AVAILABLE (Active) again.";
    } elseif ($stat == 'accepted') {
        mysqli_query($conn, "UPDATE cars SET status='rented' WHERE car_id='$cid'");
        $msg = "Reservation Accepted. Car is now RENTED.";
    } elseif ($stat == 'pending') {
        mysqli_query($conn, "UPDATE cars SET status='rented' WHERE car_id='$cid'");
        $msg = "Status changed to Pending.";
    }
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Reservations</title>
    <link rel="stylesheet" href="style.css">
    <style>
        table { font-size: 13px; }
        th, td { 
            padding: 10px 5px; 
            text-align: center; 
            border-bottom: 1px solid #ddd;
        }
        th { background-color: #f4f4f4; }
    </style>
</head>
<body>
    <div class="container wide">
        <?php include 'admin_nav.php'; ?>
        
        <h2>Reservations Management</h2>
        <?php if(isset($msg)) echo "<p class='alert-success'>$msg</p>"; ?>

        <table>
            <tr>
                <th>SSN</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Car Model</th>
                <th>Plate ID</th>
                <th>Office</th>
                <th>Start Date</th>
                <th>End Date</th>
                <th>Cost</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            $sql = "SELECT reservations.*, cars.model, cars.plate_id, offices.office_name, customers.fname, customers.lname 
                    FROM reservations 
                    JOIN cars ON reservations.car_id = cars.car_id
                    JOIN customers ON reservations.customer_ssn = customers.ssn
                    JOIN offices ON cars.car_id = offices.car_id
                    ORDER BY reservation_id DESC";

            $res = mysqli_query($conn, $sql);
            
            while ($row = mysqli_fetch_assoc($res)) {

                echo "<tr>";
                echo "<td>" . $row['customer_ssn'] . "</td>";
                echo "<td>" . $row['fname'] . "</td>";
                echo "<td>" . $row['lname'] . "</td>";
                echo "<td>" . $row['model'] . "</td>";
                echo "<td>" . $row['plate_id'] . "</td>";
                echo "<td>" . $row['office_name'] . "</td>";
                echo "<td>" . $row['start_date'] . "</td>";
                echo "<td>" . $row['end_date'] . "</td>";
                echo "<td>$" . number_format($row['payment'], 2) . "</td>";
                echo "<td>" . strtoupper($row['status']) . "</td>";
                
                echo "<td>
                        <form method='POST' style='display:inline-flex; gap:5px;'>
                            <input type='hidden' name='res_id' value='".$row['reservation_id']."'>
                            <select name='res_status' style='padding:5px;'>
                                <option value='accepted'>Accept</option>
                                <option value='completed'>Complete</option>
                                <option value='cancelled'>Cancel</option>
                                <option value='pending' >Pending</option>
                            </select>
                            <button type='submit' name='update_res_status' class='btn-update'>Set</button>
                        </form>
                      </td>";
                echo "</tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>