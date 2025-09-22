<?php
session_start();
include 'db.php';
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $pid = intval($_POST['pid']);
    $hid = intval($_POST['hid']);
    $date = mysqli_real_escape_string($con, $_POST['date']);
    $time = mysqli_real_escape_string($con, $_POST['time']);
    $vid = (isset($_POST['v_id']) && $_POST['v_id'] != '') ? intval($_POST['v_id']) : "NULL";
    $status = 'pending';

    // build query safely
    if ($vid === "NULL") {
        $iq = "INSERT INTO tb_appointment (p_id, h_id, A_Date, time, v_id, status) VALUES ($pid, $hid, '$date', '$time', NULL, '$status')";
    } else {
        $iq = "INSERT INTO tb_appointment (p_id, h_id, A_Date, time, v_id, status) VALUES ($pid, $hid, '$date', '$time', $vid, '$status')";
    }

    if (mysqli_query($con, $iq)) {
        header('Location: patient_dashboard.php');
        exit;
    } else {
        echo "Failed to submit request.";
    }
}
?>
