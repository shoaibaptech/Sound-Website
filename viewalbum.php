<?php
session_start();
include('header.php');




?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Bootstrap demo</title>
    
  </head>
<body>
    <div class="container">
        <h1>Album Data</h1>
        <table class="table">
            <thead>
             <tr>
                <th>S_NO</th>
                <th>Album_Name</th>
                <th>Artist_Name</th>
                <th>Action</th>

             </tr>


            </thead>

            <tbody>

            <?php
           
           $query = "SELECT * FROM album";
           $s_no = 0; 

           $data=mysqli_query($conn,$query);
           while($fetch_data =mysqli_fetch_array($data)){

            ?>

         
            <tr>
                 <td><?php  echo ++ $s_no?></td>
                <td><?php echo $fetch_data ['album_name']?></td>
                <td><?php echo $fetch_data ['artist_name']?></td>

            <td>           
    <a href="albumupdate.php?id=<?php echo $fetch_data['album_id'] ?>" class="btn btn-primary">UPDATE</a>
    <a href="albumdelete.php?id=<?php echo $fetch_data['album_id'] ?>" class="btn btn-danger">DELETE</a>           


                
            </td>


            
            
            </tr>
            <?php
           }



            ?>



            </tbody>
        </table>
   <?php
   include('footer.php')
   ?>