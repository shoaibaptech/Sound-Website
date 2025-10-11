<?php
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
        <h1>Arist_Data</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>S_No</th>
                    <th>Artist_Name</th>
                    <th>Artist_Deatil</th>
                    <th>Action</th>


                </tr>

            </thead>
            <tbody>
                <?php
                
                $query = "SELECT * FROM artist";

                $S_NO=0;
                
                $data=mysqli_query($conn,$query);

                while($fetch_data=mysqli_fetch_array($data)){

                    ?>
                    <tr>
                    <td><?php echo ++ $S_NO?></td>

                        <td><?php echo $fetch_data['ar_name']?></td>
                        <td><?php echo $fetch_data['a_detail']?></td>

                        <td>
                        <a href="updateartist.php?id=<?php echo $fetch_data ['a_id'] ?>" class="btn btn-primary">UPDATE</a>
                            <a href="deleteartist.php?id=<?php echo $fetch_data ['a_id'] ?>" class="btn btn-danger">DELETE</a>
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