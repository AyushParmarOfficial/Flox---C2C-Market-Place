<?php 
    include "connection.php";
?>

<?php 
    // $update="update product set status ='active' where pid='$_GET[pid]'";
    // if(mysqli_query($cn,$update))
    // {
    //     // header("Location:pending_product.php");
    //     header("Location:all_product.php");
    //     exit();
    // }
    // else
    // {
    //     echo "Some thinng Wrong";
    // }
?>

<?php 
    $index = $_GET['index'];
    if($index==1)
    {
        $deactive="update product set status = 'dective' where pid=".$_GET["pid"];
        if(mysqli_query($cn,$deactive))
        {
            header("Location:all_product.php");
            exit();
        }
        else
        {
            echo "Some thinng Wrong";
        }
    }
    elseif($index==2)
    {
        $active="update product set status = 'active' where pid=".$_GET["pid"];
        if(mysqli_query($cn,$active))
        {
            header("Location:all_product.php");
            exit();
        }
        else
        {
            echo "Some thinng Wrong";
        }
    }
    
?>