<?php

include('conn.php');
$id1 = $_GET['id'];

$query="SELECT * from artist WHERE a_id = $id1";



$ruen=mysqli_query($conn,$query);
$data=mysqli_fetch_array($ruen);

if(isset($_POST['update'])){
    $album_name= $_POST['artist_name'];
    $album_artist= $_POST['artist_detail'];

    $query1="UPDATE artist  SET ar_name ='$album_name' , a_detail = '$album_artist' WHERE a_id = $id1";

    $data1=mysqli_query($conn,$query1);

    if($data1){

        echo"
        <script>
        alert('Update_data');
        location.href='viewartist.php'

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

    <label >Artist_name</label>
    <input type="text" class="form-control" name="artist_name" placeholder="Enter artist_name ...">
    
    <br>
    
      <label>Artist_Detail</label>
    <input type="text" class="form-control" name="artist_detail" placeholder="Enter Artist_Details...">
    
    <br>



    


    <input  type="submit" class ="btn btn-info" name="update" value="Edit">
    
    
    
   
    
    
   
    
    </form>

    </div>
</body>
</html>