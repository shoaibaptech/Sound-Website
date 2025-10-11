<?php
session_start();
include('header.php');

?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <h1>Vedio_Data</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>S_No</th>
                    <th>Vedio_name</th>
                    <th>Vedio_Description</th>
                    <th>Vedio_Thumbnail_image</th>
                    <th>Vedio_File</th>
                    <th>Vedio_Artist</th>
                    <th>Vedio_Genre</th>
                    <th>Vedio_Album</th>
                    <th>Vedio_Language</th>
                    <th>Action</th>
                  


                </tr>

            </thead>
            <tbody>
                <?php
                
                 $query="SELECT * 
FROM videos 
INNER JOIN artist ON videos.v_aritst = artist.a_id 
INNER JOIN genre ON videos.v_genre = genre.g_id 
INNER JOIN album ON videos.v_album = album.album_id 
INNER JOIN languages ON videos.v_language = languages.l_id";

                $S_NO=0;
                
                $data=mysqli_query($conn,$query);

                while($fetch_data=mysqli_fetch_array($data)){

                    ?>
                    <tr>
                    <td><?php echo ++ $S_NO?></td>

                        <td><?php echo $fetch_data['v_name']?></td>
                        <td><?php echo $fetch_data['v_desc']?></td>
                        <td><?php echo $fetch_data['v_thumbnail_image']?></td>
                        <td><?php echo $fetch_data['vedio_file']?></td>
                        <td><?php echo $fetch_data['v_aritst']?></td>
                        <td><?php echo $fetch_data['v_genre']?></td>
                        <td><?php echo $fetch_data['v_album']?></td>
                        <td><?php echo $fetch_data['v_language']?></td>
                        <td>
                            <a href="updatedelete.php?id=<?php echo $fetch_data['v_id'] ?>" class ="btn btn-primary">UPDATE</a>
                            <a href="deletevedio.php?id=<?php echo $fetch_data['v_id']?>" class="btn btn-danger">DELETE</a>
                        </td>
                
                        

                    </tr>

                    <?php
                }
                
                ?>
             
            </tbody>
        </table>
    </div>
</body>
</html>