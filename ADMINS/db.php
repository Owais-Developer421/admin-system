<?php  
$servername = 'localhost:3307';
$username = 'root';
$password = '';
$dbName = 'db_covid';

$con = mysqli_connect($servername,$username,$password,$dbName);
if (!$con) {
    die("Connection failed: " . mysqli_connect_error());
}
?>