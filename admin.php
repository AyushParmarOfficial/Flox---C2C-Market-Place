<?php
include "connection.php";
session_start();
if (empty($_SESSION['id1'])) {
    header("Location:login1.php");
}

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin2.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <style>
       
    </style>
    <title>Admin Page</title>
</head>

<body>
    <header class="header">
        <a href="">Admin Dashboard</a>

        <div class="logout">
            <form method="post">
                <?php
                if (empty($_SESSION['id1'])) {
                    echo " <input type='submit' class='btn btn-secondary' name='login'  value='Log In'/>";
                } else {
                    echo "  <input type='submit' class='btn btn-secondary' name='logout'  value='Log Out'/> ";
                }
                ?>
            </form>
            <?php
            if (isset($_POST['logout'])) {
                $_SESSION['id1'] = '';
                header("Location:login1.php");
            }
            if (isset($_POST['login'])) {
                $_SESSION['id1'] = '';
                header("Location:login1.php");
            }
            ?>
        </div>

    </header>

    <aside>

        <nav class="mt-4">
            <ul class="nav nav-pills nav-sidebar flex-column text-sm nav-compact nav-flat nav-child-indent nav-collapse-hide-child"
                data-widget="treeview" role="menu" data-accordion="false">
                <li class="nav-header">User</li>

                <li class="nav-item dropdown">
                    <a href="admin.php " class="nav-link nav-home">
                        <i class="nav-icon fas fa-tachometer-alt"></i>Dashboard
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a href="all_customer.php">
                        <i class="fas fa-users"></i> All Customers
                    </a>
                </li>

                <li class="nav-item dropdown">
                    <a href="user_interst.php">
                    <i class="fa-solid fa-user-plus"></i> User Interest
                    </a>
                </li>
                                
                <li class="nav-header">Package</li>
                <li class="nav-item dropdown">
                    <a href="all_package.php">
                    <i class="fa-solid fa-box-open"></i> All Package
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a href="package_buyer.php">
                    <i class="fa-solid fa-bag-shopping"></i>Package Buyer
                    </a>
                </li>

                <li class="nav-header">Product</li>

                <li class="nav-item dropdown">
                    <a href="all_product.php">
                        <i class="fas fa-box"></i> All Products
                    </a>
                </li>
                <!-- <li class="nav-item dropdown">
                    <a href="pending_product.php">
                        <i class="fas fa-clock"></i> Pending Products
                    </a>
                </li> -->
                <li class="nav-item dropdown">
                    <a href="active_product.php">
                        <i class="fas fa-check-circle"></i> Active Products
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a href="dismiss_product.php">
                        <i class="fas fa-times-circle"></i> Dismiss Products
                    </a>
                </li>
                <li class="nav-header">Other</li>
                <li class="nav-item dropdown">
                    <a href="category.php">
                        <i class="fas fa-list-alt"></i> Category
                    </a>
                </li>
                <li class="nav-item dropdown">
                    <a href="subcategory.php">
                    <i class="fa-solid fa-layer-group"></i> Sub Category
                    </a>
                </li>

                <!-- <li class="nav-item dropdown">
                    <a href="area.php">
                        <i class="fas fa-map-marker-alt"></i> Area
                    </a>
                </li> -->


            </ul>
        </nav>
        <!-- /.sidebar-menu -->

    </aside>
    <?php
    // category count
    $query = "select * from category";
    $data = mysqli_query($cn, $query);
    $category = mysqli_num_rows($data);

    // pending request count
    // $query1 = "select * from product where status='pending'";
    // $data1 = mysqli_query($cn, $query1);
    // $pending_product = mysqli_num_rows($data1);

    // active product count
    $query2 = "select * from product where status='active'";
    $data2 = mysqli_query($cn, $query2);
    $active_product = mysqli_num_rows($data2);

    // customer count
    $query3 = "select * from login ";
    $data3 = mysqli_query($cn, $query3);
    $all_customer = mysqli_num_rows($data3);

    // // area count
    // $query4 = "select * from area ";
    // $data4 = mysqli_query($cn, $query4);
    // $area = mysqli_num_rows($data4);

    // all products count
    $query5 = "select * from product";
    $data5 = mysqli_query($cn, $query5);
    $product = mysqli_num_rows($data5);

    // dismiss product
    $query6 = "select * from product where status='dismiss'";
    $data6 = mysqli_query($cn, $query6);
    $dimiss_product = mysqli_num_rows($data6);

    // category count
    $query7 = "select * from category";
    $data7 = mysqli_query($cn, $query7);
    $subcategory = mysqli_num_rows($data7);


    //user interst
    $query8 = "SELECT MIN(mid) AS mid, userid, msg, rid, pid
                FROM send
                GROUP BY pid";
    $data8=mysqli_query($cn,$query8);
    $user_interest=mysqli_num_rows($data8);

    //package count
    $query9="select * from package";
    $data9=mysqli_query($cn,$query9);
    $package=mysqli_num_rows($data9);

    // package buy count
    $query10="select * from package_buy";
    $data10=mysqli_query($cn,$query10);
    $package_buy=mysqli_num_rows($data10);


    ?>

    <div class="content">
        
        <h1 class="heading">Dashboard</h1>
        <div class="viewdata dashboard  ">
            
            <div class="box">
            <i class="fa-solid fa-layer-group"></i>
                <a href="category.php">
                    <h2><?php echo $category; ?></h2>
                    <p>Total Category</p>
                </a>
            </div>
            <div class="box">
                <i class="fas fa-users"></i>
                <a href="subcategory.php">
                    <h2><?php echo $subcategory; ?></h2>
                    <p>Total Sub Category</p>
                </a>
            </div>
            <div class="box">
                <i class="fa-solid fa-user-plus"></i> 
                <a href="user_interst.php">
                    <h2><?php echo $user_interest; ?></h2>
                    <p>User Interest</p>
                </a>
            </div>
            <!-- <div class="box">
                <i class="fas fa-map-marker-alt"></i>
                <a href="area.php">
                    <h2><?php //echo $area; ?></h2>
                    <p>Total Area</p>
                </a>
            </div> -->
            <!-- <div class="box">
                <i class="fas fa-clock"></i>
                <a href="pending_product.php">
                    <h2><?php //    echo $pending_product; ?></h2>
                    <p>Pending Product Request</p>
                </a>
            </div> -->
            <div class="box">
                <i class="fas fa-check-circle"></i>
                <a href="active_product.php">
                    <h2><?php echo $active_product; ?></h2>
                    <p>Active Product</p>
                </a>
            </div>
            <div class="box">
                <i class="fas fa-times-circle"></i>
                <a href="dismiss_product.php">
                    <h2><?php echo $dimiss_product; ?></h2>
                    <p> Dismiss Product</p>
                </a>
            </div>
            <div class="box">
                <i class="fas fa-box"></i>
                <a href="all_product.php">
                    <h2><?php echo $product; ?></h2>
                    <p> Total Number of Product</p>
                </a>
            </div>
            <div class="box">
                <i class="fas fa-users"></i>
                <a href="all_customer.php">
                    <h2><?php echo $all_customer; ?></h2>
                    <p>Total Number of Customer</p>
                </a>
            </div>
            <div class="box">
                <i class="fa-solid fa-box-open"></i>
                <a href="all_package.php">
                    <h2><?php echo $package; ?></h2>
                    <p>Total Package</p>
                </a>
            </div>
            <div class="box">
                <i class="fa-solid fa-bag-shopping"></i>
                <a href="package_buyer.php">
                    <h2><?php echo $package_buy; ?></h2>
                    <p>Total Package Buyer</p>
                </a>
            </div>
        </div>

    </div>

</body>

</html>