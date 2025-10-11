<?php
include('conn.php');

if(isset($_POST['submit'])){
    $u_name = $_POST ['name'];
    $u_email = $_POST ['email'];
    $u_password = $_POST ['password'];
    $u_Address = $_POST ['Address'];
    $u_Contact = $_POST ['Contact'];

    $role = 'user';

    $query="INSERT into users (u_name,u_email,u_password,u_address,u_phone,u_role) VALUES
('$u_name','$u_email','$u_password','$u_Address','$u_Contact','$role')";

    $data=mysqli_query($conn,$query);

    if($data){
      header('location:signin.php');
    }

}
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <title>Document</title>
</head>
<body>
    <div class="container">
          <h1>Sign_Up</h1>
  <form method="POST">
    <label for="">User_Name </label>
    <input type="text" name="name" class="form-control" placeholder="Name........">
    <br>
    
    <label for="">User_Email</label>
    <input type="email" name="email" class="form-control" placeholder="Email........">
    <br>


    <label for="">User_Password</label>
    <input type="password" name="password" class="form-control" placeholder="Password........">
    <br>


    <label for="">User_Address</label>
    <input type="text" name="Address" class="form-control" placeholder="Address........">
    <br>


    <label for="">User_Contact</label>
    <input type="text" name="Contact" class="form-control" placeholder="Contact........">
    <br>


    <a href="signin.php"><input type="button" name="submit" value="Signin" class="btn btn-primary"></a>
    <a href=""><input type="submit" name="submit" value="Signup" class="btn btn-info"></a>
  </form>  
  </div>

</body>
</html>