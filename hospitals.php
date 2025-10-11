<?php

include('header.php');






if(isset($_POST['submit'])){

    $h_name = $_POST['h_name'];
    $h_email = $_POST['h_email'];
    $h_password = $_POST['h_password'];
    $h_contact = $_POST['h_contact'];



        // print_r($_FILES['pimage']);
        $img_name = $_FILES['h_image']['name'];
        $img_path = $_FILES['h_image']['tmp_name'];
        // echo $img_name . $img_path;
    
        move_uploaded_file($img_path , "uploads/".$img_name);
    

    // echo $c_name . "<br>";

    // Query to insert data

    $query = "INSERT INTO hospitals (h_name , h_email  , h_password , h_contact , h_image) VALUES ('$h_name' , '$h_email' , '$h_password' , '$h_contact' , '$img_name')";

   mysqli_query($conn , $query);


   echo "
   
   <script>
      alert('Hospital inserted successfully');
      location.href = 'hospitals.php';
   </script>

   
   ";

}








?>

<h2>Hospitals</h2>   

</div>
</div>              
<!-- /. ROW  -->
<hr />



<!-- form start  -->






<form class="form" method="POST" enctype="multipart/form-data">

<label for="">Hospital Name</label>
<input type="text" class="form-control" name="h_name" placeholder="Enter hospital name...">

<br>


<label for="">Email</label>
<input type="email" class="form-control" name="h_email" placeholder="Enter email...">

<br>



<label for="">Password</label>
<input type="text" class="form-control" name="h_password" placeholder="Enter password...">

<br>


<label for="">Contact</label>
<input type="text" class="form-control" name="h_contact" placeholder="Enter contact...">

<br>


<label for="">Image</label>
<input type="file" class="form-control" name="h_image">

<br>

<input type="submit" value="Create" name="submit" class="btn btn-primary">
<br>
<br>

</form>







<!-- Form end  -->


<!-- table start  -->




<table class="table">

<thead>
    <tr>
        <th>Id</th>
        <th>Hospital Name</th>
        <th>Email</th>
        <th>Password</th>
        <th>Contact</th>
        <th>Image</th>
        <th>Action</th>


    </tr>
</thead>


<tbody>

<?php
                    $query = "SELECT * FROM hospitals";

                   $runn =  mysqli_query($conn , $query);
                    $sno = 0;
                   while($data = mysqli_fetch_array($runn)){


                   
                ?>
            <tr>
                <td><?php echo ++$sno;?></td>
                <td><?php echo $data['h_id']?></td>
                <td><?php echo $data['h_name']?></td>
                <td><?php echo $data['h_email']?></td>
                <td><?php echo $data['h_password']?></td>
                <td><?php echo $data['h_contact']?></td>
                <td><img src="<?php echo 'uploads/'.$data['h_image']?>" width="50" height="50" alt=""></td>

             
                <td>
                    <a href="" class="btn btn-danger">Delete</a>
                    <a href="" class="btn btn-primary">Update</a>

                </td>

            </tr>
          <?php
                   }
          ?>
</tbody>
</table>




<!-- table end -->

















<?php

include('footer.php');

?>