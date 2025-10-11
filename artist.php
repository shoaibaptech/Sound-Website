<?php
session_start();
include('header.php');

if(isset($_POST['submit'])){
    $artist_name=$_POST['Artist_name'];
    $Artist_detail=$_POST['Artist_detail'];

    $query="INSERT INTO artist(ar_name,a_detail) VALUES
('$artist_name','$Artist_detail')";


$run = mysqli_query($conn,$query);

if($run){
echo
   "
   <script>
   alert('successfully');
   location.href='viewartist.php'
   
   </script>

   
   ";


}


}
?>


<form class="form" method="POST" enctype="multipart/form-data">

    <label >Artist_Name</label>
    <input type="text" class="form-control" name="Artist_name" placeholder="Enter Artist-name ...">
    
    <br>
    
    
    <label>Artist_Detail</label>
    <input type="text" class="form-control" name="Artist_detail" placeholder="Enter Artist_detail...">
    
    <br>


    <input type="submit" class="btn btn-primary" name="submit" value="submit">
  



    <a href="viewartist.php"><input type="button" class="btn btn-info" value="Artist" name="submit"></a>
    
    
    
   
    
    
   
    
    </form>
    </div>
<?php

include('footer.php');
?>