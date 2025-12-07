<?php 
    $hostname="localhost";
    $username="root";
    $password="";
    $dbname="ayush";

    $cn=mysqli_connect($hostname,$username,$password,$dbname);
    if($cn)
    {
        //echo "connection is done....";
    }
    else
    {
        echo " something wrong .....";
    }
?>