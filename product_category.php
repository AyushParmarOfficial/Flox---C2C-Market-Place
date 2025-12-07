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
    <link type="text/css"  rel="stylesheet" href="product_category.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link
    href="https://fonts.googleapis.com/css2?family=Catamaran:wght@600;700;800;900&family=Rubik:wght@400;500;800&display=swap"
    rel="stylesheet">

    <style>
        .products{
            display: flex;
            gap: 23px;
            flex-wrap: wrap;
        }
    </style>
</head>

<body id="top">
<header class="header" data-header>
        <div class="container">
            <a href="my_account.php" class="logo">
                <figure class="developer-avatar">
                    <img src="images/profile.png" alt="developer" width="65px" height="65" loading="lazy">
                </figure>
                <span class="span" style="margin-left: 5px;">FLOX </span>
            </a>
            <!-- <div class="search-bar">
                <form method="post">
                    <input type="text" name="search" id="search" placeholder="Bike,Car,Mobie or Other... ">
                    <input type="submit" value="search" name="btnsearch" id="btnsearch" class="btn btn-secondary">
                </form>
            </div> -->
            
            <form method="post">
                <input type="submit" class="btn btn-secondary"  name="logout"  value="LogOut"/>
            </form>
             
            <a href="index1.php" class="btn btn-secondary" >Back</a>
           
           
        </div>
    </header>


    <!-- home -->
    <section class="section home has-after" id="home" data-section style="background-image : url(./images/main.jpg)">
        <div class="container">
            <div class="home-content">
                <p class="home-subtitle">
                    <strong class="strong">The Best </strong> Customer 2 Customer Market Place 
                </p>
                <h1 class="h1 home-title">
                <?php
                  if(!empty($_SESSION['id']))
                  {
                    $username = $_SESSION['user'];
                    echo "Welcome $username";
                  }
                ?>
                </h1>
                <h1 class="h1 home-subtitle"> Best Products </h1>
                <p class="section-text">
                    Transform your Life Style With Our Comprehensive C2C Website - Your Ultimate Comfort Campanion
                </p>

                <a href="#" class="btn btn-primary ">Get Started</a>
            </div>
        </div>
    </section>



    <!-- product -->
    <section class="section product has-bg-image" id="product">
        <div class="container">
            <p class="section-subtitle">Products</p>
            <div class="products">
                <?php

                $cid=$_GET['cid'];
                $cname=$_GET['name'];

                $query2="SELECT p.pid, p.name, p.price, p.subcategory,p.userid,
                        (SELECT pi.url FROM `product-image` pi WHERE pi.pid = p.pid LIMIT 1) AS url 
                        FROM product p WHERE p.status = 'active' AND p.category='$cname'";
                $data2=mysqli_query($cn,$query2);
                while($request=mysqli_fetch_assoc($data2))
                {
                    $pid=$request['pid']
                
                ?>
                    <a href="product.php?pid=<?php echo $pid ;?>">
                        <div class="product-card">
                            <figure class="card-banner img-hoder" style="height:240px ; --width:240px">
                                <img src="./product/<?php echo $request['url']; ?>" alt="products" class="img-cover" height="240px" width="240px" loading="lazy">
                            </figure>
                            <div class="card-content">
                                <div class="title-wrapper">
                                    <h3 class="h3 card-title">
                                        Price :<?php echo $request['price']; ?>
                                    </h3><br>
                                    <p class="card-text">
                                        <?php echo $request['subcategory']; ?><br>
                                        <?php echo $request['name']; ?><br>
                                        <?php 
                                            $uid=$request['userid'];
                                            $name="select * from login where id='$uid'";
                                            $data3=mysqli_query($cn,$name);
                                            while($req=mysqli_fetch_assoc($data3))
                                            {
                                                echo "Mobile No :".$req['mobile'] ."<br>";
                                                echo "Email Id  :".$req['email'];
                                        
                                            
                                            }
                                        ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </a>
            
                <?php
                }?>
              
            </div>
        </div>
        
    </section>
    

    




    <!-- Back to Top Section -->

    <a href="#top" class="back-top-btn" aria-label="back to top" data-back-top-btn>
        <ion-icon name="caret-up-sharp" aria-hidden="true"></ion-icon>
    </a>

    <!-- Custom JS Link -->
    <script src="./assets/js/script.js" defer></script>



    <!-- ION-ICON Link -->
    <script type="module" src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.esm.js"></script>
    <script nomodule src="https://unpkg.com/ionicons@5.5.2/dist/ionicons/ionicons.js"></script>


</body>
</html>