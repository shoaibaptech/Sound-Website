<?php

include('header.php');
$id1 = $_GET['id'];

$query="SELECT * from music WHERE m_id = $id1";



$ruen=mysqli_query($conn,$query);
$data=mysqli_fetch_array($ruen);

if(isset($_POST['update'])){
    $Music_name= $_POST['Music_name'];
    $Music_Description= $_POST['Music_Description'];
    $thumbnail_image= $_POST['thumbnail_image'];
    $Music_File= $_POST['Music_File'];
    

    $query1="UPDATE music  SET m_name = '$Music_name',m_desc = '$Music_Description',thumbnail_image = '$thumbnail_image',
    music_file = '$Music_File', WHERE m_id = $id1";

    $data1=mysqli_query($conn,$query1);

    if($data1){

        echo"
        <script>
        alert('Update_data');
        location.href='viewgenre.php'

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

    <label >Music_name</label>
    <input type="text" class="form-control" name="Music_name" placeholder="Enter Music_name ...">
    
    <br>


    
    <label >Music_Description</label>
    <input type="text" value="<?php echo $data ['m_name']?>" class="form-control" name="Music_Description" placeholder="Enter Music_Description ...">
    
    <br>


    
    <label >thumbnail_image</label>
    <input type="file" class="form-control" name="thumbnail_image" placeholder="Enter thumbnail_image ...">
    
    <br>


    
    <label >Music_File</label>
    <input type="file" class="form-control" name="Music_File" placeholder="Enter Music_File ...">
    
    <br>
    
      



    


    <input  type="submit" class ="btn btn-info" name="update" value="Edit">
    
    
    
   
    
    
   
    
    </form>
<?php
include('footer.php');
?>