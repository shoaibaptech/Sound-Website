<?php
session_start();
include('header.php');

if(isset($_POST['submit'])){
$User_name = $_POST['User_name'];
$User_email = $_POST['User_email'];
$User_password = $_POST['User_password'];
$User_Address = $_POST['User_Address'];
$User_Phone = $_POST['User_Phone'];



$User_Role='user';


$query="INSERT INTO users (u_name,u_email,u_password,u_address,u_phone,u_role) VALUES
('$User_name','$User_email','$User_password','$User_Address','$User_Phone','$User_Role')";


$data=mysqli_query($conn,$query);

if($data){
    echo"
    <script>
       alert('successfully');
    
      </script>
      <>

    

    
    ";
}

}



?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.1/css/all.min.css">
    <title>Document</title>
</head>
<body>
    <h1>User_Data</h1>
    <form method="POST">
    <label class="fas fa-user">  User_Name</label>
    <input type="text"  name="User_name" class="form-control" placeholder="User_Name">
    <br>

    
    <label class="fas fa-envelope">  User_Email</label>
    <input type="email" name="User_email" class="form-control" placeholder="User_Email">
    <br>



    
    <label class="fas fa-lock">  User_Password</label>
    <input type="password" name="User_password" class="form-control" placeholder="User_Password">


    <br>



    
<label class="fas fa-city">  User_Address</label>
<input type="text" name="User_Address" class="form-control" placeholder="User_Address">



<br>



    
<label  class="fas fa-phone">  User_Phone</label>
<input type="text" name="User_Phone" class="form-control" placeholder="User_Phone">



<br>



    
<label class="fas fa-user">  User_Role</label>
<input type="text" name="User_Role" class="form-control" placeholder="User_Role">
<br>

<input type="submit" name="submit"   value="submit" class="btn btn-primary" >

<a href="viewuser.php"><input type="button" name="submit"   value="Users" class="btn btn-primary" ></a>


    </form>



    
<?php

include('footer.php');
?>