<?php
include 'db_connect.php';

if (isset($_POST['add_car'])) {
    $model = $_POST['model'];
    $year = $_POST['year'];
    $plate = $_POST['plate_id'];
    $color = $_POST['color'];
    $price = $_POST['price'];
    $office_name = $_POST['office_name'];
    $location = $_POST['location'];
    
    $sql_car = "INSERT INTO cars (model, year, plate_id, color, status, price) 
                VALUES ('$model', '$year', '$plate', '$color', 'active', '$price')";
    if (mysqli_query($conn, $sql_car)) {
        $new_id = mysqli_insert_id($conn);
        mysqli_query($conn, "INSERT INTO offices VALUES ('$new_id', '$office_name', '$location')");
        $msg = "Car Added Successfully!";
    }
}

if (isset($_POST['delete_car'])) {
    $target_id = $_POST['car_id'];
    mysqli_query($conn, "DELETE FROM cars WHERE car_id='$target_id'");
    mysqli_query($conn, "DELETE FROM offices WHERE car_id='$target_id'"); 
    $msg = "Car Deleted.";
}

if (isset($_POST['update_car_status'])) {
    $id = $_POST['car_id'];
    $new_status = $_POST['car_status'];
    mysqli_query($conn, "UPDATE cars SET status='$new_status' WHERE car_id='$id'");
    $msg = "Car status updated.";
}
?>
<!DOCTYPE html>
<html>
<head>
    <title>Manage Cars</title>
    <link rel="stylesheet" href="style.css?v=<?php echo time(); ?>">
</head>
<body>
    <div class="container wide">
        <?php include 'admin_nav.php'; ?>
        
        <h2>Car Inventory</h2>
        <?php if(isset($msg)) echo "<p class='alert-success'>$msg</p>"; ?>

        <div style="background:#f9f9f9; padding:15px; border:1px solid #ddd; margin-bottom:20px;">
            <h3>Add New Car</h3>
            <form method="POST" style="flex-wrap:wrap; gap:10px;">
                <input type="text" name="model" placeholder="Model" required>
                <input type="number" name="year" placeholder="Year" required>
                <input type="text" name="plate_id" placeholder="Plate" required>
                <input type="text" name="color" placeholder="Color" required>
                <input type="number" name="price" placeholder="Price" step="0.01" required>
                <input type="text" name="office_name" placeholder="Office" required>
                <input type="text" name="location" placeholder="Location" required>
                <button type="submit" name="add_car" class="btn-login">Add Car</button>
            </form>
        </div>

        <table>
             <tr>
                 <th>Model</th>
                 <th>Year</th>   <th>Color</th>  <th>Plate</th>
                 <th>Price</th>
                 <th>Office</th>
                 <th>Status</th>
                 <th>Update Status</th>
                 <th>Action</th>
             </tr>
             <?php
             $sql = "SELECT cars.*, offices.office_name, offices.office_location 
                     FROM cars 
                     JOIN offices ON cars.car_id = offices.car_id";
             
             $inv = mysqli_query($conn, $sql);
             
             while ($r = mysqli_fetch_assoc($inv)) {
                 $st_class = ($r['status'] == 'active') ? 'status-active' : 'status-rented';
                 echo "<tr>";
                 echo "<td>".$r['model']."</td>";
                 echo "<td>".$r['year']."</td>";   
                 echo "<td>".$r['color']."</td>";  
                 echo "<td>".$r['plate_id']."</td>";
                 echo "<td>$".$r['price']."</td>";
                 echo "<td>" . $r['office_name'] . " (" . $r['office_location'] . ")" . "</td>";
                 echo "<td class='$st_class'>".strtoupper($r['status'])."</td>";
                 echo "<td>
                     <form method='POST' style='display:inline-flex; gap:5px;'>
                     <input type='hidden' name='car_id' value='".$r['car_id']."'>
                      <select name='car_status' style='padding:5px;'>
                          <option value='active'>Active</option>
                          <option value='out of service'>Out of Service</option>
                        </select>
                        <button type='submit' name='update_car_status' class='btn-update' style='padding:5px 10px;'>Set</button>
                          </form>
                     </td>";
                 

                 echo "<td>
                        <form method='POST' onsubmit='return confirm(\"Delete this car?\");'>
                            <input type='hidden' name='car_id' value='".$r['car_id']."'>
                            <button type='submit' name='delete_car' class='btn-delete'>X</button>
                        </form>
                       </td>";
                 echo "</tr>";
             }
             ?>
        </table>
    </div>
</body>
</html>