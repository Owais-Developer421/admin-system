<?php
session_start();
include 'db.php';
if (!isset($_SESSION['hospital_id'])) {
     header('Location: hospital_login.php'); 
     exit; }
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']);
    if ($_GET['action'] == 'approve') {
        mysqli_query($con, "UPDATE appointments SET status='approved' WHERE id=$id");
    }
    if ($_GET['action'] == 'reject') {
        mysqli_query($con, "UPDATE appointments SET status='rejected' WHERE id=$id");
    }
}
header('Location: hospital_dashboard.php');
exit;
?>
