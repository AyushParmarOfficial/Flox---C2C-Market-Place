<?php 
    include "connection.php";
?>

<?php 
    $index = $_GET['index'];
    if($index==1)
    {
        $deactive="update category set status = 'dective' where cid=".$_GET["cid"];
        if(mysqli_query($cn,$deactive))
        {
            header("Location:category.php");
            exit();
        }
        else
        {
            echo "Some thinng Wrong";
        }
    }
    elseif($index==2)
    {
        $active="update category set status = 'active' where cid=".$_GET["cid"];
        if(mysqli_query($cn,$active))
        {
            header("Location:category.php");
            exit();
        }
        else
        {
            echo "Some thinng Wrong";
        }
    }
    
?>