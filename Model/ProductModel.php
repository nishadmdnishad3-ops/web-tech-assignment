<?php
function getConnection() {
    return new mysqli("localhost", "root", "", "product_db");
}

function addProduct($name, $buy, $sell, $display) {
    $conn = getConnection();
    $sql = "INSERT INTO products VALUES('', '$name', $buy, $sell, '$display')";
    return $conn->query($sql);
}
?>