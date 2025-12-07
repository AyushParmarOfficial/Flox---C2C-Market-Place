<?php
    include "connection.php";
    session_start();
?>

<?php 

     // Get the max price from the database
     $maxPriceQuery = mysqli_query($cn, "SELECT MAX(price) AS max_price FROM product");
     $maxPriceRow = mysqli_fetch_assoc($maxPriceQuery);
     $maxPrice = $maxPriceRow['max_price'] ?? 200000; // Default to 20000 if no products exist

    if(isset($_POST['login']))
    {
        if(empty($_SESSION['id']))
        {
            header("Location:login.php");
        }
        else
        {
            $_SESSION['id']="";
        }
    }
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
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <!-- <link rel= "stylesheet" href="style.css" /> -->
    <title>FLOX C2C Market Place</title>
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <style>
        body {
          font-family: Arial, sans-serif;
          margin: 0;
          padding: 0;
          background-color: #f0f0f0;
          color: #333;
      }

      .wapper {
          display: flex;
          flex-direction: row;
      }

      .header {
          display: flex;
          justify-content: space-between;
          align-items: center;
          background-color:rgb(44, 126, 177); 
          color: white;
          padding: 5px 10px;
          width: 99%; 
          position: fixed; 
          top: 0; 
          left: 0; 
          z-index: 1000; 
      }

      .company .cname {
          font-size: 20px;
          font-weight: bold;
      }

      .area, .searchbar, .login-filed, .sellbtn {
          margin-left: 10px;
      }

      .area{
          padding: 5px;
          border: 1px solid #ccc;
          border-radius: 4px;
        
      }

      .area-dropbox{
          height: 30px;
          width: 200px;
      }

      .search {
          padding: 5px;
          border: 1px solid #ccc;
          border-radius: 4px;
          width: 900px;
          height: 30px;
      }



      .left-portion {
          width: 13%; 
          background-color: #ffffff; 
          padding: 20px;
          box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
          margin-top: 60px; 
      }

      .price-filter {
          margin-bottom: 20px; /* Space below the price filter section */
      }

      .price-heading h1 {
          margin: 0; 
          font-size: 1.8rem;
          padding-bottom: 10px;
      }

      .price-filter input[type="checkbox"] {
          display: inline-block; 
          margin-right: 10px; 
      }

      .price-filter label {
          display: block; 
          margin: 5px 0; 
          cursor: pointer; 
      }

      .slider-container {
        margin: 20px;
      }

      .showtimes {
        margin-top: 20px;
      }

      .hidden {
        display: none;
      }

      .catagory-type a {
          display: block; 
          margin: 5px 0;
          color: #007BFF; 
          text-decoration: none;
      }
      .catagory-heading h1{
        font-size: 1.8rem;
        padding-bottom: 10px;
      }

      .catagory-type a:hover {
          text-decoration: underline; 
      }

      .container {
        flex-grow: 1; 
        padding: 20px;
        background-color: #ffffff; 
        box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
        margin-top: 60px; 
        display: flex; 
        flex-wrap: wrap; 
        height: 90vb;
        width: 70vb;
      }

      .product {
        background-color: #f9f9f9; 
        border: 1px solid #ddd; 
        border-radius: 8px; 
        box-shadow: 0 2px 5px rgba(0, 0, 0, 0.1); 
        margin: 10px; 
        padding: 15px;
        box-sizing: border-box; 
        transition: transform 0.2s;
        width: 380px;
        height: 530px;
        
      }

      /* .product:hover {
        transform: scale(1.05); 
      } */

      .product-image:hover {
        transform: scale(1.05); 
      }

      .image {
        margin-bottom: 10px; 
      }
      .img{
        height: 350px;
        width: 350px;
      }
      .product-image {
      
        border-radius: 5px; 
        width: 350px;
        height: 350px;
        transition: transform 0.2s;
      }

      .details {
        text-align: center; 
      }

      .details h2 {
        font-size: 18px; 
        margin: 5px 0; 
        color: #333; 
      }

      .details h3 {
        font-size: 16px; 
        margin: 10px 0; 
        color: #007BFF; 
      }

      /* From Uiverse.io by H_K_MENON */ 
      .animated-button {
          position: relative;
          display: flex;
          align-items: center;
          gap: 4px;
          padding: 16px 36px;
          border: 4px solid;
          border-color: transparent;
          font-size: 16px;
          background-color: inherit;
          border-radius: 100px;
          font-weight: 600;
          color: rgb(47, 248, 255);
          box-shadow: 0 0 0 2px rgb(47, 255, 238);
          cursor: pointer;
          overflow: hidden;
          transition: all 0.6s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .animated-button svg {
          position: absolute;
          width: 24px;
          fill: rgb(47, 255, 255);
          z-index: 9;
          transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .animated-button .arr-1 {
          right: 16px;
        }
        
        .animated-button .arr-2 {
          left: -25%;
        }
        
        .animated-button .circle {
          position: absolute;
          top: 50%;
          left: 50%;
          transform: translate(-50%, -50%);
          width: 20px;
          height: 20px;
          background-color: rgb(47, 224, 255);
          border-radius: 50%;
          opacity: 0;
          transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .animated-button .text {
          position: relative;
          z-index: 1;
          transform: translateX(-12px);
          transition: all 0.8s cubic-bezier(0.23, 1, 0.32, 1);
        }
        
        .animated-button:hover {
          box-shadow: 0 0 0 12px transparent;
          color: #212121;
          border-radius: 12px;
        }
        
        .animated-button:hover .arr-1 {
          right: -25%;
        }
        
        .animated-button:hover .arr-2 {
          left: 16px;
        }
        
        .animated-button:hover .text {
          transform: translateX(12px);
        }
        
        .animated-button:hover svg {
          fill: #212121;
        }
        
        .animated-button:active {
          scale: 0.95;
          box-shadow: 0 0 0 4px greenyellow;
        }
        
        .animated-button:hover .circle {
          width: 220px;
          height: 220px;
          opacity: 1;
        }
        /* From Uiverse.io by vinodjangid07 */ 
      .Btn {
          width: 140px;
          height: 40px;
          border: none;
          border-radius: 10px;
          background: linear-gradient(to right,#77530a,#ffd277,#77530a,#77530a,#ffd277,#77530a);
          background-size: 250%;
          background-position: left;
          color: #ffd277;
          position: relative;
          display: flex;
          align-items: center;
          justify-content: center;
          cursor: pointer;
          transition-duration: 1s;
          overflow: hidden;
        }
        
        .Btn::before {
          position: absolute;
          content: " + Sell";
          color: #ffd277;
          display: flex;
          align-items: center;
          justify-content: center;
          width: 97%;
          height: 90%;
          border-radius: 8px;
          transition-duration: 1s;
          background-color: rgba(0, 0, 0, 0.842);
          background-size: 200%;
        }
        
        .Btn:hover {
          background-position: right;
          transition-duration: 1s;
        }
        
        .Btn:hover::before {
          background-position: right;
          transition-duration: 1s;
        }
        
        .Btn:active {
          transform: scale(0.95);
        }

      .btn-success{
        width: 100px;;
      }
    </style>
</head>
<body>
    <div class="wapper">
        <div class="header">
            <div class="company">
                <p class="cname">FLOX </p>
            </div>
            <div class="area">
                <select name="area" id="area" class="area-dropbox">
                    <option value="Amroli">Amroli</option>
                    <option value="Katargam">Katargam</option>
                    <option value="Dabholi">Dabholi</option>
                </select>
            </div>
            <div class="searchbar">
                <input type="text" class="search" placeholder="Mobile , Car , Bike , Other....">
            </div>
            <div class="login-filed">
                <!-- From Uiverse.io by H_K_MENON --> 
                 <form  method="post">
                    <button class="animated-button" name= "login">
                    <svg viewBox="0 0 24 24" class="arr-2" xmlns="http://www.w3.org/2000/svg">
                        <path
                        d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"
                        ></path>
                    </svg>
                    <?php 
                        if(empty($_SESSION['id']))
                        {
                            echo "<span class='text'>Log In </span>";
                        }
                        else
                        {
                            echo " <span class='text'>Log Out </span>";
                        }
                    ?>
                
                    <span class="circle"></span>
                    <svg viewBox="0 0 24 24" class="arr-1" xmlns="http://www.w3.org/2000/svg">
                        <path
                        d="M16.1716 10.9999L10.8076 5.63589L12.2218 4.22168L20 11.9999L12.2218 19.778L10.8076 18.3638L16.1716 12.9999H4V10.9999H16.1716Z"
                        ></path>
                    </svg>
                    </button>
                </form>
                

            </div>
            <div class="sellbtn">
                <!-- From Uiverse.io by vinodjangid07 --> 
                <form method="post">
                    <button class="Btn" name="sell">
                    </button>
                </form>
            </div>
        </div>
        <div class="left-portion">
            <form method="post">
                <div class="price-filter">
                    <div class="price-heading">
                        <h1>Price Filter</h1>
                    </div>
                    <div class="slider-container">
                        <label for="priceRange"> ₹<span id="priceValue"><?php echo $maxPrice; ?></span></label>
                        <input type="range" id="priceRange" name="priceRange" min="100" max="200000" value="<?php echo $maxPrice; ?>" step="100">
                    </div>
                </div>
                <div class="catagory">
                    <div class="catagory-heading">
                        <h1>All category</h1>
                    </div>
                    <div class="catagory-type">
                        <?php 
                            $category="select * from category" ;
                            $data1=mysqli_query($cn,$category);
                            $count=mysqli_num_rows($data1);
                            if($count>0)
                            {
                                while($rs=mysqli_fetch_assoc($data1))
                                {
                                    ?>
                                        <input type="checkbox" name="category" id="category" value="<?php echo $rs['name'] ?> "><?php echo $rs['name'] ;?> <br>
                                    <?php
                                }
                            }
                        ?>
                    </div>
                </div>
                <div class="btnapply">
                    <input type="submit" value="Apply" id="btnapply" name="btnapply" class="btn btn-success">
                </div>
            </form>
        </div>

        <div class="container">
           
        <?php


            if (isset($_POST['btnapply'])) 
            {
                $maxPrice = $_POST['priceRange'];
                $category= isset($_POST['category']);
                $query = "SELECT p.pid, p.name, p.price, p.subcategory, 
                (SELECT pi.url FROM `product-image` pi WHERE pi.pid = p.pid LIMIT 1) AS url 
                FROM product p WHERE p.status = 'active' AND p.price <= $maxPrice or p.category= '$category'";    
            
            }
            else
            {
            
            $query = "SELECT p.pid, p.name, p.price, p.subcategory, 
                (SELECT pi.url FROM `product-image` pi WHERE pi.pid = p.pid LIMIT 1) AS url 
                FROM product p WHERE p.status = 'active' AND p.price <= $maxPrice";
            }
            $data= mysqli_query($cn,$query);
            while($rs=mysqli_fetch_assoc($data))
            {
                $pid=$rs['pid'];
                ?>
                    <div class="product">
                        <div class="img">
                            <img src="product/<?php echo $rs['url']; ?>" class="product-image" />
                        </div>
                        <div class="details">
                            <h3>Price: ₹<?php echo $rs['price']; ?></h3>
                            <h2><?php echo $rs['subcategory']; ?></h2>
                            <h2><?php echo $rs['name']; ?></h2>
                            <a href="product.php?pid=<?php echo $rs['pid']; ?>" class="btn btn-danger">View</a>
                        </div>
                    </div>
                <?php
               
            }
        ?>
           
        
        </div>
    </div>
    <script>
    document.addEventListener("DOMContentLoaded", function () {
        let priceRange = document.getElementById("priceRange");
        let priceValue = document.getElementById("priceValue");

        // Set the initial value
        priceValue.textContent = priceRange.value;

        // Update dynamically as slider moves
        priceRange.addEventListener("input", function () {
            priceValue.textContent = this.value;
        });
    });
</script>
</body>
</html>