<?php
include 'db.php';
$id = $_GET['id'];
mysqli_query($con, "UPDATE tb_hospital SET status='active' WHERE id=$id");
header("Location: view_hospital.php");
?>


