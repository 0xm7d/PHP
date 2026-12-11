<?php

$product = [
    "id" => 1,
    "name" => "Laptop",
    "price" => 4500,
    "stock" => 12,
    "category" => "Electronics",
    "isActive" => true
];
$product["price"] = 4200;
$product["stock"] -= 3;
$product["brand"] = "HP";
unset($product["isActive"]);
$stock_value = $product["price"] * $product["stock"];
echo "ID : " . $product["id"] . "\n";
echo "Name : " . $product["name"] . "\n";
echo "Category : " . $product["category"] . "\n";
echo "Brand : " . $product["brand"] . "\n";
echo "Price : " . $product["price"] . "\n";
echo "Stock : " . $product["stock"] . "\n";
echo "Stock Value : " . $stock_value . "\n";

