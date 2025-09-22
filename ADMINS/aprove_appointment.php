<?php
include 'db.php';
$id = $_GET['id'];
mysqli_query($con, "UPDATE tb_appointment SET status='approval' WHERE id=$id");
header("Location: view_appointment.php");
?>
