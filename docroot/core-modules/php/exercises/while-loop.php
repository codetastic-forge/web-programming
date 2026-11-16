<?php

// Exercise One

$counter = 0;
while ($counter < 10) {
    $counter += 1;

    if ($counter % 2 == 0) {
        echo nl2br("Skipping this number because it is even\n");
        continue;
    }
    echo nl2br("Executing - counter is $counter.\n");
}

?>