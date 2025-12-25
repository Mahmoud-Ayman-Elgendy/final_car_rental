<?php
$servername = "sql8.freesqldatabase.com";  
$username   = "sql8812592";               
$password   = "mFf8asBLWe";                
$dbname     = "sql8812592";               
$port       = 3306;                       
 


// Create the connection
$conn = mysqli_connect($servername, $username, $password, $dbname, $port);
// Check if connection failed
if (!$conn) {
    // Stop the script and show error
    die("Connection failed: " . mysqli_connect_error());
}
?>