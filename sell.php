<?php
    include "connection.php";
    session_start();

    $existcategory = [];
    $query3 = "SELECT cid, name FROM category where status='active'"; 
    $data3 = mysqli_query($cn, $query3);


    while ($rs = mysqli_fetch_assoc($data3)) {
        $existcategory[] = [
            'id' => (int)$rs['cid'],
            'name' => $rs['name']
        ];
    }


    $existsubcategory = [];
    $query4 = "SELECT * FROM subcategory where status='active' "; 
    $data4 = mysqli_query($cn, $query4);

    while ($rs = mysqli_fetch_assoc($data4)) {
        $categoryId = (int)$rs['cid']; 
        $existsubcategory[$categoryId][] = [
            'id' => (int)$rs['id'], 
            'name' => $rs['subname']
        ];
    }
    $data = [
        'categories' => $existcategory,
        'subcategories' => $existsubcategory
    ];

    $jsonData = json_encode($data);



?>

<?php 
    $userid = $uploaddate = $category =$subcategory= $name = $price = $discription = $pdate = $month = $status ="";
    $categoryerror =$subcategoryerror = $nameerror  = $priceerror = $discriptionerror = $pdateerror ="";
    $id=$_SESSION['id'];
    $query1="select * from product where userid = $id";
    $data1= mysqli_query($cn,$query1);
    $count=mysqli_num_rows($data1);
    if($count>=2)
    {
        $buy="select * from package_buy where userid='$id'";
        $buydata=mysqli_query($cn,$buy);
        $buycount=mysqli_num_rows($buydata);
        if($buycount>0)
        {
            $pcount=2;
            while($res=mysqli_fetch_assoc($buydata))
            {
                $pcount=$pcount+$res['qty'];
            }
            if($count>=$pcount)
            {
                header("Location:package.php"); 
            }
        }
        else
        {
            header("Location:package.php"); 
        }
    }    
    if(isset($_POST['btnsubmit']))
    {
        //userid
        $userid = $_SESSION['id'];

        //upload date
        $uploaddate = date('Y-m-d');

        //category validation
        if(empty(isset($_POST['txtcategory'])))
        {
            $categoryerror = " Select valid Category..";
        }
        else
        {
            $category_id = $_POST['txtcategory'];
            $query2="select * from category where cid='$category_id'";
            $data2=mysqli_query($cn,$query2);
            while($request=mysqli_fetch_assoc($data2))
            {
                $category=$request['name'];
            }
        }

        //subcategory validation
        if(empty(isset($_POST['txtsubcategory'])))
        {
            $subcategoryerror=" Enter  Sub Category of Product" ;
        }
        else
        {
            $subcategory= trim($_POST['txtsubcategory']);
        }

        //name validation
        if(empty(trim($_POST['txtname'])))
        {
            $nameerror=" Enter  Product Name" ;
        }
        else
        {
            $name= trim($_POST['txtname']);
        }

        //price validation
        if(empty(trim($_POST['txtprice'])))
        {
            $priceerror= " Enter Price ";
        }
        elseif(trim($_POST['txtprice'])<=0)
        {
            $priceerror= " Enter Proper Price" ;
        }
        else 
        {
            $price= trim($_POST['txtprice']);
        }

        //discription validation
        if(empty(trim($_POST['txtdiscription'])))
        {
            $discriptionerror = " Enter Discription ";
        }
        else
        {
            $discription =trim($_POST['txtdiscription']);
        }

        //pdate validation
        $date = date('Y-m-d');
        if(empty($_POST['txtpdate']))
        {
            $pdateerror="Enter Purchase Date ";
        }
        elseif($_POST['txtpdate']>=$date)
        {
            $pdateerror = "Enter the previous date";
        }
        else
        {
            $pdate = $_POST['txtpdate'];
        }

        //month calculation
        // echo $pdate . "   ".$date;
        $current = new DateTime($date);
        $pdate1 = new DateTime($pdate);
        
        $diff = $current->diff($pdate1);
        $month = ($diff->y * 12) + $diff->m;

        // status pending
        $status = "active";

        if(empty($categoryerror) && empty($subcategoryerror) && empty($nameerror) && empty($priceerror) && empty($discriptionerror) && empty($pdateerror))
        {
            $query = "insert into product values('','$userid','$uploaddate','$category','$subcategory','$name','$price','$discription','$pdate','$month','$status')";
            $data = mysqli_query($cn,$query);

            if($data)
            {
                // echo "<script> alert('Insert sucess...'); </script> ";
                header("Location:upload.php");
            }
            else
            {
                echo "<script> alert('Insert not...'); </script> ";
            }
        }

       
    }
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLOX C2C Market Place</title>
    <link rel="stylesheet" href="sell2.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    <script src="jquery/jquery-3.7.1.min.js"></script>

    <script>
        function setMaxDate() {
            const today = new Date();
            const year = today.getFullYear();
            const month = String(today.getMonth() + 1).padStart(2, '0'); 
            const day = String(today.getDate()).padStart(2, '0');

            const formattedDate = `${year}-${month}-${day}`;

            document.getElementById('txtpdate').setAttribute('max', formattedDate);
        }
        window.onload = setMaxDate; 
        



        $(document).ready(function() {
            var data = <?php echo $jsonData; ?>; 
            $.each(data.categories, function(index, category) {
                $('#txtcategory').append($('<option></option>').attr('value', category.id).text(category.name));
            });

           
            $('#txtcategory').change(function() {
                const selectedCategoryId = $(this).val();
                $('#txtsubcategory').empty().append('<option value="" disabled selected>Select a subcategory</option>');

                if (selectedCategoryId) {

                    $.each(data.subcategories[selectedCategoryId], function(index, subcategory) {
                        $('#txtsubcategory').append($('<option></option>').attr('value', subcategory.name).text(subcategory.name));
                    });
                }
            });
            $('#txtname').on('input', function () { 
            if ($(this).val().trim() === '') {
                $(this).css("border", "2px solid red");
                $("#error").text("Enter the product name");
            } else {
                $(this).css("border", "");
                $("#error").text("");
            }
            });

            $('#txtprice').on('input', function () { 
                if ($(this).val().trim() === '') {
                    $(this).css("border", "2px solid red");
                    $("#error1").text("Enter the price");
                } 
                else if ($(this).val().trim()<=0){
                    $(this).css("border", "2px solid red");
                    $("#error1").text("Invalid Price");
                }
                else {
                    $(this).css("border", "");
                    $("#error1").text("");
                }
            });

            $('#txtdiscription').on('input', function () { 
            if ($(this).val().trim() === '') {
                $(this).css("border", "2px solid red");
                $("#error2").text("Enter the discription");
            } else {
                $(this).css("border", "");
                $("#error2").text("");
            }
            });

        });
    </script>
