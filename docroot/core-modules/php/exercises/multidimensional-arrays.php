<?php
// Exercise One
$matrix = [ 
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9],
];

$sum = 0;
foreach ($matrix as $numbers) {
    $sum += $numbers[0]; 
    $sum += $numbers[1]; 
    $sum += $numbers[2];
}
echo "{$sum}\n";
?>