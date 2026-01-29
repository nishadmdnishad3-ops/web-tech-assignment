<?php
require_once('../Model/ProductModel.php');

if (!isset($_GET['id'])) {
    header("Location: display.php");
    exit();
}

$product = getProductById($_GET['id']);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Delete Product</title>
</head>
<body>

<form method="post" action="../Controller/ProductController.php">

<fieldset style="width:300px;">
    <legend><b>DELETE PRODUCT</b></legend>

    Name: <?php echo $product['name']; ?><br>
    Buying Price: <?php echo $product['buying_price']; ?><br>
    Selling Price: <?php echo $product['selling_price']; ?><br>
    Displayable: <?php echo $product['display']; ?><br>

    <hr>

    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
    <input type="submit" name="delete" value="Delete">

</fieldset>

</form>

</body>
</html>
