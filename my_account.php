<?php
    include "connection.php";
    session_start();

    if(empty($_SESSION['id']))
    {
        header("Location:login2.php");
    }
?>



<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLOX C2C Market Place</title>
    <link type="text/css"  rel="stylesheet" href="my_account.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link
    href="https://fonts.googleapis.com/css2?family=Catamaran:wght@600;700;800;900&family=Rubik:wght@400;500;800&display=swap"
    rel="stylesheet">

    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
        .btn-secondary1 {
    background-color: var(--white);
    color: var(--coquelicot);
}

body{
    text-decoration: none;
}

.btn-secondary1:is(:hover, :focus) {
    background-color: var(--rich-black-fogra-29-1);
}
.btn {
    max-width: max-content;
    font-size: var(--fs-6);
    text-transform: uppercase;
    font-weight: var(--fw-500);
    padding: 15px 35px;
    border-radius: var(--radius-13);
    transition: var(--transition-1);

}
.pro{
display: flex;
    gap: 22px;
    flex-wrap: wrap;
}

/* 
.product-card .card-banner img {
    border-radius: 20px;
} */

form th{
    font-size: 18px;
}
    </style>
</head>
<body id="top">
    <!-- header -->
    <header class="header" data-header>
        <div class="container">
            <a href="index1.php" class="logo">
                <figure class="developer-avatar">
                    <img src="images/profile.png" alt="developer" width="65px" height="65" loading="lazy">
                </figure>
                <span class="span" style="margin-left: 5px;">FLOX </span>
            </a>
            <nav class="navbar" data-navbar>
                <ul class="navbar-list">
                    <li>
                        <a href="index1.php" class="navbar-link active" datd-nav-link>Home</a>
                    </li>
                    <li>
                        <a href="index1.php" class="navbar-link" data-nav-link>About</a>
                    </li>
                    <li>
                        <a href="index1.php" class="navbar-link" data-nav-link>Category</a>
                    </li>
                    
                    <li>
                        <a href="index1.php" class="navbar-link" data-nav-link>Products</a>
                    </li>
                    <li>
                        <a href="index1.php" class="navbar-link" data-nav-link>Contact</a>
                    </li>
                </ul>
            </nav>

            <div class="search-bar">
                <form method="post">
                    <input type="text" name="search" id="search" placeholder="Bike,Car,Mobie or Other... ">
                    <input type="submit" value="search" name="btnsearch" id="btnsearch" class="btn btn-secondary1">
                </form>
            </div>
            <form method="post">
                <a href="index1.php" class="btn btn-secondary1"> Back</a>
            </form>
        </div>
    </header>

    <!-- user data -->
    <?php
        
    //     $name=$mobile=$email="";
    //     $nameerror=$mobileerror=$emailerror="";

    // if(isset($_POST['submit']))
    // {
    //     #name validation
    //     if(empty(trim($_POST['txtname'])))
    //     {
    //         $nameerror="Please Enter the Name..";
    //     }
    //     else
    //     {
    //         $name=trim($_POST['txtname']);
    //     }

    //     #mobile number validation
    //     if(empty(trim($_POST['txtmobile'])))
    //     {
    //         $mobileerror="Please Enter the Mobile Number..";
    //     }
    //     elseif(!preg_match('/^[0-9]{10}$/',trim($_POST['txtmobile'])))
    //     {
    //         $mobileerror="Please Enter Mobile Number in Proper Format..";
    //     }
    //     else
    //     {
    //         $mobile=trim($_POST['txtmobile']);
    //     }

    //     #Email validation
    //     if(empty(trim($_POST['txtemail'])))
    //     {
    //         $emailerror="Please Enter the E-mail Id..";
    //     }
    //     elseif(preg_match('/^[a-zA-z]+[@gmail.com]$/',trim($_POST['txtemail'])))
    //     {
    //         $emailerror="Please Enter E-mail in Proper Format..";
    //     }
    //     else
    //     {
    //         $email=trim($_POST['txtemail']);
    //     }

    //     $id=$_SESSION['id'];

    //     //insert in table
    //     if(empty($nameerror) && empty($mobileerror) && empty($emailerror)  )
    //     {
    //         $query = "update login set name='$name',mobile='$mobile',email='$email' where id='$id'";
    //         $data = mysqli_query($cn,$query);
    //         if($data)
    //         {
    //             echo "<script> alert('register successfully...');";
    //             header("Location:login.php");
    //         }
    //         else
    //         {
    //             echo "<script> alert('something wrong...');";
    //         }

    //     }
    // }
        
    ?>
    <section class="userdata bg-dark has-after" data-section>
        <div class="container">
            <div class="usercontent">
                <form method="post">
                    <table class="table table-striped">
                        <?php 
                            // $id=$_SESSION['id'];
                            // $query="select * from  login where id='$id'";
                            // $data=mysqli_query($cn,$query);
                            // while($rs=mysqli_fetch_assoc($data))
                            // {

                                $name1=$_SESSION['user'];
                                $mobile1=$_SESSION['mobile'];
                                $email1=$_SESSION['email'];

                                ?>
                                <tr>
                                    <th><label for="txtname">Name</label></th>
                                    <td><input type="text" name="txtname" class="input" id="txtname" value="<?php echo $name1; ?>"></td>
                                    <td><span style="color:red"><?php  //echo $nameerror ; ?> </span></td>
                                </tr>

                                <tr>
                                    <th><label for="txtmobile">Mobile Number</label></th>
                                    <td><input type="number" name="txtmobile" class="input" id="txtmobile" value="<?php echo $mobile1; ?>"></td>
                                    <td><span style="color:red"><?php  //echo $mobileerror ; ?> </span></td>
                                </tr>
                                <tr>
                                    <th><label for="txtemail">Email</label></th>
                                    <td><input type="email" name="txtemail" class="input" id="txtemail" value="<?php echo $email1; ?>"></td>
                                    <td><span style="color:red"><?php // echo $emailerror ; ?> </span></td>
                                </tr>
                                <tr>
                                    <!-- <td clospan="2"><input type="submit" value="Edit" id="submit" name="submit" class="btn btn-success"></td> -->
                                </tr>
                                
                                <?php
                            //}
                        ?>
                    </table>
                </form>
            </div>
        </div>
    </section>

    <!-- product -->
    
    <section class="section product has-bg-image" id="product">
        <div class="container">
            <p class="section-subtitle active">Active Product</p>
            <div class="pro">
                <?php
                    $id2=$_SESSION['id'];
                    // echo $id2;
                    $query2="SELECT p.pid, p.userid ,p.name, p.price, p.subcategory, pi.url 
                    FROM product p 
                    LEFT JOIN `product-image` pi ON pi.pid = p.pid 
                    WHERE (p.userid = '$id2') AND (p.status = 'active')
                    GROUP BY p.pid";
                            $data2=mysqli_query($cn,$query2);
                            while($request=mysqli_fetch_assoc($data2))
                            {
                                $pid=$request['pid']
                            
                        ?>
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
                                        <a href="delete_product.php?pid=<?php echo $pid;?>" class="btn btn-danger">Sold Out</a>
                                    </div>
                                </div>
                            </div>
                    <?php
                    }
                
            ?>
            </div>
        </div>
        
    </section>
    
    <section class="section product bg-dark has-bg-image" id="product">
        <div class="container">
            <p class="section-subtitle1 dismiss">Dismiss Product</p>
            <div class="pro">
                <?php
                    $id2=$_SESSION['id'];
                    $query2="SELECT p.pid, p.name, p.price, p.subcategory, 
                                    (SELECT pi.url FROM `product-image` pi WHERE pi.pid = p.pid LIMIT 1) AS url 
                                    FROM product p WHERE p.status = 'dismiss' AND p.userid=$id2";
                            $data2=mysqli_query($cn,$query2);
                            while($request=mysqli_fetch_assoc($data2))
                            {
                                $pid=$request['pid']
                            
                        ?>
                            
                            <div class="product-card">
                                <figure class="card-banner img-hoder" style="height:240px ; --width:240px">
                                    <img src="./product/<?php echo $request['url']; ?>" alt="products" class="img-cover" height="240px" width="240px" loading="lazy">
                                </figure>
                                <div class="card-content">
                                    <div class="title-wrapper">
                                        <h3 class="h3 card-title">
                                            Price :<?php echo $request['price']; ?>
                                        </h3><br>
                                        <p class="card-text" style="color:white">
                                        <?php echo $request['subcategory']; ?><br>
                                        <?php echo $request['name']; ?>

                                        </p>

                                        <a href="delete_product.php?pid=<?php echo $pid;?>" class="btn btn-danger">Sold Out</a>
                                    </div>
                                </div>
                            </div>
                        
                    <?php
                    }
                
            ?>
            </div>
        </div>
        
    </section>
    
</body>
</html>