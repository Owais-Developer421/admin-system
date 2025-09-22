<?php
session_start();
include('db.php');

// Agar patient login nahi hai to login page bhej do
if (!isset($_SESSION['email'])) {
    header("Location: login.php");
    exit();
}

$email = $_SESSION['email'];

$result = mysqli_query($con, "SELECT id FROM tb_patient WHERE email='$email'");
if ($row = mysqli_fetch_assoc($result)) {
    $patient_id = $row['id'];
} else {
    echo "Patient nahi mila!";
    exit();
}

// Hospital list fetch
$hospitals = mysqli_query($con, "SELECT id, name FROM tb_hospital WHERE status='active'");

// Vaccine list fetch
$vaccines = mysqli_query($con, "SELECT id, name FROM tb_vaccines WHERE status='available'");

// Form submit
if (isset($_POST['submit'])) {
    $hospital_id = $_POST['hospital'];
    $vaccine_id = $_POST['vaccine'];
    $appointment_date = $_POST['appointment_datetime'];

    $query = "INSERT INTO tb_appointment (p_id, h_id, v_id, A_Date, status) 
              VALUES ('$patient_id', '$hospital_id', '$vaccine_id', '$appointment_date', 'pending')";

    if (mysqli_query($con, $query)) {
        echo "<script>alert('Appointment request sent successfully!');</script>";
    } else {
        echo "<script>alert('Error: " . mysqli_error($con) . "');</script>";
    }

}
?>

<!DOCTYPE html>
<html>

<head>
  <!-- Basic -->
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <!-- Mobile Metas -->
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <!-- Site Metas -->
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="images/favicon.png" type="">

  <title>Covidcare </title>

  <!-- bootstrap core css -->
  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />

  <!-- fonts style -->
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">

  <!--owl slider stylesheet -->
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />

  <!-- font awesome style -->
  <link href="css/font-awesome.min.css" rel="stylesheet" />

  <!-- Custom styles for this template -->
  <link href="css/style.css" rel="stylesheet" />
  <!-- responsive style -->
  <link href="css/responsive.css" rel="stylesheet" />
 

  <style>
       .box{
       display : flex;
       justify-content: center;
       padding: 20px;
       }
       .BOX1{
        background : white;
        padding : 50px 30px;
         border-radius: 10px;
           box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
        
       }
       h1{
        color :#178066  ;
        font-weight: bold ;
       }
       button{
        background: linear-gradient(to right, #178066, #178066);       
       }

     body {
  background: url("images/background2.jpg") no-repeat center center;
  background-size: cover; /* contain se image zoom nahi hoti, proportion maintain hota hai */
  background-attachment: fixed; /* scroll par stable rahe */
  background-position: center;
     }

      html, body{
        
        width: 100%;
        padding: 0;
        margin: 0;
      }




    </style>

</head>



<body class="sub_page">

  <div class="hero_area">
    <!-- header section strats -->
    <header class="header_section">
      <div class="container">
        <nav class="navbar navbar-expand-lg custom_nav-container ">
          <a class="navbar-brand" href="index.php">
            <span>
             covidcare
            </span>
          </a>

          <button class="navbar-toggler" type="button" data-toggle="collapse" data-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
            <span class=""> </span>
          </button>

          <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <ul class="navbar-nav">
              <li class="nav-item">
                <a class="nav-link" href="index.php">Home </a>
              </li>
              <li class="nav-item active">
                <a class="nav-link" href="about.php"> About <span class="sr-only">(current)</span> </a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="hospital.php">Hospital</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="contact.php">Contact Us</a>
              </li>
                <li class="nav-item">
                <a class="nav-link" href="sign.php">sign in</a>
              </li>
              <form class="form-inline">
                <button class="btn  my-2 my-sm-0 nav_search-btn" type="submit">
                  <i class="fa fa-search" aria-hidden="true"></i>
                </button>
              </form>
            </ul>
          </div>
        </nav>
      </div>
    </header>
      
         <section class="contact_section layout_padding">
   <div class=" box">
     <div class="BOX1 mt-5">
      <h1  class="text-center fw-bold">GET APPOINTMENT</h1>
    <form method="POST" action="">
   
              <div>
                <input  style ="width: 100%; margin : 20px 0;" type="datetime-local" name="appointment_datetime" required>
                <!-- <input  style="height: 50px;"  type="text" class="message-box" placeholder="Vaccine" name="covid test"/> -->
                
               <div class="btn_box">
                <select style="width: 100%; height: 50px" name="hospital" id="hospital" required>
            <option value="">-- Select Hospital --</option>
            <?php while($row = mysqli_fetch_assoc($hospitals)) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
            <?php } ?>
        </select>

              </div>


