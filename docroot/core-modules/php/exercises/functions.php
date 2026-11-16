<?php

// define a function called `sum` that will
// receive a list of numbers as an argument.
function squared_sum($numbers) {
    $sum = 0;

    foreach($numbers as $number) {
        $sum += $number;
    }
    $sum = pow($sum, 2);
    return $sum;
}

$my_numbers = [2,4,6,8,10];
echo squared_sum($my_numbers);
?>