</head>
</head>
<body>
    <div class="container">
        <div class="inner">
            <div class="header">
                <h1>Upload your Product</h1>
                <p>sell your product with Our Network</p>
            </div>
            <form method="post">
                <div class="input-filed">
                <select name="txtcategory" id="txtcategory" class="categorydropbox">
                    <option value="" disabled selected> ~ Select Category ~ </option>
                </select>
                <span style="color:red"><?php  echo $categoryerror ; ?> </span>
                </div>
                <div class="input-filed">
                    <label for="txtsubcategory">Sub category </label>
                    <select name="txtsubcategory" id="txtsubcategory" class="categorydropbox">
                        <option value="" disabled selected> ~ Select Sub Category ~ </option>
                    </select>
                <span style="color:red"><?php  echo $subcategoryerror ; ?> </span>
                </div>
                <div class="input-filed">
                    <label for="txtname">Product Name </label>
                    <input type="text" id="txtname" name="txtname" />
                    <!-- <span style="color:red"><?php  echo $nameerror ; ?> </span> -->
                    <div id="error" style="color:red"></div>
                </div>
                <div class="input-filed">
                    <label for="txtprice">Price</label>
                    <input type="number" name="txtprice" id="txtprice" />
                    <!-- <span style="color:red"><?php  echo $priceerror ; ?> </span> -->
                    <div id="error1" style="color:red"></div>
                </div>
                <div class="input-filed">
                    <label for="txtdiscription">Discription</label>
                    <textarea type="text" name="txtdiscription" id="txtdiscription" ></textarea>
                    <!-- <span style="color:red"><?php  echo $discriptionerror ; ?> </span> -->
                    <div id="error2" style="color:red"></div>
                </div>
                <div class="input-filed">
                    <label for="txtpdate">purchase Date</label>
                    <input type="date" name="txtpdate" id="txtpdate" max="" />
                    <span style="color:red"><?php  echo $pdateerror ; ?> </span>
                </div>
                <div class="btnsubmit">
                    <input type="submit" value="Upload Image" name="btnsubmit" id="btnsubmit"  class="btn btn-secondary"/>
                </div>
            </form>
        </div>
    </div>
</body>
</html>