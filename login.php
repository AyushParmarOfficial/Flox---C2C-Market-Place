<?php
    include "connection.php";
    session_start();
    $_SESSION['id'] = "";
    $_SESSION['user'] = "";
    $_SESSION['mobile'] = "";
    $_SESSION['email'] = "";
?>  
<?php 
    $user=$password ="";
    $usererror=$passworderror="";

    if(isset($_POST['btninsert']))
    {
        #name validation
        if(empty(trim($_POST['txtuser'])))
        {
            $usererror="Please Enter the Name..";
        }
        else
        {
            $user=trim($_POST['txtuser']);
        }
        
        #password validation
        if(empty(trim($_POST['txtpassword'])))
        {
            $passworderror="Please Enter the password..";
        }
        elseif(strlen(trim($_POST['txtpassword']))!=6)
        {
            $passworderror="Password should be 6 charcter..";
        }
        else
        {
            $password=trim($_POST['txtpassword']);
            $hasepassword = $password . "@#$%!" ;
        }

        if(empty($usererror) && empty($passworderror))
        {
            $query="select * from admin where password = '$hasepassword' and (name = '$user' or mobile = '$user' or email = '$user')";
            $data=mysqli_query($cn,$query);
            $count=mysqli_num_rows($data);

            if($count == 1)
            {
                while($rs=mysqli_fetch_assoc($data))
                {
                    $_SESSION['id'] = $rs['id'];
                    $_SESSION['user'] = $rs['name'];
                    $_SESSION['mobile']= $rs['mobile'];
                    $_SESSION['email'] = $rs['email'];
                    // $id=$_SESSION['id'];
                    // echo $id ;          
                    header("Location:index1.php");      
                }
            }
            else
            {
                 echo "<script> alert('invalid password or username...');</script>";
            }
        }
    }
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>client Login</title>
    <link rel="stylesheet" href="login.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    
    
</head>
<body >
    <div class="wrapper">
       
            <div class="inner">
                <div class="image-holder" >
                    <img src="./images/login.jpg" alt="image" class="image">
                </div>
                <form method="post" id="loginForm" >
                    <div class="personal_details">
                        <span class="title">Login Your Self </span>
                        <div class="input-field">
                            <label for="txtuser">Username</label>
                            <input type="text" class="input" name="txtuser" id="txtuser" placeholder="Name , Mobile Number or E-mail"/>
                            <span style="color:red"><?php  echo $usererror ; ?> </span>
                        </div>
                        <div class="input-field">
                            <label for="txtpass">Password</label>
                            <input type="password" class="input" name="txtpassword" id="txtpassword"/>
                            <span style="color:red"><?php echo $passworderror ; ?> </span>
                        </div>
                        <div class="btn-send">
                            <input type="submit" class="btn btn-success" name="btninsert" id="submit" value="Submit"/>
                        </div>
                    </div>

                    <div class="signin">
                        <span style="color:black ">Don't have an account? <a href="registration1.php">Register here</a></span>
                     </div>
                </form>
            </div>
    </div>

</body>
</html>
