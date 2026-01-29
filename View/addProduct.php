<!DOCTYPE html>
<html>
<head>
    <title>Add Product</title>
</head>
<body>

<h3>ADD PRODUCT</h3>

<form method="post" action="../Controller/ProductController.php">
    
    <fieldset style="width:300px;">
    <legend><b>ADD PRODUCT</b></legend>

    Name<br>
    <input type="text" name="name"><br><br>

    Buying Price<br>
    <input type="number" name="buy"><br><br>

    Selling Price<br>
    <input type="number" name="sell"><br><br>

    <input type="checkbox" name="display"> Display<br><br>

    <input type="submit" name="save" value="SAVE">

</form>

</body>
</html>
