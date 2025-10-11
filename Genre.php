<?php
session_start();
include('header.php');

if(isset($_POST['submit'])){
    $Genre_name=$_POST['Genre_name'];
  

    $query="INSERT INTO genre(g_name) VALUES
('$Genre_name')";


$run=mysqli_query($conn,$query);

if($run){
echo
   "
   <script>
   alert('successfully');
   location.href='viewgenre.php'
   
   </script>

   
   ";


}


}
?>


<form class="form" method="POST" enctype="multipart/form-data">

    <label >Genre_Name</label>
    <input type="text" class="form-control" name="Genre_name" placeholder="Enter Genre_name ...">
    
    <br>
    
    
  


    <input type="submit" class="btn btn-primary" name="submit" value="submit">
    
    
    <a href="viewgenre.php"><input type="button" name="submit" class="btn btn-info" value="Genre"></a>
   
    
    
   
    
    </form>
    </div>
<?php

include('footer.php');
?>