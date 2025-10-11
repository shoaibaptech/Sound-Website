<?php
session_start();
include('header.php');

if(isset($_POST['submit'])){

    $Music_name=$_POST['Music_name'];
    $Music_Description=$_POST['Music_Description'];
    $artist=$_POST['artist'];
    $album=$_POST['album'];
    $language=$_POST['language'];
    $Genre_name=$_POST['genre'];
 
    // $t_img=$_POST['t_name'];

    $img_name = $_FILES['t_img']['name'];
    $img_path = $_FILES['t_img']['tmp_name'];

    move_uploaded_file($img_path,"TuneZone music/uploads/".$img_name);



    $file_name = $_FILES['Music_file']['name'];
    $file_path = $_FILES['Music_file']['tmp_name'];

    move_uploaded_file($file_path,"TuneZone music/uploads/".$file_name);
   

$query ="INSERT INTO music (m_name, m_desc, m_artist, m_genre, m_language, thumbnail_image, music_file, m_album) VALUES 
('$Music_name', '$Music_Description', $artist, $Genre_name, $language, '$img_name', '$file_name', $album);";

$run=mysqli_query($conn,$query);

if($run){
    echo "
    
    <script>
    alert('successful');
    location.href='viewmusics.php'

    </script>

    
    ";
    

}
}


?>





    <!-- form start  -->






<form class="form" method="POST" enctype="multipart/form-data">

    <label >Music_name</label>
    <input type="text" class="form-control" name="Music_name" placeholder="Enter Music_name ...">
    
    <br>
    
    
    <label>Music_Description</label>
    <input type="text" class="form-control" name="Music_Description" placeholder="Enter Music_Description...">
    
    <br>
    <label >Artist_name</label>
    <select name="artist"  class="form-control">
        <?php
        $query2="SELECT * FROM artist";
        $run2=mysqli_query($conn,$query2);
        while($data2=mysqli_fetch_array($run2)){
        ?>

<option value="<?php echo $data2['a_id']?>"><?php echo $data2['ar_name']?></option>

        
        <?php
        }
        ?>
    </select>

    <label>Album_name</label>
    <select name="album"  class="form-control">
        <?php
        $query1="SELECT * FROM album";
        $run1=mysqli_query($conn,$query1);
        while($data1=mysqli_fetch_array($run1)){
        ?>

<option value="<?php echo $data1['album_id']?>"><?php echo $data1['album_name']?></option>

        
        <?php
        }
        ?>
    </select>
    <!-- <input type="text" class="form-control" name="Album_name" placeholder="Enter Album_name ..."> -->
    
    <br>
    
    
    <label>Genre_name</label>
   <select name="genre" class="form-control">
    <?php
     $query3= "SELECT * from genre";
     $run3=mysqli_query($conn,$query3);
     while($data3=mysqli_fetch_array($run3)){
        ?>
       <option value="<?php echo $data3['g_id']?>"><?php echo $data3['g_name']?></option>

        <?php
     }
    ?>
   </select>
    <br>

    <label>Languages_name</label>
    <select name="language" class="form-control">
        <?php
        $query4="SELECT * FROM languages";

        $run4=mysqli_query($conn,$query4);
        while($data4=mysqli_fetch_array($run4)){
            ?>
         <option value="<?php echo $data4['l_id']?>"><?php echo $data4['l_name']?></option>
            <?php
        }
        ?>
    </select>
   <?php
   
   
   ?>
    <br>
    
    
    <label>Music_File</label>
    <input type="file" class="form-control" name="Music_file" placeholder="Enter email...">
    
    <br>

    <label >Thummbnail_Image</label>
    <input type="file" class="form-control" name="t_img" placeholder="Enter Album_name ...">
    
    <br>
    
    
   

    <input type="submit" class="btn btn-primary" name="submit" value="submit">
   
    


    <a href="viewmusics.php"> <input  type="button" class ="btn btn-info" name="View_Album" value="Musics"></a>
    
    
    
   
    
    
   
    
    </form>

<?php

include('footer.php');
?>