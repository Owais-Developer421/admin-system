
<!DOCTYPE html>
<html lang="en">
<head>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-EVSTQN3/azprG1Anm3QDgpJLIm9Nao0Yz1ztcQTwFspd3yD65VohhpuuCOmLASjC" crossorigin="anonymous">
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SignUp</title>
    <style>

 body {
           background: url('pexels-tomfisk-1770818.jpg') no-repeat center center/cover;
           font-family: 'Poppins', sans-serif;
       }
       .box{
       display : flex;
       justify-content: center;
       padding: 20px;
       }
       .BOX1{
        background : white;
         background-color: rgba(176, 231, 222, 0.5);
        padding : 50px 50px;
         border-radius: 10px;
           box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);

       }
       h1{
        color : #0dac7cff;
       }
       button{
      background-color : #0dac7cff !important;
       }
       label{
        font-weight : bold;
       }

    </style>
</head>
<body>
    <div class=" box">
     <div class="BOX1 mt-5">
      <h1 class="text-center fw-bold">Hospital Registeration</h1>
    
           <form method="post" enctype="multipart/form-data">
  <label>Hospital Name</label><br><input type="text" name="name" class="form-control mb-1" required><br>
  <label>Email</label><br><input type="email" name="email" class="form-control mb-1" required><br>
  <label>Contact</label><br><input type="text" name="contact" class="form-control mb-1" required><br>
  <label>Password</label><br><input type="password" name="password" class="form-control mb-1" required><br>
  <label>City</label><br><input type="text" name="city" class="form-control mb-1" required><br>
  <label>Address</label><br><textarea name="address" class="form-control mb-1" required></textarea><br>
  <label>Image</label><br><input type="file" name="image" accept="image/*"><br><br>
  <button class="btn mt-4 w-100 text-light fw-bold mb-3" type="submit" name="submit">Register</button>
</form>
            <h5 class= "text-center ">Already have an account? <a href="Hospital-login.php
            " >login now</a></h5>

    </div>
</div>
    
</body>
</html>
<?php
include('db.php');

if (isset($_POST['submit'])) {
    $username = mysqli_real_escape_string($con, $_POST['name']);
    $email = mysqli_real_escape_string($con, $_POST['email']);
    $pass = mysqli_real_escape_string($con, $_POST['password']);
    $contact = mysqli_real_escape_string($con, $_POST['contact']);
    $city = mysqli_real_escape_string($con, $_POST['city']);
    $address = mysqli_real_escape_string($con, $_POST['address']);

    // File upload
    $imageName = $_FILES['image']['name'];
    $imageTmp = $_FILES['image']['tmp_name'];
    $imagePath = "uploads/" . basename($imageName);

    // Create uploads folder if not exists
    if (!is_dir("uploads")) {
        mkdir("uploads", 0777, true);
    }

    if (!empty($imageName)) {
        move_uploaded_file($imageTmp, $imagePath);
    } else {
        $imagePath = "---";
    }

    // Check if email already exists
    $check = mysqli_query($con, "SELECT * FROM tb_hospital WHERE email='$email'");
    if (mysqli_num_rows($check) > 0) {
        echo "<p style='color:red font-weight: bold;'>User already exists!</p>";
    } else {
        // Insert with status 'pending'
        $enter = "INSERT INTO tb_hospital (name, contact, city, address, image, email, password, status)
                  VALUES ('$username','$contact','$city','$address','$imagePath','$email','$pass','pending')";

        if (mysqli_query($con, $enter)) {
            echo "<p style='color:green;'>Registration submitted. Waiting for admin approval.</p>";
        } else {
            echo "<p style='color:red;'>Registration failed: " . mysqli_error($con) . "</p>";
        }
    }
}
?>
