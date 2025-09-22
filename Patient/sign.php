<?php
include('db.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $name = $_POST['name'];
    $contact = $_POST['contact'];
    $email = $_POST['email'];
    $password = $_POST['password'];
    $gender = $_POST['gender'];
    $city = $_POST['city'];
    $address = $_POST['address'];

    // Image Upload
    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];
    $uploadDir = "uploads/";

    if (!is_dir($uploadDir)) {
        mkdir($uploadDir);
    }

    $imagePath = $uploadDir . time() . "_" . basename($imageName);
    move_uploaded_file($imageTmp, $imagePath);

    // Database Insert
    $sql = "INSERT INTO tb_patient (name, contact, email, password, image, gender, city, address )
            VALUES ('$name', '$contact', '$email', '$password', '$imagePath', '$gender', '$city', '$address')";

    if (mysqli_query($con, $sql)) {
        echo "Signup successful!";
    } else {
        echo "Error: " . mysqli_error($con);
    }
}
?>


<!DOCTYPE html>
<html>

<head>
  <meta charset="utf-8" />
  <meta http-equiv="X-UA-Compatible" content="IE=edge" />
  <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
  <meta name="keywords" content="" />
  <meta name="description" content="" />
  <meta name="author" content="" />
  <link rel="shortcut icon" href="images/favicon.png" type="">

  <title> CovidCare </title>

  <link rel="stylesheet" type="text/css" href="css/bootstrap.css" />
  <link href="https://fonts.googleapis.com/css2?family=Roboto:wght@400;500;700;900&display=swap" rel="stylesheet">
  <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/OwlCarousel2/2.3.4/assets/owl.carousel.min.css" />
  <link href="css/font-awesome.min.css" rel="stylesheet" />
  <link href="css/style.css" rel="stylesheet" />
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

       .images{
       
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
              <li class="nav-item">
                <a class="nav-link" href="about.php"> About</a>
              </li>
              <li class="nav-item">
                <a class="nav-link" href="hospital.php">Hospital</a>
              </li>
              <!-- <li class="nav-item">
                <a class="nav-link" href="admin.html">admin</a>
              </li> -->
              <li class="nav-item active">
                <a class="nav-link" href="login.php">Login </a>
              </li>
                <li class="nav-item">
                <a class="nav-link" href="sign.php">Sign Up</a>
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
    <!-- end header section -->
  </div>

<div class=" box">
     <div class="BOX1 mt-5">
      <h1  class="text-center fw-bold">Sign_up Form</h1>
    
            <form method="post" enctype="multipart/form-data">
                <label>Username</label>
                <input type="text" name="name" class="form-control mb-3" style="width : 500px" placeholder="Enter Your Name">
                <label>Email </label>
                <input type="email" name="email" class="form-control mb-3"  placeholder="Enter Your Email">
                <label>Password</label>
                <input type="password" name="password" class="form-control mb-3" placeholder="Enter Your Password">
                <label>City</label>
                <label>Contact</label>
                <input type="text" name="contact" class="form-control mb-3" placeholder="Enter Your Contact Number">
                <input type="text" name="city" class="form-control mb-3" placeholder="Enter Your City">
                <label>Address</label>
                <input type="text" name="address" class="form-control mb-3" placeholder="Enter Your Address">
                <label>Image:</label>
                <input type="file" name="image" accept="image/*" required><br>
                <label>Gender:</label>
                <select name="gender">
                <option value="Male">Male</option>
                <option value="Female">Female</option>
                </select><br>
                <button class="btn mt-4 w-100 text-light fw-bold mb-3" name="signup">Sign_up</button>
            </form>
            <h6 class= "text-center">Already have an account? <a href="login.php">login now</a></h6>

    </div>
</div>

  <!-- footer section -->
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