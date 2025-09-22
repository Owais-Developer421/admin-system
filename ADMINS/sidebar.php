<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
     <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/css/bootstrap.min.css">
    <script src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script src="https://maxcdn.bootstrapcdn.com/bootstrap/3.4.1/js/bootstrap.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.0/css/all.min.css" integrity="sha512-DxV+EoADOkOygM4IR9yXP8Sb2qwgidEmeqAEmDKIOfPRQZOWbXCzLC6vjbZyy0vPisbH2SyW27+ddLVCN+OMzQ==" crossorigin="anonymous" referrerpolicy="no-referrer" />
    
    <title>Document</title>
    <style>
          .row.content {
            height: 100vh;
            width: 100%;
        }
        .sidenav {
            background-color: #171718;
            color: white;
            height: 100%;
        }
        .sidenav h2{
           margin: 2rem 0;
           letter-spacing: 1px;
        }
        .admin{
            width: 100%;
            letter-spacing: 1px;
            padding: 2rem;
            background-color: #009688;
            margin: 1rem 0;
            display: flex;
            align-items: center ;
            gap: 2rem;
            letter-spacing: .85px;
            color: black;x
        }
        .admin span{
            color: white;
            text-transform: uppercase;
        }
        .admin img{
           border-radius: 50%;
           height: 50px;
        }
        .nav-pills{
            margin-left: 1rem;
        }
        .nav-pills a{
            color: white;
            letter-spacing: .45px;
            list-style: none;
            text-decoration: none;
        }
        .nav-pills a:hover{
            color: black;
        }
        @media (max-width: 916px) {
            .admin img{
             height: 30px;
            }
        }

         @media (max-width: 825px) {
            .admin span{
                font-size: 1.5rem;
            }
        }
    </style>
</head>
<body>
        <div class="row content col-md-3">
            <div class="col-sm-3 sidenav hidden-xs">
                <center>
                <h2>Health Admin</h2>
                </center>
                <div class="admin">
                <img src="images.jpeg" alt="">
                <h4>Welcome <br> <span>Mr.Admin</span></h4>
                </div>
                <ul class="nav nav-pills nav-stacked">
                    <li class="active"><a href="dashboard.php">Dashboard</a></li>
                    <li><a href="view_hospital.php">Hospitals</a></li>
                    <li><a href="view_patient.php">Patients</a></li>
                    <li><a href="view_appointment.php">Appointment</a></li>
                    <li><a href="view_covid.php">Covid-Test</a></li>
                    <li><a href="view_feedback.php">Feedback</a></li>
                    <li><a href="logout.php">Logout</a></li>
                </ul><br>
            </div>
    
</body>
</html>