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
    <h1>User_Data</h1>

    <table class="table">
        <thead>
            <tr>
              <th>s_no</th>
              <th>User_Name</th>
              <th>User_Email</th>
              <th>User_Password</th>
              <th>User_Address</th>
              <th>User_Contact</th>
              <th>User_Role</th>
              <th>Action</th>

            </tr>
            </thead>
            <tbody>
                <tr>
                <?php
                $query="SELECT* FROM users";
                $s_no=0;


                $run=mysqli_query($conn,$query);
                while($data=mysqli_fetch_array($run)){
                    ?>
                
                   <td><?php  echo ++ $s_no?></td>
                   <td><?php echo $data ['u_name'] ?></td>
                   <td><?php echo $data ['u_email'] ?></td>
                   <td><?php echo $data ['u_password']?></td>
                   <td><?php echo $data ['u_address'] ?></td>
                   <td><?php echo $data ['u_phone'] ?></td>
                   <td><?php echo $data ['u_role'] ?></td>


                   <td>
                    <a href="userupdate.php?id=<?php echo $data['u_id']?>" class="btn btn-primary">UPDATE</a>
                    <a href="userdelete.php?id=<?php echo $data['u_id']?>" class="btn btn-danger">DELETE</a>

                   </td>

                   </tr>


<?php
                }

                ?>
                
            </tbody>
     
    </table>
</body>
</html>