<?php
$product = "laptop";
$price = 4500;
$quantity = 3;
$discount = 10;
$tax = 20;
$subtotal = $price * $quantity;
$discount_calc = $price * $discount / 100 * $quantity;
$After_discount = $subtotal - $discount_calc;
$Tva = $After_discount * $tax / 100;
echo "Product $product\n";
echo "Unit Price : $price\n";
echo "Quantity : $quantity\n";
echo "Subtotal : " . $subtotal . "\n";
echo "Discount : " . $discount_calc . "\n";
echo "Price after discount : " . $After_discount . "\n";
echo "TVA : " . $Tva . "\n";
echo "final Price : " . ($After_discount + $Tva) . "\n";
