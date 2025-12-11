<?php include "conn.php";
if (isset($_POST['btn'])) {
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
if (move_uploaded_file($_FILES['img']['tmp_name'],$img)) {
 
 $insertquery = "INSERT INTO `product_info`(`Product_name`, `Product_price`, `Discount_price`, `Product_img`) VALUES ('$prc_name','$prc_price','$dis_price','$img')";   
$sql = mysqli_query($conn,$insertquery);
        if ($sql) {
            echo "Inserted Successfully";
        } else {
            echo "Insert Failed: " . mysqli_error($conn);
        }

    } else {
        echo "Image upload failed!";
    }
}
?>