<?php
include('db.php');
$id = $_GET['id'];
mysqli_query($con, "UPDATE tb_hospital SET status='rejected' WHERE id='$id'");
header("Location: admin_requests.php");
?>
