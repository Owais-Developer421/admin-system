<?php
include 'db.php';
$id = $_GET['id'];
mysqli_query($con, "UPDATE tb_appointment SET status='reject' WHERE id=$id");
header("Location: view_appointment.php");
?>