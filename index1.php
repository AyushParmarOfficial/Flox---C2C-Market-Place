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

            <div class="search-bar">
                <form method="post">
                    <input type="text" name="search" id="search" placeholder="Bike,Car,Mobie or Other... ">
                    <input type="submit" value="search" name="btnsearch" id="btnsearch" class="btn btn-secondary">
                </form>
            </div>
            <?php 
                if(empty($_SESSION['id']))
                {
                ?>
                    <a href="login2.php" class="btn btn-secondary" >LogIn</a>
                <?php
                }
                else 
                { 
                ?>  
                    <form method="post">
                        <input type="submit" class="btn btn-secondary"  name="logout"  value="LogOut"/>
                    </form>
                <?php
                if(isset($_POST['logout']))
                {
                    $_SESSION['id']='';
                    // header("Location:login.php");
                }
                }
            ?>
            
            <form method="post">
                <input type="submit" value="Sell" class="btn btn-secondary" name="sell">
            </form>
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
    <!-- Home -->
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
                <h1 class="h1 home-subtitle"> Purchase Best TO Better Comfort </h1>
                <p class="section-text">
                    Transform your Life Style With Our Comprehensive C2C Website - Your Ultimate Comfort Campanion
                </p>

                <a href="#" class="btn btn-primary ">Get Started</a>
                <a href="message.php" class="btn btn-secondary"> Msg</a>
            </div>
        </div>
    </section>

    <!-- Category -->
     <section class="section class has-bg-image" id="category">
        <div class="container">
            <p class="section-subtitle"> Our Categorys</p>

            <ul class="class-list has-scrollbar">
                <?php
                    $query="select * from category";
                    $data=mysqli_query($cn,$query);
                    if(mysqli_num_rows($data)!=0)
                    {
                        while($rs=mysqli_fetch_assoc($data))
                        {   
                            $cid= $rs['cid'];
                            $name=$rs['name'];
                            $query1="select * from product where category='$name'";
                            $data1=mysqli_query($cn,$query1);
                            $count=mysqli_num_rows($data1);
                            if($count != 0)
                            {
                            ?>
                                <li class="scrollbar-item">
                                    <a href="product_category.php?cid=<?php echo $cid ;?>&name=<?php echo $name ;?>" >
                                        <div class="class-card">
                                            <figure class="card-banner img-holder" style="height:240px ; --width:240px;">
                                                <img src="./images/<?php echo $rs['img'] ;?>" alt="category" class="img-cover" height="240px" width="240px" loading="lazy">
                                            </figure>
                                        
                                            <div class="card-content">
                                                <div class="title-wrapper">
                                                    <h3 class="h3 card-title">
                                                    <?php echo $rs['name'] ;?>
                                                    </h3>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                </li>
                            <?php
                            }
                        }
                    }
                ?>
                
            </ul>

        </div>
     </section>

     <!-- About Us -->
    <section class="section about bg-dark" id="about" aria-lable="about">
        <div class="container">
            <div class="about-content">
                <p class="section-subtitle">About Us</p>

                <h2 class="h2 section-title"> Welcome To Our FLOX C2C Market Place</h2>

                <p class="section-text">
                We are committed to transparency, security, and user satisfaction. Our core values guide us in building a marketplace that prioritizes the needs of our users.
                </p>
                <p class="section-text">
                We empower our users to take control of their buying and selling experiences. With tools and resources at your fingertips, you can make informed decisions and engage with other users confidently.
                </p>
                <p class="section-text">
                We empower our users to take control Your safety is our priority. We implement robust security measures to protect your personal information and ensure safe transactions. Our dedicated support team is always here to assist youof their buying and selling experiences. With tools and resources at your fingertips, you can make informed decisions and engage with other users confidently.
                </p>
                <div class="wrapper">
                    <div class="about-developer">
                        <figure class="developer-avatar">
                            <img src="images/ayush.jpg" alt="developer" width="65px" height="65" loading="lazy">
                        </figure>
                        
                        <div>
                            <h3 class="h3 developer-name"> Ayush Parmar</h3>
                            <p class="developer-title">Backend Developer and Intrect With Frontend</p><br>
                        </div>

                        <div>
                            <a href="#" class="btn btn-primary">Explore More</a>
                        </div>
                    </div>
                </div>
            </div>
        </div>

    </section>

    <!-- Products -->

    <section class="section product has-bg-image" id="product">
        <div class="container">
            <p class="section-subtitle">Products</p>
            <div class="pro">
            <?php
                
                if(isset($_POST['btnsearch']))
                {
                    $prompt=trim($_POST['search']);
                    if(empty($prompt))
                    {
                        $query2="SELECT p.pid, p.name, p.price, p.subcategory, 
                                    (SELECT pi.url FROM `product-image` pi WHERE pi.pid = p.pid LIMIT 1) AS url 
                                FROM product p WHERE p.status = 'active'";
                        $data2=mysqli_query($cn,$query2);
                        while($request=mysqli_fetch_assoc($data2))
                        {
                            $pid=$request['pid']
                        
                        ?>
                        <a href="product.php?pid=<?php echo $pid ;?>&index=2">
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
                                        <?php echo $request['name']; ?>
                                        </p>
                                    </div>
                                </div>
                            </div>
                        </a>
                        <?php
                        }
                    }
                    else
                    {
                        $array=explode(" ",$prompt);
                        for($i=0;$i<count($array);$i++)
                        {
                            $word=$array[$i];
                            $search="select * from product where category='$word' or subcategory='$word' or name='$word' or Price='$word' or discription='$word'";
                            $Query4=mysqli_query($cn,$search);
                            if(mysqli_num_rows($Query4)!=0)
                            {
                                while($rs=mysqli_fetch_assoc($Query4))
                                {
                                    $query2="SELECT p.pid, p.name, p.price, p.subcategory, 
                                    (SELECT pi.url FROM `product-image` pi WHERE pi.pid = p.pid LIMIT 1) AS url 
                                    FROM product p WHERE p.status = 'active' AND p.pid=$rs[pid]";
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
                                                    <?php echo $request['name']; ?>
                                                    </p>
                                                </div>
                                            </div>
                                        </div>
                                    </a>
                                    <?php
                                    }
                                }
                            }
                            elseif(mysqli_num_rows($Query4)==0)
                            {
                                $query2="SELECT p.pid, p.name, p.price, p.subcategory, 
                                        (SELECT pi.url FROM `product-image` pi WHERE pi.pid = p.pid LIMIT 1) AS url 
                                        FROM product p WHERE p.status = 'active'";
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
                                                <?php echo $request['name']; ?>
                                                </p>
                                            </div>
                                        </div>
                                    </div>
                                </a>
                                <?php
                                }
                            }
                        }
                    }
                }
                else
                {
                    $query2="SELECT p.pid, p.name, p.price, p.subcategory, 
                            (SELECT pi.url FROM `product-image` pi WHERE pi.pid = p.pid LIMIT 1) AS url 
                            FROM product p WHERE p.status = 'active'";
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
                                    <?php echo $request['name']; ?>
                                    </p>
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php
                    }
                }
            ?>
            </div>
        </div>
        
    </section>





    <!-- Footer Section -->
    <footer class="footer overlay" id="contact">

        <div class="section footer-top bg-dark has-bg-image">

            <div class="fcontainer">

                <div class="footer-brand">
                <a href="index.php" class="logo">
                    <span class="span">FLOX</span>
                </a>

                <p class="footer-brand-text">
                    Lorem ipsum dolor sit amet consectetur, adipisicing elit. Provident.
                </p>

                </div>

                <ul class="footer-list">
                <li>
                    <p class="footer-list-title has-before">Our Links</p>
                </li>

                <li>
                    <a href="#home" class="footer-link">Home</a>
                </li>

                <li>
                    <a href="#about" class="footer-link">About Us</a>
                </li>

                <li>
                    <a href="#blog" class="footer-link">Blog</a>    
                </li>

                <li>
                    <a href="#contact" class="footer-link">Contact Us</a>
                </li>
                </ul>

                <ul class="footer-list">
                <li>
                    <p class="footer-list-title has-before">Contact Us</p>
                </li>

                <li class="footer-list-item">
                    <div class="icon">
                    <ion-icon name="location" aria-hidden="true"></ion-icon>
                    </div>

                    <address class="address footer-link">
                    1247/Plot No. 39, 15th Phase, Colony, Kukatpally, Hyderabad
                    </address>
                </li>

                <li class="footer-list-item">
                    <div class="icon">
                    <ion-icon name="call" aria-hidden="true"></ion-icon>
                    </div>

                    <div>
                    <a href="tel:1800-121-3637" class="footer-link">1800-121-3637</a>
                    <a href="tel:+91 555 234-8765" class="footer-link">+91 555 234-8765</a>
                    </div>
                
                </li>

                <li class="footer-list-item">
                    <div class="icon">
                    <ion-icon name="mail" aria-hidden="true"></ion-icon>
                    </div>

                    <div>
                    <a href="mailto:info@GymiFY.com" class="footer-link">info@FLOX.com</a>
                    <a href="mailto:services@GymiFY.com" class="footer-link">services@FLOX.com</a>
                    </div>
                    
                </li>
                
                </ul>
            
                <ul class="footer-list">
                <li>
                    <p class="footer-list-title has-before">Our Newsletter</p>
                </li>

                <li>
                    <form action="" class="footer-form">
                    <input type="email" name="email_address" class="input-field" aria-label="email" placeholder="Email Address" required>

                    <button type="submit" aria-label="Submit" class="btn btn-primary">
                        <ion-icon name="chevron-forward-sharp" aria-hidden="true"></ion-icon>
                    </button>
                    
                    </form>
                
                </li>
                
                <li>
                
                    <ul class="social-list">
                    <li>
                        <a href="www.facebook.com" class="social-link">
                        <ion-icon name="logo-facebook"></ion-icon>
                        </a>
                    </li>

                    <li>
                        <a href="www.facebook.com" class="social-link">
                        <ion-icon name="logo-instagram"></ion-icon>
                        </a>
                    </li>

                    <li>
                        <a href="www.facebook.com" class="social-link">
                        <ion-icon name="logo-twitter"></ion-icon>
                        </a>
                    </li>
                    
                    </ul>
                </li>
                </ul>
            
            </div>

            </div>

            <div class="footer-bottom">
            <div class="container">
                <p class="copyright">
                &copy; 2025 FLOX C2C Market Place. All Rights Reserved By <a href="#" class="copyright-link">FLOX</a>
                </p>

                <ul class="footer-bottom-list">
                
                <li>
                    <a href="#" class="footer-bottom-link has-before">Privacy Policy</a>
                </li>

                <li>
                    <a href="#" class="footer-bottom-link has-before">Terms & Conditions</a>
                </li>
            
                </ul>
            
            </div>
        </div>

    </footer>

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