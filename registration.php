<?php
    include "connection.php";
    session_start();
?>

<?php 
    $name=$mobile=$email=$password=$confirmpassword=$area="";
    $nameerror=$mobileerror=$emailerror=$passworderror=$confirmpassworderror=$areaerror="";

    if(isset($_POST['btninsert']))
    {
        #name validation
        if(empty(trim($_POST['txtname'])))
        {
            $nameerror="Please Enter the Name..";
        }
        else
        {
            $name=trim($_POST['txtname']);
        }

        // #area validation
        // if(empty(isset($_POST['txtarea'])))
        // {
        //     $areaerror="Please select the area ..";
        // }
        // else
        // {
        //     $area=trim($_POST['txtarea']);
        // }

        #mobile number validation
        if(empty(trim($_POST['txtmobile'])))
        {
            $mobileerror="Please Enter the Mobile Number..";
        }
        elseif(!preg_match('/^[0-9]{10}$/',trim($_POST['txtmobile'])))
        {
            $mobileerror="Please Enter Mobile Number in Proper Format..";
        }
        else
        {
            $mobile=trim($_POST['txtmobile']);
        }
        $query1="select * from login ";
        $data1=mysqli_query($cn,$query1);
        if(mysqli_num_rows($data1)!=0)
        {
            while($rs=mysqli_fetch_assoc($data1))
            {
                if($mobile==$rs['mobile'])
                {
                    $mobileerror="mobile Number is alredy exiest..";
                }
            }
        }
        #Email validation
        if(empty(trim($_POST['txtemail'])))
        {
            $emailerror="Please Enter the E-mail Id..";
        }
        elseif(preg_match('/^[a-zA-z]+[@gmail.com]$/',trim($_POST['txtemail'])))
        {
            $emailerror="Please Enter E-mail in Proper Format..";
        }
        else
        {
            $email=trim($_POST['txtemail']);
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

        #confirm password validation
        if(empty(trim($_POST['txtconfirm'])))
        {
            $confirmpassworderror="Please Enter the confirm password..";
        }
        elseif(strlen(trim($_POST['txtconfirm']))!=6)
        {
            $confirmpassworderror="Password should be 6 charcter..";
        }
        else
        {
            $confirmpassword=trim($_POST['txtconfirm']);
        }

        # password or confirm password match or not...
        if ($password !== $confirmpassword) {
            $confirmpassworderror="Passwords do not match.";
        } 

        //insert in table
        if(empty($nameerror) && empty($mobileerror) && empty($emailerror) && empty($passworderror) && empty($confirmpassworderror) )
        {
            $query = "insert into login values('','$name','$mobile','$email','$hasepassword')";
            $data = mysqli_query($cn,$query);
            if($data)
            {
                echo "<script> alert('register successfully...');";
                header("Location:login2.php");
            }
            else
            {
                echo "<script> alert('something wrong...');";
            }

        }
    }
    
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Registration</title>
    <link rel="stylesheet" href="registration.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
    
    
</head>
<body >
    <div class="wrapper">
       
            <div class="inner">
                <div class="image-holder" >
                    <img src="./images/registration.jpg" alt="image" class="image">
                </div>
                <form method="post" id="registrationForm" >
                    <div class="personal_details">
                        <span class="title">Register Your Self </span>
                        <div class="input-field">
                            <label for="txtname">Name</label>
                            <input type="text" class="input" name="txtname" id="txtname" />
                            <span style="color:red"><?php  echo $nameerror ; ?> </span>
                        </div>
                        <!-- <div class="input-field">
                            <label for="txtarea">Area</label>
                            <select name="txtarea" id="txtarea" class="input">
                                <option value="" disabled selected >~~ Select Area ~~ </option>
                                <option value="Amroli">Amroli</option>
                                <option value="Katargam">Katargam</option>
                                <option value="Dabholi">Dabholi</option>
                            </select>
                            <span style="color:red"><?php  //echo $areaerror ; ?> </span>
                        </div> -->
                        <div class="input-field">
                            <label for="txtmobile">Mobile Number</label>
                            <input type="tel" class="input" name="txtmobile" id="txtmobile" />
                            <span style="color:red"><?php  echo $mobileerror ; ?> </span>
                        </div>
                        <div class="input-field">
                            <label for="txtemail">E-mail</label>
                            <input type="email" class="input" name="txtemail" id="txtemail"/>
                            <span style="color:red"><?php  echo $emailerror ; ?> </span>
                        </div>
                        <div class="input-field">
                            <label for="txtpass">Password</label>
                            <input type="password" class="input" name="txtpassword" id="txtpassword"/>
                            <span style="color:red"><?php echo $passworderror ; ?> </span>
                        </div>
                        <div class="input-field">
                            <label for="txtconfirm">confirm password</label>
                            <input type="password" class="input" name="txtconfirm" id="txtconfirm"/>
                            <span style="color:red"><?php echo $confirmpassworderror;?> </span>
                        </div>
                        <div class="btn-send">
                            <input type="submit" class="btn btn-danger" name="btninsert" id="submit" value="Submit"/>
                        </div>
                    </div>

                    <div class="signin">
                        <span style="color:black ">Already have an account? <a href="login2.php">Login here</a></span>
                     </div>
                </form>
                

               
            </div>
    </div>

    <script src="registration.js"></script>

</body>
</html>
