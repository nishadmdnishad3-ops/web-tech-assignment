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
    <title>Edit Product</title>
</head>
<body>

<form method="post" action="../Controller/ProductController.php">

<fieldset style="width:300px;">
    <legend><b>EDIT PRODUCT</b></legend>

    Name<br>
    <input type="text" name="name" value="<?php echo $product['name']; ?>"><br><br>

    Buying Price<br>
    <input type="number" name="buy" value="<?php echo $product['buying_price']; ?>"><br><br>

    Selling Price<br>
    <input type="number" name="sell" value="<?php echo $product['selling_price']; ?>"><br><br>

    <hr>

    <input type="checkbox" name="display"
        <?php if ($product['display'] == "Yes") echo "checked"; ?>>
    Display<br><br>

    <hr>

    <input type="hidden" name="id" value="<?php echo $product['id']; ?>">
    <input type="submit" name="update" value="SAVE">

</fieldset>

</form>

</body>
</html>
