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

if (isset($_POST['update'])) {

    $id   = $_POST['id'];
    $name = $_POST['name'];
    $buy  = $_POST['buy'];
    $sell = $_POST['sell'];

    if (isset($_POST['display'])) {
        $display = "Yes";
    } else {
        $display = "No";
    }

    updateProduct($id, $name, $buy, $sell, $display);

    header("Location: ../View/display.php");
}

if (isset($_POST['delete'])) {
    $id = $_POST['id'];
    deleteProduct($id);
    header("Location: ../View/display.php");
}

?>