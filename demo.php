<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="demo.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Document</title>
</head>
<body>
<div class="box overlay">
    
    <i class="fas fa-users"></i>
    <a href="all_customer.php">
        <h2><?php echo 4; ?></h2>
        <p>Total Number of Customer</p>
    </a>
</div>
</body>
</html>
<?php
                $id=$_SESSION['id'];
                $query="select * from message where rid='$id' or sid='$id'";
                $data=mysqli_query($cn,$query); 
                while($rs=mysqli_fetch_assoc($data))
                {
                    ?>
                    <ul>
                    <figure class="developer-avatar">
                        <img src="images/profile.png" alt="developer" width="40px" height="40px" loading="lazy">
                    </figure>
                    <div class="sender_name">
                        <?php
                            if($rs['sid']==$id)
                            {   $rid=$rs['rid'];
                                $query1="select name from login where id='$rid'";
                                $data1=mysqli_query($cn,$query1);
                                while($reqest=mysqli_fetch_assoc($data1))
                                {
                                    echo  $reqest['name'];
                                }
                            }
                            else{
                                $sid=$rs['sid'];
                                $query2="select name from login where id='$sid'";
                                $data2=mysqli_query($cn,$query2);
                                while($reqest=mysqli_fetch_assoc($data2))
                                {
                                    echo  $reqest['name'];
                                    exit();
                                }
                            }
                           
                        ?>
                    </div>

                    </ul>
            <?php
                }
            ?>