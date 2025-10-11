<?php
session_start();
include('conn.php');

if(isset($_POST['submit'])){
    $u_nanme=$_POST['email'];
    $u_password =$_POST['password'];

    $query="
SELECT * FROM users WHERE u_password='$u_password' and (u_name ='$u_nanme' OR u_email ='$u_nanme')";


$runn=mysqli_query($conn,$query);

if(mysqli_num_rows($runn) > 0){
    $data =mysqli_fetch_array ($runn);

    $_SESSION['db_id'] = $data['u_id'];
    header('location:header.php');
}




else{
   echo "
   <script>
   alert('Wrong EMail ANd password.....')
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
          <h1>Sign_In</h1>
  <form method="POST">
    <label for="">Name OR Email</label>
    <input type="text" name="email" class="form-control" placeholder="Name And Email........">
    <br>
    
    <label for="">Password</label>
    <input type="text" name="password" class="form-control" placeholder="Password........">
    <br>

    <a href=""><input type="submit" name="submit" value="Signin" class="btn btn-primary"></a>
    <a href="signup.php"><input type="button" name="submit" value="Signup" class="btn btn-info"></a>
  </form>  
  </div>

</body>
</html>