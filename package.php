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
    <link type="text/css"  rel="stylesheet" href="package.css">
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
       

        .btn {
            padding: 10px 20px; 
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
                <h1 class="h1 home-subtitle"> Best Package </h1>
                <p class="section-text">
                    Your Product Upload Limitation is Expried so Buy our Product package to Sell your product.
                </p>

                <a href="#" class="btn btn-primary ">Get Started</a>
            </div>
        </div>
    </section>



    <!-- product -->
    <section class="section product has-bg-image" id="product">
        <div class="container">
            <p class="section-subtitle">Package</p>
            <div class="products">
                <?php

                $query2="select * from package where status='active'";
                $data2=mysqli_query($cn,$query2);
                while($request=mysqli_fetch_assoc($data2))
                {
                
                ?>
                    <!-- <a href="product.php?pid=<?php echo $pid ;?>"> -->
                        <div class="product-card">
                            <div class="card-content">
                                <div class="title-wrapper">
                                    <h3 class="h3 card-title">
                                        Product QTY :   <?php echo $request['qty']; ?>
                                    </h3><br>
                                    <p class="card-text">
                                        <?php echo "Price  :  ".$request['price']; ?><br>
                                    </p>
                                    
                                    <a href="payment.php?pid=<?php echo $request['id']; ?>&price=<?php echo $request['price']; ?>&qty=<?php echo $request['qty']; ?>" class="btn btn-primary"> Buy</a>
                                </div>
                            </div>
                        </div>
                    <!-- </a> -->
            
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