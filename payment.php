<?php
    include "connection.php";
    session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Payment Form</title>
    <link rel="stylesheet" href="payment.css">
    <link rel="preconnect" href="https://fonts.gstatic.com">
<link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <h1>Confirm Your Payment</h1>
        <?php
                $pid=$_GET['pid'];
                $userid=$_SESSION['id'];
                $price=$_GET['price'];
                $qty=$_GET['qty'];
                $upi="UPI";
                if(isset($_POST['pay']))
                {
                    $query="insert into package_buy values('','$pid','$userid','$price','$qty','$upi')";
                    $data=mysqli_query($cn,$query);
                    if($data)
                    {
                        header("Location:sell.php");
                    }
                }
            ?>
       
        <div class="first-row">
            
                <div class="owner">
                    <h3> Payable Amount</h3>
                    <div class="input-field">
                        <input type="text" id="txtupi" name="txtupi" value="<?php echo $price ;?>">
                    </div>
                </div>
                <form method="post">
                <input type="submit" value="Pay" id="pay" name="pay" class="pay">
            </form>

            
                
        </div>
    
        <div class="cards">
            <img src="images/mc.png" alt="">
            <img src="images/vi.png" alt="">
            <img src="images/pp.png" alt="">
        </div>

        <div class="qr">
            <img src="images/qr2.jpg" alt="" height="220px" width="210px">
        </div>
   
        <!-- <a href="">Confirm</a> -->
    </div>
</body>
</html>