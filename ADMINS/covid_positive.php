<?php include ('db.php'); 

$id = $_GET['id'];
mysqli_query($con, "UPDATE tb_covid_test SET result ='positive' WHERE id=$id");
header("Location: view_covid.php");
?>