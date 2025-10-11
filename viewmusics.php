<?php
session_start();
include('header.php')
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <h1>Musics</h1>
    <table class="table">
        <thead>
            <tr>
                <th>s_no</th>
                <th>Musics_Name</th>
                <th>Music_Description</th>
                <th>Musics_Artist</th>
                <th>M_genre</th>
                <th>Musics_language</th>
                <th>Thummbnail_Image</th>
                <th>Musics_File</th>
                <th>Musics_album</th>
                <th>Action</th>

            </tr>
            
        </thead>
        <tbody>
            <tr>
               <?php
               $query="select * from music INNER join artist on music.m_artist = artist.a_id INNER join genre ON music.m_genre = genre.g_id INNER JOIN languages ON music.m_language = languages.l_id INNER JOIN album ON music.m_album = album.album_id";

               $ruun=mysqli_query($conn,$query); 
                $s_no=0;
               while($data=mysqli_fetch_array($ruun)){
                ?>
                <td><?php  echo ++ $s_no ?></td>
                <td><?php echo $data ['m_name'] ?></td>
                <td><?php echo $data ['m_desc'] ?></td>
                <td><?php echo $data ['ar_name'] ?></td>
                <td><?php echo $data ['g_name'] ?></td>
                <td><?php echo $data ['l_name'] ?></td>
                <td><?php echo $data ['thumbnail_image'] ?></td>
                <td><?php echo $data ['music_file'] ?></td>
                <td><?php echo $data ['album_name'] ?></td>
                <td>
                <a href="musicupdate.php?id=<?php echo $data ['m_id'] ?>" class = "btn btn-primary">UPDATE</a>
                    <a href="musicdelete.php?id=<?php echo $data ['m_id'] ?>" class = "btn btn-danger">DELETE</a>
                </td>
                </tr>
                <?php
                
               }
               
               ?>
            
        </tbody>
    </table>
</body>
</html>