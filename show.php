<?php include "conn.php"?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Document</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/7.0.1/css/all.min.css" integrity="sha512-2SwdPD6INVrV/lHTZbO2nodKhrnDdJK9/kg2XD1r9uGqPo1cUbujc+IYdlYdEErWNu69gVcYgdxlmVmzTWnetw==" crossorigin="anonymous" referrerpolicy="no-referrer" />
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-sRIl4kxILFvY47J16cr9ZwB07vP4J8+LH7qKQnuqkuIAvNWLzeN8tE5YBujZqJLB" crossorigin="anonymous">
</head>
<body>
<table class="table">
  <thead>
    <tr>
      <th scope="col">Id</th>
      <th scope="col">Product_name</th>
      <th scope="col">Product_price</th>
      <th scope="col">Discount_price</th>
      <th scope="col">Product_img</th>
      <th scope="col">Update</th>
      <th scope="col">Delete</th>
    </tr>
  </thead>
  <tbody>
   <?php 
$select = "SELECT * FROM `product_info`";
$SQL = mysqli_query($conn,$select);
while ($fatch = mysqli_fetch_assoc($SQL)) {?>
     <tr>
      <td scope="row"><?php echo $fatch['id']; ?></td>
      <td scope="col"><?php echo $fatch['Product_name']; ?></td>
      <td scope="col"><?php echo $fatch['Product_price']; ?></td>
      <td scope="col"><?php echo $fatch['Discount_price']; ?></td>
      <td scope="col"><img style="width: 1in;height:1in;" src="<?php echo $fatch['Product_img']; ?>" alt=""></td>
      <td scope="col"><a href="update.php?id=<?php echo $fatch['id']; ?>"><i title="Update" class="fa-solid fa-marker"></i></a></td>
      <td scope="col"><a href="delete.php?id=<?php echo $fatch['id']; ?>"><i title="Delete" class="fa-solid fa-trash"></a></td>
    </tr>




<?php }

?>
  </tbody>
</table>



 <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/js/bootstrap.bundle.min.js" integrity="sha384-FKyoEForCGlyvwx9Hj09JcYn3nv7wiPVlz7YYwJrWVcXK/BmnVDxM+D2scQbITxI" crossorigin="anonymous"></script>  
</body>
</html>
<?php ?>