<head>
  <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Playwrite+AU+NSW:wght@100..400&family=Roboto:ital,wght@0,100..900;1,100..900&family=Space+Grotesk:wght@300..700&family=Varela+Round&display=swap');  body{
       font-family: "Inter", sans-serif;
  }
  h1{
    font-weight: 500;
    letter-spacing: 1px;
    margin-top: 1rem;
  }

  table th{
    padding: 1rem 3rem;
    text-transform: uppercase;
    letter-spacing: 1px;

    
  }
  table td{
    padding: 1rem 3rem;
    letter-spacing: 1px;
  }
</style>
<?php include 'db.php'; 
include ('sidebar.php')
?>
<div class="col-md-9">
<center>
<h3>Appointments</h3>
<table border="1">
<tr><th>Patient</th>
<th>Hospital</th>
<th>Date</th>
<th>Status</th>
<th>Action</th>
</tr>
</center>
</div>
<?php
$result = mysqli_query($con, "SELECT a.*, p.name as pname, h.name as hname FROM tb_appointment a
  JOIN tb_patient p ON a.p_id = p.id
  JOIN tb_hospital h ON a.h_id = h.id");

while ($roww = mysqli_fetch_assoc($result)) {
    echo "<tr>
            <td>{$roww['pname']}</td>
            <td>{$roww['hname']}</td>
            <td>{$roww['A_Date']}</td>
            <td>{$roww['status']}</td>
             <td>";
     if ($roww['status'] === "approval" || $roww['status'] === "reject") {
        echo "<a href='aprove_appointment.php?id={$roww['id']}'>Approve</a> |
        <a href='reject_appointment.php?id={$roww['id']}'>Reject</a>";
     }
     else{
        echo "-------";
     }
     echo " </td></tr> ";
}
?>
</table>
