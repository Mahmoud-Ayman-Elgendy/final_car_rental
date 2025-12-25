<?php
include 'db_connect.php';
session_start();

if (!isset($_SESSION['user_ssn'])) {
    header("Location: customer_login.php");
    exit();
}
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>My Dashboard</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container">
        <div class="nav">
            <a href="logout.php" onclick="return confirm('Are you sure you want to Log Out?');">Logout</a>
        </div>
        
        <h2>Welcome, <?php echo $_SESSION['user_name']; ?></h2>

        <h3>My Reservations</h3>
        <table>
            <tr>
                <th>Car Model</th>
                <th>Year</th>
                <th>Color</th>
                <th>Pick-up Office</th>
                <th>Dates</th>
                <th>Total Cost</th>
                <th>Status</th>
            </tr>
            <?php
            $ssn = $_SESSION['user_ssn'];
            
            $sql = "SELECT reservations.*, cars.model, cars.year, cars.color, offices.office_name, offices.office_location 
                    FROM reservations 
                    JOIN cars ON reservations.car_id = cars.car_id 
                    JOIN offices ON cars.car_id = offices.car_id
                    WHERE reservations.customer_ssn='$ssn' 
                    ORDER BY reservation_id DESC";
            
            $res = mysqli_query($conn, $sql);
            
            if (mysqli_num_rows($res) > 0) {
                while ($row = mysqli_fetch_assoc($res)) {

                    echo "<tr>";
                    echo "<td>" . $row['model'] . "</td>";
                    echo "<td>" . $row['year'] . "</td>";
                    echo "<td>" . $row['color'] . "</td>";
                    echo "<td>" . $row['office_name'] . " (" . $row['office_location'] . ")" . "</td>";
                    echo "<td>" . $row['start_date'] . " to " . $row['end_date'] . "</td>";
                    echo "<td>$" . $row['payment'] . "</td>";
                    echo "<td>" . $row['status'] . "</td>";
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7'>No reservations found.</td></tr>";
            }
            ?>
        </table>

        <hr>

        <h3>Book New Car</h3>
        
        <form method="POST" style="flex-wrap: wrap; gap: 10px;">
            <input type="text" name="search_input" placeholder="Search Model, Color, Year, Plate, Office..." style="width: 300px;">
            <input type="number" name="max_price" placeholder="Max Price ($)" style="width: 120px;">
            <button type="submit" name="find" class="btn-login">Search</button>
            <a href="customer_dashboard.php" style="margin-top:5px; text-decoration:none; color:red;">Reset</a>
        </form>
        
        <table>
            <tr>
                <th>Model</th>
                <th>Year</th>
                <th>Color</th>
                <th>Price/Day</th>
                <th>Pick-up Location</th>
                <th>Status</th>
                <th>Action</th>
            </tr>
            <?php
            if(isset($_POST['find'])) {
                $in = $_POST['search_input'];
                $p  = $_POST['max_price'];
                
                $sql2 = "SELECT cars.*, offices.office_name, offices.office_location 
                         FROM cars 
                         JOIN offices ON cars.car_id = offices.car_id 
                         WHERE 
                           (
                               cars.model LIKE '%$in%' OR 
                               cars.color LIKE '%$in%' OR 
                               cars.year LIKE '%$in%' OR 
                               cars.plate_id LIKE '%$in%' OR 
                               offices.office_name LIKE '%$in%' OR
                               offices.office_location LIKE '%$in%'
                           )
                           AND (cars.price <= '$p' OR '$p' = '')";
                
            } else {
                $sql2 = "SELECT cars.*, offices.office_name, offices.office_location 
                         FROM cars 
                         JOIN offices ON cars.car_id = offices.car_id";
            }

            
            $res2 = mysqli_query($conn, $sql2);
            
            if (mysqli_num_rows($res2) > 0) {
                while ($row = mysqli_fetch_assoc($res2)) {
                    echo "<tr>";
                    echo "<td>" . $row['model'] . "</td>";
                    echo "<td>" . $row['year'] . "</td>";
                    echo "<td>" . $row['color'] . "</td>";
                    echo "<td>$" . $row['price'] . "</td>";
                    echo "<td>" . $row['office_name'] . " (" . $row['office_location'] . ")" . "</td>";

               
                    $display_status = strtoupper($row['status']);
                    
                    if($row['status'] == 'active') {
                        echo "<td class='status-active'>$display_status</td>";
                        echo "<td>
                                <a href='reserve_car.php?car_id=".$row['car_id']."'>
                                    <button class='btn-reserve'>Reserve</button>
                                </a>
                              </td>";
                    } else {
                        $css_class = ($row['status'] == 'rented') ? 'status-rented' : 'status-out';
                        echo "<td class='$css_class'>$display_status</td>";
                        echo "<td>
                                <button disabled class='btn-unavailable'>Unavailable</button>
                              </td>";
                    }
                    echo "</tr>";
                }
            } else {
                echo "<tr><td colspan='7' class='text-center'>No cars found matching your criteria.</td></tr>";
            }
            ?>
        </table>
    </div>
</body>
</html>