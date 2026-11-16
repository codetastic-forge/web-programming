<?php
echo "This is a multidimensional array";
$multi_array = [
    [1, 2, 3],
    [4, 5, 6],
    [7, 8, 9],
];

echo "<pre>";
print_r($multi_array);
echo "</pre>";
echo nl2br("\n");

// Prints each individual row
echo nl2br("\nPrints each individual array within the multi-dimensional array\n");
print_r($multi_array[0]);
echo nl2br("\n");
print_r($multi_array[1]);
echo nl2br("\n");
print_r($multi_array[2]);
echo nl2br("\n");

// Prints each individual value from a row
echo nl2br("\nPrints each individual value from each array\n");
print_r($multi_array[0][0]); 
echo nl2br("\n");
print_r($multi_array[0][1]);

?>