<?php include 'db_connect.php'; ?>
<!DOCTYPE html>
<html>
<head>
    <title>Reports</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container wide">
        <?php include 'admin_nav.php'; ?>
        
        <h2>System Reports</h2>
        
        <div class="report-section">
            <h3>1. Daily Payments</h3>
            <form method="POST">
                From: <input type="date" name="start_date" required> 
                To:   <input type="date" name="end_date" required>
                <button type="submit" name="btn_report_1" class="btn-login">Generate</button>
            </form>

            <?php
            if(isset($_POST['btn_report_1'])) {
                $start = $_POST['start_date'];
                $end   = $_POST['end_date'];
                
                $sql = "SELECT start_date, SUM(payment) as total_money, COUNT(*) as count 
                        FROM reservations 
                        WHERE start_date BETWEEN '$start' AND '$end' 
                        AND status IN ('completed', 'accepted', 'rented') 
                        GROUP BY start_date";
                
                $result = mysqli_query($conn, $sql);
                
                if(mysqli_num_rows($result) > 0) {
                    echo "<table>";
                    echo "<tr> <th>Date</th> <th>Rentals</th> <th>Total Revenue</th> </tr>";
                    
                    $grand_total = 0;
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['start_date'] . "</td>";
                        echo "<td>" . $row['count'] . " Rentals</td>";
                        echo "<td>$" . number_format($row['total_money'], 2) . "</td>";
                        echo "</tr>";
                        $grand_total += $row['total_money'];
                    }
                    echo "<tr><td colspan='2'><strong>TOTAL REVENUE</strong></td><td><strong>$" . number_format($grand_total, 2) . "</strong></td></tr>";
                    echo "</table>";
                } else {
                    echo "<p>No payments found.</p>";
                }
            }
            ?>
        </div>

        <hr>

        <div class="report-section">
            <h3>2. Reservations List</h3>
            <form method="POST">
                From: <input type="date" name="start_date" required> 
                To:   <input type="date" name="end_date" required>
                <button type="submit" name="btn_report_2" class="btn-login">Show</button>
            </form>

            <?php
            if(isset($_POST['btn_report_2'])) {
                $start = $_POST['start_date'];
                $end   = $_POST['end_date'];
                
                $sql = "SELECT reservations.*, customers.fname, customers.lname, cars.model, cars.plate_id, offices.office_name 
                        FROM reservations 
                        JOIN cars ON reservations.car_id = cars.car_id 
                        JOIN customers ON reservations.customer_ssn = customers.ssn
                        JOIN offices ON cars.car_id = offices.car_id
                        WHERE reservations.start_date >= '$start' AND reservations.end_date <= '$end'";
                        
                $result = mysqli_query($conn, $sql);
                
                if(mysqli_num_rows($result) > 0) {
                    echo "<table>";
                    echo "<tr> <th>Dates</th> <th>Customer</th> <th>Car</th> <th>Office</th> <th>Status</th> </tr>";
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['start_date'] . " to " . $row['end_date'] . "</td>";
                        echo "<td>" . $row['fname'] . " " . $row['lname'] . "</td>";
                        echo "<td>" . $row['model'] . " (" . $row['plate_id'] . ")</td>";
                        echo "<td>" . ($row['office_name'] ? $row['office_name'] : "N/A") . "</td>";
                        echo "<td>" . $row['status'] . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p>No reservations found.</p>";
                }
            }
            ?>
        </div>

        <hr>

        <div class="report-section">
            <h3>3. Customer History</h3>
            <form method="POST">
                <input type="text" name="ssn_input" placeholder="Enter Customer SSN" required>
                <button type="submit" name="btn_report_3" class="btn-login">Search</button>
            </form>

            <?php
            if(isset($_POST['btn_report_3'])) {
                $ssn = $_POST['ssn_input'];
                $sql = "SELECT reservations.*, cars.model, cars.plate_id 
                        FROM reservations 
                        JOIN cars ON reservations.car_id = cars.car_id 
                        WHERE customer_ssn = '$ssn'";
                $result = mysqli_query($conn, $sql);
                
                if(mysqli_num_rows($result) > 0) {
                    echo "<table>";
                    echo "<tr> <th>Car</th> <th>Dates</th> <th>Cost</th> <th>Status</th> </tr>";
                    while($row = mysqli_fetch_assoc($result)) {
                        echo "<tr>";
                        echo "<td>" . $row['model'] . " (" . $row['plate_id'] . ")</td>";
                        echo "<td>" . $row['start_date'] . " - " . $row['end_date'] . "</td>";
                        echo "<td>$" . $row['payment'] . "</td>";
                        echo "<td>" . $row['status'] . "</td>";
                        echo "</tr>";
                    }
                    echo "</table>";
                } else {
                    echo "<p>No history found.</p>";
                }
            }
            ?>
        </div>

        <hr>

        <div class="report-section">
            <h3>4. Check Status on Specific Day</h3>
            <form method="POST">
                Check Date: <input type="date" name="check_date" required>
                <button type="submit" name="btn_report_4" class="btn-login">Check Status</button>
            </form>

            <?php
            if(isset($_POST['btn_report_4'])) {
                $date = $_POST['check_date'];
                echo "<p>Status for: <strong>$date</strong></p>";
                
                echo "<table>";
                echo "<tr> <th>Model</th> <th>Plate</th> <th>Current Status</th> </tr>";
                
                $all_cars = mysqli_query($conn, "SELECT * FROM cars");
                
                while($car = mysqli_fetch_assoc($all_cars)) {
                    $car_id = $car['car_id'];
                    
                    $check_sql = "SELECT * FROM reservations 
                                  WHERE car_id = '$car_id' 
                                  AND '$date' >= start_date 
                                  AND '$date' <= end_date 
                                  AND status IN ('accepted', 'rented')";
                                  
                    $check_result = mysqli_query($conn, $check_sql);
                    
                    if(mysqli_num_rows($check_result) > 0) {
                        $status_text = "<span style='color:red; font-weight:bold;'>RENTED</span>";
                    } else {
                        if($car['status'] == 'out of service') {
                             $status_text = "<span style='color:orange; font-weight:bold;'>OUT OF SERVICE</span>";
                        } elseif($car['status'] == 'rented') {
                             $status_text = "<span style='color:red; font-weight:bold;'>RENTED</span>";
                        } else {
                             $status_text = "<span style='color:green; font-weight:bold;'>AVAILABLE</span>";
                        }
                    }
                    
                    echo "<tr>";
                    echo "<td>" . $car['model'] . "</td>";
                    echo "<td>" . $car['plate_id'] . "</td>";
                    echo "<td>" . $status_text . "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            }
            ?>
        </div>

    </div>
</body>
</html>