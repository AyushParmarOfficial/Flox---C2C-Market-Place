<?php
include "connection.php";
session_start();
$uploaderror = "";


if (isset($_POST['btnupload'])) 
{
    
    if (isset($_FILES['image']) && $_FILES['image']['error'] == 0) 
    {
        $file_name = $_FILES['image']['name'];
        $tempname = $_FILES['image']['tmp_name'];

        // Check if the file is not empty
        if (!empty($file_name)) 
        {
            $folder = 'product/' . $file_name;

            // Get pid from product table 
            $userid = $_SESSION['id'];
            $query = "SELECT * FROM product WHERE userid = '$userid' ORDER BY pid DESC LIMIT 1";
            $data1 = mysqli_query($cn, $query);
            $rs = mysqli_fetch_assoc($data1);
            $pid = $rs['pid'];

            // Insert image URL in product-image 
            $insert = "INSERT INTO `product-image` VALUES ('','$pid','$file_name')";
            $data = mysqli_query($cn, $insert);

            if ($data)
            { 
                if (move_uploaded_file($tempname, $folder)) 
                {
                    // echo "<script> alert('Upload success..'); </script>";
                } 
                else 
                {
                    echo "<script> alert('File not uploaded...'); </script>";
                }
            } 
            else 
            {
                echo "<script> alert('Error in database operation: " . mysqli_error($cn) . "'); </script>";
            }
        } 
        else 
        {
            $uploaderror = "Please select an image to upload.";
        }
    } 
    else 
    {
        $uploaderror = "No file uploaded or there was an upload error.";
    }
}

if (isset($_POST['back'])) {
    header("Location:index1.php");
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FLOX C2C Market Place</title>
    <link rel="stylesheet" href="upload.css">
    <link rel="stylesheet" href="bootstrap/css/bootstrap.min.css">
</head>
<body>
    <div class="wrapper">
        <div class="header">
            <div class="backbtn">
                <form method="post">
                    <button class="btn btn-info" type="submit" name="back" id="back">Go TO Home Page </button>
                </form>
            </div>
        </div>
        <div class="inner">
            <form method="post" enctype="multipart/form-data">
                <div class="upload-image">
                    <label for="image">Browse Image </label>
                    <input type="file" name="image" id="image" />
                </div>
                <div class="btnupload">
                    <input type="submit" value="Upload" id="btnupload" name="btnupload" />
                    <span style="color:red"><?php echo $uploaderror; ?> </span>
                   
                </div>
                <a href="index1.php" class="btn btn-success"> Finish</a>
            </form>
    
            <?php
            // Get pid from product table 
            $userid = $_SESSION['id'];
            $query = "SELECT * FROM product WHERE userid = '$userid' ORDER BY pid DESC LIMIT 1";
            $data1 = mysqli_query($cn, $query);
            $rs = mysqli_fetch_assoc($data1);
            $pid = $rs['pid'];
            $url = mysqli_query($cn, "SELECT * FROM `product-image` WHERE pid ='$pid' ORDER BY imageid DESC");
            while ($row = mysqli_fetch_assoc($url)) {
                ?>
                <img src="product/<?php echo $row['url']; ?>" />
            <?php
            }
            ?>
        </div>
    </div>
</body>
</html>