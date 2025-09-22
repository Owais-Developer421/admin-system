<?php
include 'db.php';
$id = $_GET['id'];
mysqli_query($con, "UPDATE tb_hospital SET status='deactive' WHERE id=$id");
header("Location: view_hospital.php");

