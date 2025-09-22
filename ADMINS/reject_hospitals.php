<?php
include 'db.php';
$id = $_GET['id'];
mysqli_query($con, "UPDATE tb_patient SET status='deactive' WHERE id=$id");
header("Location: view_patient.php");

