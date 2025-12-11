<?php include "conn.php";

if (!isset($_GET['id'])) {
    die("Error: ID not found!");
}

$id = $_GET['id'];

$deletequery = "DELETE FROM product_info WHERE id = $id";
mysqli_query($conn, $deletequery);

header("Location: show.php");
exit;


?>