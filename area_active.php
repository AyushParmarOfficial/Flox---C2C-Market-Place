<?php 
    include "connection.php";
?>

<?php 
    $index = $_GET['index'];
    if($index==1)
    {
        $deactive="update area set status = 'dective' where aid=".$_GET["aid"];
        if(mysqli_query($cn,$deactive))
        {
            header("Location:area.php");
            exit();
        }
        else
        {
            echo "Some thinng Wrong";
        }
    }
    elseif($index==2)
    {
        $active="update area set status = 'active' where aid=".$_GET["aid"];
        if(mysqli_query($cn,$active))
        {
            header("Location:area.php");
            exit();
        }
        else
        {
            echo "Some thinng Wrong";
        }
    }
    
?>