<?php
include "connection.php";
session_start();

$pid1=$_GET['pid'];

$select="select * from product where pid=$pid1";
$data=mysqli_query($cn,$select);
if($data)
{
    while($rs=mysqli_fetch_assoc($data))
    {
        $pid=$rs['pid'];
        $userid=$rs['userid'];
        $uploaddate=$rs['uploaddate'];
        $category=$rs['category'];
        $subcategory=$rs['subcategory'];
        $name=$rs['name'];
        $price=$rs['price'];
        $discription=$rs['discription'];
        $pdate=$rs['pdate'];
        $month=$rs['month'];
        $insert="insert into `delete` values('','$pid','$userid','$uploaddate','$category','$subcategory','$name','$price','$discription','$pdate','$month')";
        $data1=mysqli_query($cn,$insert);
        if($data1)
        {
            $delete="delete from product where pid=$pid";
            $data2=mysqli_query($cn,$delete);
            if($data2)
            {
                header("Location:my_account.php");
            }
        }
    }
}

?>
