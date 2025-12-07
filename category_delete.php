<?php 
    include "connection.php";
?>

<?php 
    $delete='delete from category where cid='.$_GET["cid"];
    if(mysqli_query($cn,$delete))
    {
        header("Location:category.php");
        exit();
    }
    else
    {
        echo "Some thinng Wrong";
    }
?>