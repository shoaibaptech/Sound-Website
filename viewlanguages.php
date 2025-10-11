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
        <h1>Languages_Data</h1>
        <table class="table">
            <thead>
                <tr>
                    <th>S_No</th>
                    <th>LAnguages_Name</th>
                    <th>Action</th>
                  


                </tr>

            </thead>
            <tbody>
                <?php
                
                $query = "SELECT * FROM languages";

                $S_NO=0;
                
                $data=mysqli_query($conn,$query);

                while($fetch_data=mysqli_fetch_array($data)){

                    ?>
                    <tr>
                    <td><?php echo ++ $S_NO?></td>

                        <td><?php echo $fetch_data['l_name']?></td>
                        <td>
                            <a href="updatelanguage.php?id=<?php echo $fetch_data['l_id'] ?>" class ="btn btn-primary">UPDATE</a>
                            <a href="deletelanguage.php?id=<?php echo $fetch_data['l_id']?>" class="btn btn-danger">DELETE</a>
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