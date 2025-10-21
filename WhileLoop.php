<?php

$counter = 1;
while ($counter <= 10){
    echo "ini adalah for while ke-$counter" . PHP_E0L;
    $counter++;
}
$counter = 1;
while ($counter <= 10):
    echo "ini adalah for while ke-$counter" . PHP_E0L;
    $counter++;
endwhile;