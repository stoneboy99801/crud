<?php include "conn.php";
$ids = $_GET['id'];
$select = "SELECT * FROM `product_info` WHERE id = $ids";
$Query = mysqli_query($conn,$select);
$SQL = mysqli_fetch_assoc($Query);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <form action="updatequery.php" method="post" enctype="multipart/form-data">
            <input type="hidden" name="id" value="<?php echo $SQL['id']; ?>">
<div class="col_1">
    <label for="name">Product Name</label>
    <input type="text" id="name" name="name" value="<?php echo $SQL['Product_name']; ?>" placeholder="Product Name">
</div>
<div class="col_2">
    <label for="price">Product Price</label>
    <input type="text" id="price" name="price" value="<?php echo $SQL['Product_price']; ?>" placeholder="Product Price">
</div>
<div class="col_3">
    <label for="disprice">Discount Price</label>
    <input type="text" id="disprice" name="disprice" value="<?php echo $SQL['Discount_price']; ?>" placeholder="Discount Price">
</div>
<div class="col_4">
    <label for="img">Product Img</label>
    <input type="file" id="img" name="img" placeholder="Product Img">
</div>
<div class="btn_col">
    <button type="submit" name="btn">Submit</button>
    <button ><a href="show.php">Check form</a></button>
</div>


        </form>
    </div>
</body>
</html>
<?php ?>