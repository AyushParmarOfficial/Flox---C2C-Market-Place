<?php 
    include "connection.php";
?>

<?php 
    $index = $_GET['index'];
    if($index==1)
    {
        $deactive="update subcategory set status = 'dective' where id=".$_GET["id"];
        if(mysqli_query($cn,$deactive))
        {
            header("Location:subcategory.php");
            exit();
        }
        else
        {
            echo "Some thinng Wrong";
        }
    }
    elseif($index==2)
    {
        $active="update subcategory set status = 'active' where id=".$_GET["id"];
        if(mysqli_query($cn,$active))
        {
            header("Location:subcategory.php");
            exit();
        }
        else
        {
            echo "Some thinng Wrong";
        }
    }
    
?>