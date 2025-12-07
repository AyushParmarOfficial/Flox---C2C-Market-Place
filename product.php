<?php
include "connection.php";
session_start();
$pid = $_GET['pid'];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLOX C2C Market Place</title>
    <link rel="stylesheet" href="product.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>

        :root{
            --coquelicot: hsl(237, 97%, 74%);
            --white: hsl(0, 0%, 100%);
            --rich-black-fogra-29-1: hsl(254, 41%, 12%);
        }
        body {
            display: flex;
            justify-content: center; 
            align-items: center; 
            height: 100vh; 
            margin: 0; 
            background-color: #e0e7ff; 
            font-family: Arial, sans-serif; 
        }

        .container {
            width: 100%;
            
            padding: 30px; 
            background-color: white;
            border: 1px solid #d1d5db; 
            border-radius: 12px; 
            box-shadow: 0 8px 16px rgba(0, 0, 0, 0.2); 
            text-align: center; 
            transition: transform 0.2s; 
        }

        .container:hover {
            transform: translateY(-5px); 
        }

        .horizontal-gallery {
            display: flex;  
            gap: 10px; 
            overflow-x: auto; 
            justify-content: center;
            height: 300px;
            margin-bottom: 20px; 
        }

        .horizontal-gallery img {
            width: 100%;
            max-width:600px;
            height: auto; 
            border-radius: 5px; 
            transition: transform 0.2s;
        }

        /* .horizontal-gallery img:hover {
            transform: scale(1.05); 
        } */

        .product-info {
            text-align: left; 
            margin-top: 20px; 
        }

        .product-info h2 {
            margin: 0; 
            font-size: 24px; 
            color: #333; 
        }

        .product-info .price {
            font-size: 20px; 
            color:rgb(37, 17, 217); 
            margin: 10px 0; 
        }

        .product-info .description {
            font-size: 16px; 
            color: #555; 
        }
        .product-image{
            height: 400px;
            width: 400px;
        }
        .btn-secondary1:is(:hover, :focus) {
            background-color: var(--white);
            color: var(--coquelicot);
        }
        .btn {
            max-width: max-content;
            font-size: var(--fs-6);
            text-transform: uppercase;
            font-weight: var(--fw-500);
            padding: 15px 35px;
            border-radius:20px;
            transition: var(--transition-1);

        }
        .btn-secondary1 {
            background-color: var(--coquelicot);
            color: var(--white);
        }
        
    </style>
</head>
<body>
    <div class="wrapper">
        <div class="container">
            <div class="horizontal-gallery">
                <?php
                $image = "SELECT * FROM `product-image` WHERE pid ='$pid' ORDER BY imageid";
                $data = mysqli_query($cn, $image);
                if ($data) {
                    while ($rs = mysqli_fetch_assoc($data)) {
                        echo "<img class='product-image' src='product/" . $rs['url'] . "' />";
                    }
                }
                ?>
            </div>
            <?php
            $q2 = "SELECT * FROM product WHERE pid = '$pid'";
            $data = mysqli_query($cn, $q2);
            while ($rs1 = mysqli_fetch_assoc($data)) {
                ?>
                <div class="product-info">
                    <h2><?php echo $rs1['name']; ?></h2>
                    <div class="price">
                        <label for="price">Price:</label>
                        <p>₹ <?php echo $rs1['price']; ?> /-</p>
                    </div>
                    <div class="description">
                        <label for="description">Description:</label>
                        <p><?php echo $rs1['discription']; ?></p>
                    </div>
                </div>
                <?php
                    $userid=$rs1['userid'];
                    $pid=$rs1['pid'];
                ?>
               
                <form method="post">
                    <input type="submit" value="Message" id="msg" name="msg" class="btn btn-secondary1" >
                </form>

                <?php
                if(isset($_POST['msg']))
                {
                    $id=$_SESSION['id'];
                    if($id==$userid)
                    {
                        echo "<script> alert('You not msg Your self ....'); </script>";
                    }
                    else
                    {
                        header("Location:show_msg.php?userid=$userid&pid=$pid");
                    }
                }
            }
            ?>     
            
      
        <form method="post">
            <input type="submit" value="Back" class="btn btn-secondary1" id="back" name="back">
        </form>
        <?php
            // $index=$_GET['index'];
            // if($index==1)
            // {
            //     header("Location:index1.php");
            // }
            // elseif($index==2)
            // {
            //     header("Location:product_category.php");
            // }
            if(isset($_POST['back'])){
                echo"<script> window.location.href='index1.php' ;</script>";
            }
        ?> 
        </div>
    </div>
</body>
</html