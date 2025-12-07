<?php
    include "connection.php";
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLOX C2C Market Place</title>
    <link type="text/css"  rel="stylesheet" href="main.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
    href="https://fonts.googleapis.com/css2?family=Catamaran:wght@600;700;800;900&family=Rubik:wght@400;500;800&display=swap"
    rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">

    <style>
       aside {
            width: 200px;
            margin: 8% 1%;
            position: fixed;
            left: 0;
            top: 0;
            height: 100%;
            background-color: #f8f9fa;
            overflow-y: auto;
            box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
            z-index: 1000;
            border-right: 5px solid blue;
            border-top: 5px solid blue;
            border-radius: 20px;
        }

        .slider_name {
            padding: 10px;
            /* border-bottom: 1px solid #ddd; */
        }

        .developer-avatar {
            display: inline-block;
            margin-right: 10px;
        }

        .slider-item {
            display: flex;
            align-items: center;
            margin-bottom: 10px;
        }

        .name {
            margin: 0;
            font-size: 14px;
            line-height: 40px;
        }
    
    </style>
</head>
<body id=top>

    <!-- header -->
    <header class="header" data-header>
        <div class="container">
            <a href="my_account.php" class="logo">
                <figure class="developer-avatar">
                    <img src="images/profile.png" alt="developer" width="65px" height="65" loading="lazy">
                </figure>
                <span class="span" style="margin-left: 5px;">FLOX </span>
            </a>
            <nav class="navbar" data-navbar>
                <ul class="navbar-list">
                    <li>
                        <a href="#home" class="navbar-link active" datd-nav-link>Home</a>
                    </li>
                    <li>
                        <a href="#about" class="navbar-link" data-nav-link>About</a>
                    </li>
                    <li>
                        <a href="#category" class="navbar-link" data-nav-link>Category</a>
                    </li>
                    
                    <li>
                        <a href="#product" class="navbar-link" data-nav-link>Products</a>
                    </li>
                    <li>
                        <a href="#contact" class="navbar-link" data-nav-link>Contact</a>
                    </li>
                </ul>
            </nav>

            <!-- <div class="search-bar">
                <form method="post">
                    <input type="text" name="search" id="search" placeholder="Bike,Car,Mobie or Other... ">
                    <input type="submit" value="search" name="btnsearch" id="btnsearch" class="btn btn-secondary">
                </form>
            </div> -->
            
            
            <form method="post">
                <input type="submit" value="Sell" class="btn btn-secondary" name="sell">
            </form>
            <a href="index1.php" class="btn btn-secondary">Back</a>
            <?php
            if(isset($_POST['sell']))
            {
                if(empty($_SESSION['id']))
                {
                    header("Location:login.php");
                }
                else
                {
                    header("Location:sell.php");
                }
            }
            ?>
        </div>
    </header>
    
    <aside>

        <nav class="mt-4 slidbar ">
            <?php
                    // $id5=$_SESSION['id'] ;
                    // $query="select * from login where id=$id5 ";
                    // $data=mysqli_query($cn,$query);
                    // while($rs=mysqli_fetch_assoc($data))
                    // {
                    ?>
                    <div class="slider_name">
                        <?php
                            $id5="";
                            if(empty($_SESSION['id']))
                            {
                                header("Location:login2.php");
                            }
                            else
                            {
                                $id5=$_SESSION['id'] ;
                            }
                          
                            $query1="select * from send where userid=$id5 or rid=$id5 ";
                            $data1=mysqli_query($cn,$query1);
                            if(mysqli_num_rows($data1)!=0)
                            {
                                while($res=mysqli_fetch_assoc($data1))
                                {
                                    $userid=$res['userid'];
                                    $rid=$res['rid'];
                                    // if($userid == $id5)
                                    // {
                                        if($userid != $id5 && $rid !=$userid)
                                        {
                                            ?>
                                           <ul>
                                                <a href="show_msg.php?userid=<?php echo $userid ;?>">
                                                <li class="slider-item"> <!-- Added a list item for better structure -->
                                                    <figure class="developer-avatar">
                                                        <img src="images/profile.png" alt="developer" width="40px" height="40px" loading="lazy">
                                                    </figure>
                                                    <?php
                                                    $query2="select * from login where id='$userid'";
                                                    $data2=mysqli_query($cn,$query2);
                                                    while($request=mysqli_fetch_assoc($data2))
                                                    {
                                                        echo "<p class='name'>".$request['name']."</p>";
                                                    }
                                                    
                                                    ?>
                                                </li>
                                                </a>
                                            </ul><?php
                                        }
                                        // elseif($rid != $id5)
                                        // {
                                        //     // $query3="select * from send where rid=$rid";
                                        //     // $data3=mysqli_query($cn,$query3);
                                        //     // if(mysqli_num_rows($data3) !=0);
                                        //     // {
                                        //     //     while($xyz=mysqli_fetch_assoc($data3))
                                        //     //     {
                                        //             $query4="select * from send where userid=$rid";
                                        //             $data4=mysqli_query($cn,$query4);
                                        //             if(mysqli_num_rows($data4)==0)
                                        //             {
                                        //                 ?>
                                        <!-- //                 <ul>
                                        //                     <a href="show_msg.php?userid=<?php //echo $userid ;?>">
                                        //                     <li class="slider-item"> 
                                        //                         <figure class="developer-avatar">
                                        //                             <img src="images/profile.png" alt="developer" width="40px" height="40px" loading="lazy">
                                        //                         </figure> -->
                                                                <?php
                                        //                         $query2="select * from login where id='$userid'";
                                        //                         $data2=mysqli_query($cn,$query2);
                                        //                         while($request=mysqli_fetch_assoc($data2))
                                        //                         {
                                        //                             echo "<p class='name'>".$request['name']."</p>";
                                        //                         }
                                        //                         ?>
                                        <!-- //                     </li>
                                        //                     </a>
                                        //                 </ul>--><?php 
                                        //             }
                                        //         // }
                                            // }
                                        // }
                                    // }
                                }
                            }
                            else "No chats available..";
                        ?>
                    </div>
                    <?php
                // }
            ?>
        </nav>
        <!-- /.sidebar-menu -->

    </aside>
</body>
</html>
