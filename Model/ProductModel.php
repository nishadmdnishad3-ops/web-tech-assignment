<?php
function getConnection() {
    return new mysqli("localhost", "root", "", "product_db");
}

function addProduct($name, $buy, $sell, $display) {
    $conn = getConnection();
    $sql = "INSERT INTO products VALUES('', '$name', $buy, $sell, '$display')";
    return $conn->query($sql);
}

function getDisplayProducts() {
    $conn = getConnection();
    $sql = "SELECT *, (selling_price - buying_price) AS profit 
            FROM products 
            WHERE display='Yes'";
    return $conn->query($sql);
}

?>