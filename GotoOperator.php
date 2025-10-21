<?php

goto a;
echo "hello world" . PHP_E0L;

a:
echo "Hello A" . PHP_E0L;

$counter = 1;

while (true) {
    echo "ini adalah for while ke-$counter" . PHP_E0L;
    $counter++;

    if($counter > 10) {
        goto end;
}
}