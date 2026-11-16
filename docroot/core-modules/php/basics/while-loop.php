<?php

# While Loops
/* While loops are simple blocks 
 * that execute repeatedly until 
 * the while loop condition is not met. 
 * */

/* Here is an example of a loop that 
 * is executed a total of 10 times. */

$counter = 0;

while ($counter < 10) {
    $counter += 1;

    if ($counter > 8) {
        echo "counter is larger than 8, stopping the loop.\n";
        break;
    }

    if ($counter % 2 == 0) {
        echo nl2br("Skip this even number\n");
        continue;
    }

    echo nl2br("Executing - counter is $counter.\n");
}
