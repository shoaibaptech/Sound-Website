<?php
session_start();
include('header.php');

if(isset($_POST['submit'])){
    $Languages_Name=$_POST['Languages_Name'];
  

    $query="INSERT INTO languages(l_name) VALUES
('$Languages_Name')";


$run=mysqli_query($conn,$query);

if($run){
echo
   "
   <script>
   alert('successfully');
   location.href='viewlanguages.php'
   
   </script>

   
   ";


}


}
?>


<form class="form" method="POST" enctype="multipart/form-data">

    <label >Languages_Name</label>
    <input type="text" class="form-control" name="Languages_Name" placeholder="Enter Languages_Name ...">
    
    <br>
    
    
  


    <input type="submit" class="btn btn-primary" name="submit" value="submit">




    <a href="viewlanguages.php"><input type="button" name="submit" class="btn btn-info" value="Languages"></a>
   
    
    
    
   
    
    
   
    
    </form>
    </div>
<?php

include('footer.php');
?>