<br>



               <div st class="btn_box">
                <select style="width: 100%; height: 50px" name="vaccine" id="vaccine" required>
            <option value="">-- Select Vaccine --</option>
            <?php while($row = mysqli_fetch_assoc($vaccines)) { ?>
                <option value="<?php echo $row['id']; ?>"><?php echo $row['name']; ?></option>
            <?php } ?>
        </select>

              </div>
               <br> 
                <button type="submit" name="submit" class="btn mt-4 w-100 text-light fw-bold mb-3">
        Book Appointment
    </button>
              </div>
            </form>
          
          </div>
        </div>
        <!-- <div class="col-md-6">
          <div class="map_container">
            <div class="map">
              <div  ><img style="size: 100px;"  src="images/background.jpg" alt=""></div>
            </div>
          </div>
        </div> -->
      </div>
    </div>
    </div>
    </div>
  </section>
       



 <footer class="footer_section">
    <div class="container">
      <div class="row">
        <div class="col-md-6 col-lg-3 footer_col">
          <div class="footer_contact">
            <h4>
              Reach at..
            </h4>
            <div class="contact_link_box">
              <a href="">
                <i class="fa fa-map-marker" aria-hidden="true"></i>
                <span>
                  Location
                </span>
              </a>
              <a href="">
                <i class="fa fa-phone" aria-hidden="true"></i>
                <span>
                  Call +01 1234567890
                </span>
              </a>
              <a href="">
                <i class="fa fa-envelope" aria-hidden="true"></i>
                <span>
                  covidcare@gmail.com
                </span>
              </a>
            </div>
          </div>
          <div class="footer_social">
            <a href="">
              <i class="fa fa-facebook" aria-hidden="true"></i>
            </a>
            <a href="">
              <i class="fa fa-twitter" aria-hidden="true"></i>
            </a>
            <a href="">
              <i class="fa fa-linkedin" aria-hidden="true"></i>
            </a>
            <a href="">
              <i class="fa fa-instagram" aria-hidden="true"></i>
            </a>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 footer_col">
          <div class="footer_detail">
            <h4>
              About
            </h4>
            <p>
              There are many variations of passages of Lorem Ipsum available, but the majority have suffered alteration in some form, by injected humour, or randomised words which don't look even slightly believable.
            </p>
          </div>
        </div>
        <div class="col-md-6 col-lg-2 mx-auto footer_col">
          <div class="footer_link_box">
            <h4>
              Links
            </h4>
            <div class="footer_links">
              <a class="active" href="index.php">
                Home
              </a>
              <a class="" href="about.php">
                About
              </a>
              <a class="" href="hospital.php">
                Hospital
              </a>
              <a class="" href="admin.php">
                
              </a>
              </a>
              <a class="" href="contact.php">
                Contact Us
              </a>
            </div>
          </div>
        </div>
        <div class="col-md-6 col-lg-3 footer_col ">
          <h4>
            Newsletter
          </h4>
          <form action="#">
            <input type="email" placeholder="Enter email" />
            <button type="submit">
              Subscribe
            </button>
          </form>
        </div>
      </div>
      <div class="footer-info">
        <p>
          &copy; <span id="displayYear"></span> All Rights Reserved By covidcare
        <br><br></a>
            &copy; <span id="displayYear"></span> Distributed By covidcare
            
        </p>
       
      </div>  
    </div>
  </footer>
  <!-- footer section -->

  <!-- jQery -->
  <script type="text/javascript" src="js/jquery-3.4.1.min.js"></script>
  <!-- popper js -->
  <script src="https://cdn.jsdelivr.net/npm/popper.js@1.16.0/dist/umd/popper.min.js" integrity="sha384-Q6E9RHvbIyZFJoft+2mJbHaEWldlvI9IOYy5n3zV9zzTtmI3UksdQRVvoxMfooAo" crossorigin="anonymous">
  </script>
  <!-- bootstrap js -->
  <script type="text/javascript" src="js/bootstrap.js"></script>
  <!-- owl slider -->
  <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/owl.carousel.min.js">
  </script>
  <!-- custom js -->
  <script type="text/javascript" src="js/custom.js"></script>
  <!-- Google Map -->
  <script src="https://maps.googleapis.com/maps/api/js?key=AIzaSyCh39n5U-4IoWpsVGUHWdqB6puEkhRLdmI&callback=myMap">
  </script>
  <!-- End Google Map -->

</body>

</html>
    