<?php 
    include "connection.php";
?>

<?php 
    $index = $_GET['index'];
    if($index==1)
    {
        $deactive="update package set status = 'dective' where id=".$_GET["id"];
        if(mysqli_query($cn,$deactive))
        {
            header("Location:all_package.php");
            exit();
        }
        else
        {
            echo "Some thinng Wrong";
        }
    }
    elseif($index==2)
    {
        $active="update package set status = 'active' where id=".$_GET["id"];
        if(mysqli_query($cn,$active))
        {
            header("Location:all_package.php");
            exit();
        }
        else
        {
            echo "Some thinng Wrong";
        }
    }
    
?>