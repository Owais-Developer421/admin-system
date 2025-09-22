<?php
session_start();
if (!isset($_SESSION['email'])) {
    header('Location: admin_login.php');
    exit();
}

 include 'db.php'; 


$hospitalResult = mysqli_query($con, "SELECT COUNT(*) as total FROM tb_hospital WHERE status='active'");
$hospitalCount = mysqli_fetch_assoc($hospitalResult)['total'];

$patientResult = mysqli_query($con, "SELECT COUNT(*) as total FROM tb_patient WHERE status='active'");
$patientCount = mysqli_fetch_assoc($patientResult)['total'];

$appointmentResult = mysqli_query($con, "SELECT COUNT(*) as total FROM tb_appointment");
$appointmentCount = mysqli_fetch_assoc($appointmentResult)['total'];

$pendingHospitals = mysqli_query($con, "SELECT COUNT(*) as total FROM tb_hospital WHERE status='pending'");
$pendingHospitalCount = mysqli_fetch_assoc($pendingHospitals)['total'];

$feedbackresult = mysqli_query($con, "SELECT COUNT(*) as total from tb_patient_feedback");
$feedbackCount = mysqli_fetch_assoc($feedbackresult)['total'];

$covidresult = mysqli_query($con, "SELECT COUNT(*) as total FROM tb_covid_test");
$covidCount = mysqli_fetch_assoc($covidresult)['total'];

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <title>Bootstrap Example</title>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    <style>
        body {
            background-color: rgb(255, 251, 251);
            max-width: 1300px;
            /* color: #f1f1f1; */
        }

        /* Set height of the grid so .sidenav can be 100% (adjust as needed) */
      

        .dashboard {
            /* background-color: #bd0e0e; */
            /* height: 150px; */
            width: 70vw;
            border-radius: 4px;
            margin-left: 2rem;
            margin-top: 2rem;
            display: flex;
            justify-content: space-between;
            align-items: center;
            letter-spacing: 1px;
        }
        .dashboard span{
            font-size: 12px;
            color: #171718;
        }
        .dashboard i{
            font-size: 4rem ;
            color: #009688  ;
        }
        .dashboard h4{
            color: #009688;
        }   
        .margin{
         margin-top: 12rem;
        }
        .end span   {
            font-weight: 500;
            color: #009688;
            letter-spacing: .45px;
        }

        .col-sm-3 .well {
            /* background-color: green; */
            background-color: #009688;
            /* margin-top: 6rem; */
            height: 150px;
            margin-left: 1.5rem;
            border-radius: 4px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            font-size: 2.5rem;
            color: white;
            letter-spacing: .55px;
        }

        

        /* On small screens, set height to 'auto' for the grid */
        @media screen and (max-width: 767px) {
            .row.content {
                height: auto;
            }
        }
        @media (max-width: 1000px) {
            .col-sm-3 .well{
                flex-direction: column;
            }
        }
         @media (max-width: 865px) {
            .col-sm-3 .well{
                font-size: 1.5rem;
                height: 120px;
            }
        }
    </style>
</head>

<body>

   <?php include ('sidebar.php') ?>
            

            <div class="col-sm-8 dashboard">
                <div style="display: flex; align-items: center; gap: 1rem;">
                    <i class="fa-solid fa-gauge"></i>
                    <h4></i>Dashboard <br><span> Dashboard Features</span></h4>
                </div>
                <div class="end">
                    Home / <span>Dashboard</span>
                </div>
            </div>
            
            <div class="margin">
                <div class="col-sm-3">
                    <div class="well">
                        <div>
                        <p><i class="fa-solid fa-hospital"></i></p>
                        <p>Active Hospital</p>
                        </div>
                        <p><?php echo $hospitalCount; ?></ps>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="well">
                        <div>
                        <p><i class="fa-solid fa-user-doctor"></i>  </p>
                        <p>Appointments</p>
                        </div>
                        <div>
                            <p><?php echo $appointmentCount; ?></p>
                        </div>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="well">
                        <div>
                        <p><i class="fa-solid fa-bed-pulse"></i></p>
                        <p>Active Patient</p>
                        </div>
                        <p><?php echo $patientCount; ?></p>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="well">
                        <div>
                        <p><i class="fa-solid fa-virus-covid"></i>  </p>
                        <p>Covid Test</p>
                        </div>
                        <div>
                            <p><?php echo $covidCount; ?></p>
                        </div>
                    </div>
                </div>

               <div class="col-sm-3">
                    <div class="well">
                        <div>
                        <p><i class="fa-solid fa-user-nurse"></i>  </p>
                        <p>Request</p>
                        </div>
                        <div>
                            <p><?php echo $pendingHospitalCount; ?></p>
                        </div>
                    </div>
                </div>

                <div class="col-sm-3">
                    <div class="well">
                        <div>
                        <p><i class="fa-solid fa-star"></i>  </p>
                        <p>Feedback</p>
                        </div>
                        <div>
                            <p><?php echo $feedbackCount; ?></p>
                        </div>
                    </div>
                </div>
            </div>
</body>
</html>
          <!-- backend work start ----------------------------------->

