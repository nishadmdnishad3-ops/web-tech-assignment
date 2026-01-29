<?php
require_once('../Model/ProductModel.php');

if (isset($_POST['save'])) {

    $name = $_POST['name'];
    $buy  = $_POST['buy'];
    $sell = $_POST['sell'];

    if (isset($_POST['display'])) {
        $display = "Yes";
    } else {
        $display = "No";
    }

    addProduct($name, $buy, $sell, $display);

    echo "Product Added Successfully";
}
?>