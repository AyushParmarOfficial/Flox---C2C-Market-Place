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

    <style>aside {
    width: 200px;
    margin: 8% 1%;
    position: fixed;
    left: 0;
    top: 0;
    height: 100%;
    background-color: white;
    overflow-y: auto;
    box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
    z-index: 1000;
    border-right: 5px solid blue;
    border-top: 5px solid blue;
    border-radius: 20px;
}

.slider_name {
    padding: 10px;
}

.developer-avatar {
    display: inline-block;
    margin-right: 10px;
    margin-top: 9px;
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

.user_info {
    margin-inline-start: 10px;
    padding: 10px;
    display: flex;
    align-items: center;
    margin-bottom: 10px;
}

.user_info_name {
    margin: 0;
    font-size: 20px;
    line-height: 40px;
}

.content {
    margin: 8% 250px;
    margin-inline-end: 20px;
    background-color: lightblue;
    padding: 20px;
    border-radius: 10px;
}

.head {
    background-color: white;
    border-radius: 64px;
    width: 80%;
    margin-inline-end: 20px;
    position: fixed;
    z-index: 10;
}

.msg_show {
    margin-top: 150px;
}

.send_msg {
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 10px;
    max-width: 60%;
    align-self: flex-start;
    display: flex;
    background-color: white;
}

.receive_msg {
    background-color: white;
    padding: 10px;
    border-radius: 10px;
    margin-bottom: 10px;
    max-width: 60%;
    align-self: flex-end;
}

.msg_show {
    display: flex;
    flex-direction: column;
    align-items: flex-start;
    height: 350px;
}

.msg_bar {
    position: fixed;
    bottom: 20px;
    left: 0;
    right: 0;
    background-color: white;
    padding: 10px;
    box-shadow: 0 -2px 5px rgba(0, 0, 0, 0.1);
    display: flex;
    align-items: center;
    z-index: 1000;
    margin-left: 250px;
    width: 82.5%;
    border-radius: 64px;
    height: 60px;
}

.msg_bar input[type="text"] {
    flex: 1;
    padding: 10px;
    border: 1px solid #ccc;
    border-radius: 50px;
    margin-right: 10px;
    margin-left: 30px;
    width: 1000px;
}

.msg_bar input[type="submit"] {
    padding: 10px 15px;
    background-color: blue;
    color: white;
    border: none;
    border-radius: 50px;
    cursor: pointer;
}

.msg_bar input[type="submit"]:hover {
    background-color: darkblue;
}

/* .send{
    visibility: inherit;
} */
    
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
            <a href="message.php" class="btn btn-secondary">Back</a>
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
                                        if($userid != $id5)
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

    <div class="content">
            <div class="head">
                <div class="user_info">
                    <figure class="developer-avatar">
                        <img src="images/profile.png" alt="developer" width="60px" height="60px" loading="lazy">
                    </figure>
                    <?php
                        $userid1=$_GET['userid'];
                        $query2="select * from login where id='$userid1'";
                        $data2=mysqli_query($cn,$query2);
                        while($requset=mysqli_fetch_assoc($data2))
                        {
                            echo "<p class='user_info_name'>".$requset['name']."</p>";
                        }
                    ?>
                </div>
            </div>
            <div class="msg_show">
                <?php
                    // $userid2=$_GET['userid'];
                    $query3="select * from send where userid=$userid1 order by mid asc";
                    $data3=mysqli_query($cn,$query3);
                    while($msg=mysqli_fetch_assoc($data3))
                    {
                        if($data3)
                        {
                            $rid=$msg['rid'];
                            if($msg['rid']==$rid)
                            {

                                ?>
                                    <div class="send_msg">
                                        <p class="msg">
                                            <?php echo $msg['msg'];?>
                                        </p>
                                    </div>
                                <?php
                            }  

                        }
                    }
                    // }
                    // $receive="receive";
                    // if($msg['user_type'] == $receive)
                    // {

                    $query4="select * from send where rid=$userid1 order by mid asc";
                    $data4=mysqli_query($cn,$query4);
                    while($msg1=mysqli_fetch_assoc($data4))
                    {
                        if($data4)
                        { 
                            // if($msg['userid']==$userid1)
                            // {
                                ?>
                                    <div class="receive_msg">
                                        <p class="msg">
                                            <?php echo $msg1['msg'];?>
                                        </p>
                                    </div>
                                <?php
                            //  }  

                        }
                        ?>
                        <?php
                    // }
                    
                    }
                ?>
            </div>
    </div>

    <div class="msg_bar">
    
        <form method="post" action="">
            <input type="text" name="txtmsg" id="txtmsg" placeholder="Enter the Message..">
            <input type="submit"  id="send" name="send" class="btn btn-secondary1 send"value="Send">
        </form>
    
    </div>
    <?php
        if(isset($_POST['send']))
        {   
            $msg=trim($_POST['txtmsg']);
            $pid=$_GET['pid'];
            $insert_send="insert into send values('','$id5','$msg','$userid1','$pid')";
            $send=mysqli_query($cn,$insert_send);
            if($send)
            {
                header("Location: " . $_SERVER['PHP_SELF']);
            }
        }
    ?>

</body>
</html>
