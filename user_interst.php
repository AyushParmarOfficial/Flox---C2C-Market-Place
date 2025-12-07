<?php
    include "connection.php";
    // sesstion maintain ---- start
    session_start();
   
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="admin2.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <title>Admin Page</title>
</head>
<body>
    <header class="header">
        <a href="">Admin Dashboard</a>

        <div class="logout">
        <form method="post">
            <input type="submit" class="btn btn-secondary" name="back"  value="Back"/>
            <?php
                if(empty($_SESSION['id1']))
                {
                    echo " <input type='submit' class='btn btn-secondary' name='login'  value='Log In'/>";
                }
                else
                {
                    echo "  <input type='submit' class='btn btn-secondary' name='logout'  value='Log Out'/> ";
                }
            ?>
        </form>
        <?php
        if(isset($_POST['logout']))
        {
        $_SESSION['id1']='';
        header("Location:login1.php");
        }
        if(isset($_POST['login']))
        {
        $_SESSION['id1']='';
        header("Location:login1.php");
        }
        if(isset($_POST['back']))
        {
        header("Location:admin.php");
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

    <div class="content">

        <h1>User Interest</h1>
        <div class="viewdata">
        <?php 
            $query="SELECT MIN(mid) AS mid, userid, msg, rid, pid
                    FROM send
                    GROUP BY pid";
            $data=mysqli_query($cn,$query);
            $count=mysqli_num_rows($data);
            if($count!=0)
            {
        ?>
        <form method="post" >
            <table class="table table-striped">
                <tr>
                    <th>Meessage Id</th>
                    <th>Sender Name</th>
                    <th>Recevier Name</th>
                    <th>Product Name</th>
                </tr>
                <?php
                while($request=mysqli_fetch_assoc($data))
                {
                    echo "<tr>
                    <td>".$request['mid']."</td>";
                    $userid=$request['userid'];
                    $rid=$request['rid'];
                    $query1="select * from login";
                    $data1=mysqli_query($cn,$query1);
                    {
                        while($rs=mysqli_fetch_assoc($data1))
                        {
                            if($rs['id']==$userid)
                            {
                                echo "<td>".$rs['name']."</td>";
                            }
                            if($rs['id']==$rid)
                            {
                                echo "<td>".$rs['name']."</td>";
                            }
                        }
                    }
                    $pname=$request['pid'];
                    $query2="select * from product";
                    $data2=mysqli_query($cn,$query2);
                    {
                        while($rs=mysqli_fetch_assoc($data2))
                        {
                            if($rs['pid']==$pname)
                            {
                                echo "<td>".$rs['name']."</td>";
                            }
                            
                        }
                    }      
                }
            }
            else
                    {
                        echo "<h3>No Customer Availble </h3>";
                    }
                    ?>
            </table>
            </form>
            <?php
                if(isset($_POST['add']))
                {
                    header("Location:area_add.php");
                }
            ?>
        </div>
        
    </div>

</body>
</html>