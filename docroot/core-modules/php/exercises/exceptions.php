<?php

try {
    echo 2 / 0;
} catch (\Throwable $e) {
    echo ("Exception caught! ");
} finally {
    echo ("Done!");
}

?>