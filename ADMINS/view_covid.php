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
</style>
<?php
include ('db.php');
include ('sidebar.php');
?>
    <center>
    <h1>Covid-Test List</h1>
    <table border="2">
        <tr>
            <th>Patient</th>
            <th>Hospital</th>
            <th>Date</th>
            <th>Status</th>
        </tr>
    </table>
    </center>
<?php 
$result = mysqli_query($con, "SELECT c.*, p.name as pname, h.name as hname from tb_covid_test c 
JOIN tb_patient p on c.p_id = p_id
JOIN tb_hospital h on c.h_id = h_id
");
while ($show = mysqli_fetch_assoc($result)) {
    echo "
     <tr>
     <td>{$show['pname']}</td>
     <td>{$show['hname']}</td>
     <td>{$show['A_Date']}</td>
     <td>{$show['result']}</td>
     <td>";
    if ($show['result'] === "positive" || $show['result'] === "negative") {
    echo "<a href='covid_positive.php?id={$show['id']}'>Positive</a> |
          <a href='covid_negative.php?id={$show['id']}'>Negative</a>";
} else {
    echo "-------";
}

     echo " </td></tr> ";
}
?>