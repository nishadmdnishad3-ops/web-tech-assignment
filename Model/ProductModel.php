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

function getProductById($id) {
    if ($id == null) return null;
    $conn = getConnection();
    $sql = "SELECT * FROM products WHERE id=$id";
    return $conn->query($sql)->fetch_assoc();
}

function updateProduct($id, $name, $buy, $sell, $display) {
    $conn = getConnection();
    $sql = "UPDATE products SET
            name='$name',
            buying_price=$buy,
            selling_price=$sell,
            display='$display'
            WHERE id=$id";
    return $conn->query($sql);
}

function deleteProduct($id) {
    $conn = getConnection();
    $sql = "DELETE FROM products WHERE id=$id";
    return $conn->query($sql);
}

function searchProducts($key) {
    $conn = getConnection();
    $sql = "SELECT *, (selling_price - buying_price) AS profit
            FROM products
            WHERE name LIKE '%$key%'";
    return $conn->query($sql);
}

function getAllProducts() {
    $conn = getConnection();
    $sql = "SELECT *, (selling_price - buying_price) AS profit FROM products";
    return $conn->query($sql);
}

?>