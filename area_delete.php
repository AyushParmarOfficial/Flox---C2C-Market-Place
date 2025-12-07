<?php 
    include "connection.php";
?>

<?php 
    $delete='delete from area where aid='.$_GET["aid"];
    if(mysqli_query($cn,$delete))
    {
        header("Location:area.php");
        exit();
    }
    else
    {
        echo "Some thinng Wrong";
    }
?>