<?php
require_once('../Model/ProductModel.php');
$products = getDisplayProducts();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Display Products</title>
</head>
<body>

<fieldset style="width:200px;">
    <legend><b>DISPLAY</b></legend>

    <table border="1" cellpadding="5" cellspacing="0">
        <tr>
            <th>NAME</th>
            <th>PROFIT</th>
            <th></th>
            <th></th>
        </tr>

        <?php while($row = $products->fetch_assoc()) { ?>
        <tr>
            <td><?php echo $row['name']; ?></td>
            <td><?php echo $row['profit']; ?></td>
            <td>
                <a href="edit.php?id=<?php echo $row['id']; ?>">edit</a>
            </td>
            <td>
                <a href="delete.php?id=<?php echo $row['id']; ?>">delete</a>
            </td>
        </tr>
        <?php } ?>

    </table>

</fieldset>

<br>
<b>*** Note:</b> Only Products with a display value "Yes" should be printed

</body>
</html>
