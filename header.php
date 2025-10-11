<?php

include('session.php');


?>

<!DOCTYPE html>
<html xmlns="http://www.w3.org/1999/xhtml">
<head>
      <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1.0" />
    <title>Free Bootstrap Admin Template : Two Page</title>
	<!-- BOOTSTRAP STYLES-->
    <link href="assets/css/bootstrap.css" rel="stylesheet" />
     <!-- FONTAWESOME STYLES-->
    <link href="assets/css/font-awesome.css" rel="stylesheet" />
        <!-- CUSTOM STYLES-->
    <link href="assets/css/custom.css" rel="stylesheet" />
     <!-- GOOGLE FONTS-->
   <link href='http://fonts.googleapis.com/css?family=Open+Sans' rel='stylesheet' type='text/css' />
</head>
<body>

     
           
          
    <div id="wrapper">
         <div class="navbar navbar-inverse navbar-fixed-top">
            <div class="adjust-nav">
                <div class="navbar-header">
                    <button type="button" class="navbar-toggle" data-toggle="collapse" data-target=".sidebar-collapse">
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                        <span class="icon-bar"></span>
                    </button>
                   <?php

                   if(isset($_SESSION['db_id'])){
                    $id = $_SESSION['db_id'];

                    $query = "SELECT * FROM users WHERE u_id =$id";
                
                    $run = mysqli_query($conn , $query);
                 
                    $data =  mysqli_fetch_array($run);
                
                    $username = $data['u_name'];
                  ?>

<h1><?php  echo $username; ?></h1>

              
              

<?php                    
                                
                }
                
                ?>
           

              
               
                
                </div>
                <div class="navbar-collapse collapse">
                    <ul class="nav navbar-nav navbar-right">
                        <li><a href="#">See Website</a></li>
                        <li><a href="#">Open Ticket</a></li>
                        <li><a href="#">Report Bug</a></li>
                    </ul>
                </div>

            </div>
        </div>
        <!-- /. NAV TOP  -->
        <nav class="navbar-default navbar-side" role="navigation">
            <div class="sidebar-collapse">
                <ul class="nav" id="main-menu">
                    <li class="text-center user-image-back">
                        <img src="assets/img/find_user.png" class="img-responsive" />
                     
                    </li>


                    <li>
                        <a href="Album.php"><i class="fa fa-desktop "></i>Album</a>
                    </li>
                    <!-- <li>
                        <a href="#"><i class="fa fa-edit "></i>Inventory<span class="fa arrow"></span></a>
                        <ul class="nav nav-second-level">
                            <li>
                                <a href="#">Supplier</a>
                            </li>
                            <li>
                                <a href="#">Category</a>
                            </li>
                            <li>
                                <a href="#">Product</a>
                            </li>
                        </ul>
                    </li> -->

                    <li>
                        <a href="artist.php"><i class="fa fa-table "></i>Artist</a>
                    </li>


                    
                    <li>
                        <a href="Genre.php"><i class="fa fa-table "></i>Genre</a>
                    </li>
                
                    
                    <li>
                        <a href="language.php"><i class="fa fa-table "></i>Languages</a>
                    </li>


                    <li>
                        <a href="music.php"><i class="fa fa-table "></i>Music</a>
                    </li>

                

                    <li>
                        <a href="video.php"><i class="fa fa-table "></i>Videos</a>
                    </li>



                    
                    <li>
                        <a href="user.php"><i class="fa fa-table "></i>Users</a>
                    </li>

                    <li>
                        <a href="signin.php"><i class="fa fa-table "></i>Logout</a>
                    </li>
                
                </ul>

                <input type="submit" class="btn btn-primary" name="submit" value="submit">

            </div>

        </nav>
        <!-- /. NAV SIDE  -->
        <div id="page-wrapper" >
            <div id="page-inner">
              
                   

                     <!-- Content area start -->
                  
                     