<?php
$db_host = 'localhost'; 
$db_user = 'root';
$db_pass = '';
$db_name = 'hospital_db';  
$conn = null;
                
$conn = mysqli_connect($db_host, $db_user, $db_pass, $db_name);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
else {
     echo "Connected successfully";
}
?>
