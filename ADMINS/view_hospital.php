
<style>
   @import url('https://fonts.googleapis.com/css2?family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&family=Nunito:ital,wght@0,200..1000;1,200..1000&family=Playwrite+AU+NSW:wght@100..400&family=Roboto:ital,wght@0,100..900;1,100..900&family=Space+Grotesk:wght@300..700&display=swap');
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
  .btn1{
    padding: 1rem;
    border-radius: 8px;
    background-color: #009688;
    color: white;
    border: none;
    font-weight: 700;
    letter-spacing: 1px;
    /* text-decoration: none; */
    cursor: pointer;
    /* float: right; */
    margin-left: 48rem;
    margin-bottom: .25rem;
  }
</style>
<?php include ('db.php');
include ('sidebar.php');
?>
<center>
<h1>All Hospital Requests</h1>
<table border="2">
  <a href="insert_hospital.php" ><button class="btn1">Create</button></a>
  <tr>
    <th>hospital</th>
    <th>City</th>
    <th>Email</th>
    <th>Status</th>
    <th>Action</th>
  </tr>
  </center>
  <?php
  $query = mysqli_query($con, "SELECT * FROM tb_hospital");
  while ($row = mysqli_fetch_assoc($query)) {
      echo "<tr>
              <td>{$row['name']}</td>
              <td>{$row['city']}</td>
              <td>{$row['email']}</td>
              <td>{$row['status']}</td>

              <td>";
      if ($row['status'] === 'deactive' || 'active') {
          echo "<a href='active_hospital.php?id={$row['id']}'>Active</a> | 
                <a href='deactive_hospital.php?id={$row['id']}'>Deactive</a>";
      } else {
          echo "-------";
      }
      echo "</td></tr>";
  }
  ?>
</table>
