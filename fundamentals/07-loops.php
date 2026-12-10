<?php
$stocks = [15, 0, 3, 25, 5, 12, 0, 8];
$minimumStock = 5;
$total = 0;
$sum = 0;
$available = 0;
$no_available = 0;
$critic = 0;
$max = $stocks[0];
$min = $stocks[0];
foreach($stocks as $stock){
    $total++;
    $sum += $stock;
    if($stock < $min)
        $min = $stock;
    if($stock > $max)
        $max = $stock;
    if($stock <= $minimumStock)
        $critic++;
    if($stock > 0)
        $available++;
    else
        $no_available++;
}
echo $total . "\n";
echo $sum . "\n";
echo $available . "\n";
echo $no_available . "\n";
echo $critic . "\n";
echo $max . "\n";
echo $min . "\n";