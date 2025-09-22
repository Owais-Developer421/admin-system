<?php
session_start();

if (!isset($_SESSION['hospital_id'])) {
    header("Location: hospital-login.php");
    exit();
}

include 'db.php'; // DB connection

// Fetch hospital name
$hospital_id = $_SESSION['hospital_id'];
$stmt = $con->prepare("SELECT name FROM tb_hospital WHERE id = ?");
$stmt->bind_param("i", $hospital_id);
$stmt->execute();
$hospital_result = $stmt->get_result();
$hospital = $hospital_result->fetch_assoc();
$hospital_name = $hospital['name'] ?? 'Hospital';

// Approve/Reject action
if (isset($_GET['action']) && isset($_GET['id'])) {
    $id = intval($_GET['id']); // appointment_id
    $action = $_GET['action'];

    if ($action == 'approval') {
        $stmt = $con->prepare("UPDATE tb_appointment SET status = 'hospital_approved' WHERE id = ?");
    } elseif ($action == 'reject') {
        $stmt = $con->prepare("UPDATE tb_appointment SET status = 'rejected' WHERE id = ?");
    }

    if (isset($stmt)) {
        $stmt->bind_param("i", $id);
        $stmt->execute();
    }
    header("Location: Dashboard.php");
    exit();
}


// Result update
if (isset($_POST['update_result'])) {
    $id = intval($_POST['id']);
    $result = $_POST['result'];

    $stmt = $con->prepare("UPDATE tb_patient SET image = ? WHERE id = ?");
    $stmt->bind_param("si", $result, $id);
    $stmt->execute();
    header("Location: Dashboard.php");
    exit();
}

// Fetch patients

$result = $con->query("
    SELECT a.id AS appointment_id, a.A_Date, a.status AS appointment_status,
           p.name AS patient_name, p.contact AS patient_contact, p.email AS patient_email,
           p.gender AS patient_gender, p.city AS patient_city, p.address AS patient_address,
           p.image AS patient_image,
           v.name AS vaccine_name
    FROM tb_appointment a
    JOIN tb_patient p ON a.p_id = p.id
    JOIN tb_vaccines v ON a.v_id = v.id
    WHERE a.h_id = '$hospital_id'
    ORDER BY a.A_Date DESC
");

?>
<!DOCTYPE html>
<html>
<head>
    <title><?= $hospital_name; ?> Dashboard</title>
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css">
</head>
<body class="bg-light">

<div class="container mt-4">
    <!-- Top bar -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><?= $hospital_name; ?> Dashboard</h2>
        <a href="hospital-logout.php" class="btn btn-outline-danger">Logout</a>
    </div>

    <!-- Patient Information Heading -->
    <h4 class="mb-3">Patient Information</h4>

    <table class="table table-bordered table-striped">
     <thead class="thead-dark">
    <tr>
        <th>Image</th>
        <th>Name</th>
        <th>Contact</th>
        <th>Email</th>
        <th>Gender</th>
        <th>City</th>
        <th>Address</th>
        <th>Status</th>
        <th>Result</th>
        <th>Actions</th>
    </tr>
</thead>
       <tbody>
<?php while ($row = $result->fetch_assoc()) { ?>
<tr>
    <!-- Image Column -->

<td>
<?php if(!empty($row['patient_image'])): ?>
     <img src="<?php echo 'http://localhost/CovidCares/patient/' . $row['patient_image']; ?>" width="100" height="70px" alt="patient image">
<?php else: ?>
    No image
<?php endif; ?>
</td>









    <td><?= $row['patient_name']; ?></td>
<td><?= $row['patient_contact']; ?></td>
<td><?= $row['patient_email']; ?></td>
<td><?= $row['patient_gender']; ?></td>
<td><?= $row['patient_city']; ?></td>
<td><?= $row['patient_address']; ?></td>

<td><?= ucfirst(str_replace('_', ' ', $row['appointment_status'])); ?></td>


<td><?= $row['vaccine_name']; ?></td>

<td>
<a href="Dashboard.php?action=approve&id=<?= $row['appointment_id']; ?>" class="text-success font-weight-bold">Approve</a> | 
<a href="Dashboard.php?action=reject&id=<?= $row['appointment_id']; ?>" class="text-danger font-weight-bold">Reject</a>
</td>


            </tr>

            <!-- Result Modal -->
            <div class="modal fade" id="resultModal<?= $row['id']; ?>" tabindex="-1" role="dialog">
              <div class="modal-dialog" role="document">
                <form method="post">
                  <div class="modal-content">
                    <div class="modal-header">
                      <h5 class="modal-title">Update Result for <?= $row['name']; ?></h5>
                      <button type="button" class="close" data-dismiss="modal">&times;</button>
                    </div>
                    <div class="modal-body">
                      <input type="hidden" name="id" value="<?= $row['id']; ?>">
                      <input type="text" name="result" class="form-control" placeholder="Enter result" value="<?= $row['image']; ?>">
                    </div>
                    <div class="modal-footer">
                      <button type="submit" name="update_result" class="btn btn-primary">Save</button>
                    </div>
                  </div>
                </form>
              </div>
            </div>
            <?php } ?>
        </tbody>
    </table>
</div>

<script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.5.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
