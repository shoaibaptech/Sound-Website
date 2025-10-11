<?php

include('conn.php');

$id =$_GET['id'];

$query="DELETE FROM artist WHERE a_id =$id";

$data =mysqli_query($conn,$query);

if($data){


     echo"
     
     <script>
      alert('Delete_Data');
      location.href='viewartist.php'

     </script>

     
     ";

}

?>