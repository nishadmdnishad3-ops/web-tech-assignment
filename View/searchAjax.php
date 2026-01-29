<?php
require_once('../Model/ProductModel.php');

$key = isset($_GET['key']) ? $_GET['key'] : '';

if ($key == '') {
    $products = getAllProducts();
} else {
    $products = searchProducts($key);
}
?>

<table border="1" cellpadding="5" cellspacing="0">
    <tr>
        <th>NAME</th>
        <th>PROFIT</th>
        <th></th>
        <th></th>
    </tr>

<?php while ($row = $products->fetch_assoc()) { ?>
    <tr>
        <td><?php echo $row['name']; ?></td>
        <td><?php echo $row['profit']; ?></td>
        <td><a href="edit.php?id=<?php echo $row['id']; ?>">edit</a></td>
        <td><a href="delete.php?id=<?php echo $row['id']; ?>">delete</a></td>
    </tr>
<?php } ?>

</table>
