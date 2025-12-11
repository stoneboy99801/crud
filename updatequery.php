<?php include "conn.php";
if (isset($_POST['btn'])) {
$id = $_POST['id'];    
$prc_name = mysqli_real_escape_string($conn,$_POST['name']);
$prc_price = mysqli_real_escape_string($conn,$_POST['price']);
$dis_price = mysqli_real_escape_string($conn,$_POST['disprice']);
$folder = "uploads/";
$filename = basename($_FILES['img']['name']);
$img = $folder.$filename;
$fileType = strtolower(pathinfo($img, PATHINFO_EXTENSION));
$allowedTypes = ['jpg','jpeg','png','gif'];
  if (!in_array($fileType, $allowedTypes)) {
        echo "Invalid image type!";
        exit();
}
$newimg = move_uploaded_file($_FILES['img']['tmp_name'],$img) ;
 
 $insertquery = "UPDATE `product_info` SET `Product_name`='$prc_name',`Product_price`='$prc_price',`Discount_price`='$dis_price',`Product_img`='$newimg' WHERE id =$id";   
$sql = mysqli_query($conn,$insertquery);
        if ($sql) {
            echo "Inserted Successfully";
        } else {
            echo "Insert Failed: " . mysqli_error($conn);
        }

    } else {
        echo "Image upload failed!";
    }

?>