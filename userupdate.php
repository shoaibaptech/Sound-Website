<?php

include('conn.php');
$id1 = $_GET['id'];

$query="SELECT * from users WHERE u_id = $id1";



$ruen=mysqli_query($conn,$query);
$data=mysqli_fetch_array($ruen);

if(isset($_POST['update'])){
    $User_name= $_POST['User_name'];
    $User_email= $_POST['User_email'];
    $User_password= $_POST['User_password'];
    $User_Address= $_POST['User_Address'];
    $User_Contact= $_POST['User_Contact'];
   
    

    $query1="update users set u_name = '$User_name' , u_email = '$User_email' ,u_password ='$User_password' ,u_address = '$User_Address' ,u_phone = '$User_Contact' WHERE u_id = $id1";

    $data1=mysqli_query($conn,$query1);

    if($data1){

        echo"
        <script>
        alert('Update_data');
        location.href='viewuser.php'

        </script>

        
        ";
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
    <h1>UPDATE</h1>

<form class="form" method="POST">

    <label >User_name</label>
    <input type="text" class="form-control" name="User_name" placeholder="Enter User_name ...">
    
    <br>

    <label >User_email</label>
    <input type="text" class="form-control" name="User_email" placeholder="Enter User_email ...">
    
    <br>

    <label >User_password</label>
    <input type="text" class="form-control" name="User_password" placeholder="Enter User_password ...">
    
    <br>


    <label >User_Address</label>
    <input type="text" class="form-control" name="User_Address" placeholder="Enter User_Address ...">
    
    <br>


    <label >User_Contact</label>
    <input type="text" class="form-control" name="User_Contact" placeholder="Enter User_Contact ...">
    
    <br>


    
      



    


    <input  type="submit" class ="btn btn-info" name="update" value="Edit">
    
    
    
   
    
    
   
    
    </form>

    </div>
</body>
</html>