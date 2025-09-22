
 <?php 
 session_start();
 include('db.php');

 if (isset($_POST['submit_btn'])) {
    $email = $_POST['email'];
    $pass = $_POST['password'];
    $select_query = "SELECT * FROM tb_admin WHERE email = '$email' && password = '$pass'";
    $data = mysqli_query($con, $select_query);
    $show = mysqli_fetch_assoc($data);
    if ($data) {
        $_SESSION['email'] = $email;
        header('Location: dashboard.php');
    }
    else{
      alert('Invalid');
    }
 }
 ?>
 
<!DOCTYPE html>
 <html lang="en">
 <head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Session Login page</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-LN+7fdVzj6u52u30Kp6M/trliBMCMKTyK833zpbD+pXdCLuTusPj697FH4R/5mcr" crossorigin="anonymous">
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.7/dist/js/bootstrap.bundle.min.js" integrity="sha384-ndDqU0Gzau9qJ1lfW4pNLlhNTkCfHzAVBReH9diLvGRem5+R9g2FzA8ZGN954O5Q" crossorigin="anonymous"></script>
<style>
  body{
    background-image: url("ADMINS/admin.php/bk-image.jpg");
  }
</style>
 </head>
 <body>
    <div class="container mt-5">
        <h1 class="text-center">Login</h1>
        <div class="row">
            <div class="col-lg-4 mx-auto mt-3">
              <form action="" method="POST">
                <label>Email</label>
                <input type="text" name="email" class="form-control" placeholder="Enter your name">
                <label class="mt-2">password</label>
                <input type="text" name="password" class="form-control" placeholder="Enter your password">
                <button type="submit" class="btn btn-dark w-100 mt-3" name="submit_btn">Submit</button>
              </form>
            </div>
        </div>
    </div>
 </body>
 </html>

