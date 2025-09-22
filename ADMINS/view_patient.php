
<style>
@import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Playwrite+AU+NSW:wght@100..400&family=Roboto:ital,wght@0,100..900;1,100..900&family=Space+Grotesk:wght@300..700&family=Varela+Round&display=swap'); 
 body{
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
include('sidebar.php');
?>

<center>
<h1>All Patients</h1>
<table border="1">
<tr><th>Name</th>
<th>City</th>
<th>Gender</th>
<th>Status</th>
<th>Action</th>
</tr>
</center>
<?php
  $result = mysqli_query($con, "SELECT * FROM tb_patient");
  while ($p = mysqli_fetch_assoc($result)) {
      echo "<tr>
          <center>
              <td>{$p['name']}</td>
              <td>{$p['city']}</td>
              <td>{$p['email']}</td>
              <td>{$p['status']}</td>

              <td>";
      if ($p['status'] === 'deactive' || 'active') {
          echo "<a href='approve_hospitals.php?id={$p['id']}'>Approve</a> | 
                <a href='reject_hospitals.php?id={$p['id']}'>Reject</a>";
      } else {
          echo "-------";
      }
      echo "</td>
      </tr>";
  }
?>
</table>
