<?php include "conn.php"?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
</head>
<body>
    <div class="container">
        <form action="insert.php" method="post" enctype="multipart/form-data">
<div class="col_1">
    <label for="name">Product Name</label>
    <input type="text" id="name" name="name" value="" placeholder="Product Name">
</div>
<div class="col_2">
    <label for="price">Product Price</label>
    <input type="text" id="price" name="price" value="" placeholder="Product Price">
</div>
<div class="col_3">
    <label for="disprice">Discount Price</label>
    <input type="text" id="disprice" name="disprice" value="" placeholder="Discount Price">
</div>
<div class="col_4">
    <label for="img">Product Img</label>
    <input type="file" id="img" name="img" value="" placeholder="Product Img">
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