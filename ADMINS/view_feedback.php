<?php include 'db.php'; 
include ('sidebar.php')
?>
<center>
<h3>Patient Feedbacks</h3>

</center>
<?php
$result = mysqli_query($con, "SELECT f.*, p.name FROM tb_patient_feedback f
  JOIN tb_patient p ON f.p_id = p_id ORDER BY id DESC");

while ($row = mysqli_fetch_assoc($result)) {
    echo "<center><p><b>{$row['name']}:</b> <br> {$row['message']}</p></center>";
}
?>

<style>
  h3{
    margin: 5rem 0; 
    font-weight: 600;
    letter-spacing: 1px;
  }
  p{
    font-size: 1.5rem;
  }
</style>
