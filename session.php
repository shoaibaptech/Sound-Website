
<?php
session_start();
include('conn.php');

if($id = $_SESSION['db_id']){

    $query = "select * from users where u_id = $id";

    $run = mysqli_query($conn , $query);

    $data =  mysqli_fetch_array($run);

    $username = $data['u_name'];

}
else{

    header('location:signin.php');
}

?>