<?php
session_start();
include('header.php');

if(isset($_POST['submit'])){

    $Album_name=$_POST['Album_name'];
    $artist_name=$_POST['artist-name'];

    $query="INSERT into album(album_name,artist_name) VALUES
('$Album_name','$artist_name')";

$run=mysqli_query($conn,$query);

if($run){
    echo "
    
    <script>
    alert('successful');
    location.href='viewalbum.php'

    </script>

    
    ";
    

}
}


?>





    <!-- form start  -->






<form class="form" method="POST" enctype="multipart/form-data">

    <label >Album_name</label>
    <input type="text" class="form-control" name="Album_name" placeholder="Enter Album_name ...">
    
    <br>
    
    
    <label>Artist_name</label>
    <input type="email" class="form-control" name="artist-name" placeholder="Enter email...">
    
    <br>


    <input type="submit" class="btn btn-primary" name="submit" value="submit">
   
    


    <a href="viewalbum.php"> <input  type="button" class ="btn btn-info" name="View_Album" value="album"></a>
    
    
    
   
    
    
   
    
    </form>

<?php

include('footer.php');
?>