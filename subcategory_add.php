<?php
    include "connection.php";
    // sesstion maintain ---- start
    session_start();

    // Fetch existing category names
    $existingNames = [];
    $cid = $_POST['txtcategory'] ?? null; 
    if ($cid) {
        $query3 = "SELECT subname FROM subcategory WHERE cid='$cid'";
        $data3 = mysqli_query($cn, $query3);
        while ($rs = mysqli_fetch_assoc($data3)) {
            $existingNames[] = $rs['subname']; // Ensure correct column name
        }
    }

    // Fetch active categories
    $existcategory = [];
    $query3 = "SELECT cid, name FROM category WHERE status='active'"; 
    $data3 = mysqli_query($cn, $query3);
    while ($rs = mysqli_fetch_assoc($data3)) {
        $existcategory[] = [
            'id' => (int)$rs['cid'],
            'name' => $rs['name']
        ];
    }
    $jsonData = json_encode($existcategory);
    
    // Fetch existing category names
    $existingNames1 = [];
    $query4 = "SELECT name FROM category";
    $data4 = mysqli_query($cn, $query4);
    while ($rs = mysqli_fetch_assoc($data4)) {
    $existingNames1[] = $rs['name'];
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
    <title>Admin Page</title>
    <script src="jquery/jquery-3.7.1.min.js"></script>

   
    <script>
        $(document).ready(function(){
            var existingNames = <?php echo json_encode($existingNames); ?>; 
            var data = <?php echo $jsonData; ?>; 

            $.each(data, function(index, category) {
                $('#txtcategory').append($('<option></option>').attr('value', category.id).text(category.name));
            });

            $('#txtname').change(function (e) { 
                e.preventDefault();
                var name = $('#txtname').val();
                if (existingNames.includes(name)) {
                    $('#txtname').css('border', '2px solid red');
                    $('#error').text('already exist');
                } else {
                    $('#txtname').css('border', ''); 
                    $("#error").text(" ");
                }
            });
        });
    </script>
</head>
<body>
    <header class="header">
        <a href="">Admin Dashboard</a>

        <div class="logout">
        <form method="post">
            <input type="submit" class="btn btn-secondary" name="back"  value="Back"/>
            <input type="submit" class="btn btn-secondary" name="dashboard"  value="Dashboard"/>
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
        header("Location:subcategory.php");
        }
        if(isset($_POST['dashboard']))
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

        <h1>Sub Category</h1>
        <div class="viewdata">
            <?php
                $name=$category="";
                $nameerror=$categoryerror="";
                $uploaderror="";
                if(isset($_POST['btnadd']))
                {   
                    //category validation
                    if(!$_POST['txtcategory'])
                    {
                        $categoryerror="Please Select Category";
                    }
                    else
                    {
                        $category=$_POST['txtcategory'];
                    }
                    $query4 = "SELECT subname FROM subcategory where cid='$category' ";
                    $data4 = mysqli_query($cn, $query4);
                    while ($rs = mysqli_fetch_assoc($data4)) 
                    {
                        #name validation
                        if(empty(trim($_POST['txtname'])))
                        {
                            $nameerror="Please Enter the Name..";
                        }
                        elseif(trim($_POST['txtname'])==$rs['subname'])
                        {
                            $nameerror="already exist";
                        }
                        else
                        {
                            $name=trim($_POST['txtname']);
                        }
                    }
                   

                    //category validation
                    if(!$_POST['txtcategory'])
                    {
                        $categoryerror="Please Select Category";
                    }
                    else
                    {
                        $category=$_POST['txtcategory'];
                    }
                    $status="active";
                    if(empty($nameerror) && empty($categoryerror))
                    {
                        $insert="insert into subcategory values('','$category','$name','$status')";
                        if(mysqli_query($cn,$insert))
                        {
                           echo "<script> window.location.href='subcategory.php'; </script>";
                        }   
                    }

                }
            ?>
            <form  method="post" enctype="multipart/form-data">
            <table class="table table-striped">
                <tr>
                    <td><label>Category</label></td>
                    <td>
                    <select name="txtcategory" id="txtcategory" id="txtcategory" class="categorydropbox" required>
                        <option value="" disabled selected> ~ Select Category ~ </option>
                    </select>
                    </td>
                </tr>
                <tr>
                    <td><lable>Sub Category Name</lable></td>
                    <td>
                        <input type="text" name="txtname" id="txtname" />
                    </td>
                    <td>
                        <div id="error" style="color:red"></div>
                        <span style="color:red"><?php echo $nameerror ;?></span>
                    </td>
                </tr>
                <tr>
                    <td colspan="2">
                        <input type="submit" name="btnadd" class="btn btn-success" value="Insert Category"/>
                    </td>
                </tr>
            </form>
        </div>
        
    </div>

</body>
</html>