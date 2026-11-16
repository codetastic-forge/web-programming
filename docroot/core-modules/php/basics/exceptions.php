<?php
try {
  echo 2 / 0;
} catch (\Throwable $e) {
  echo "Caught exception: ", $e->getMessage(), ".\n";
}

?>