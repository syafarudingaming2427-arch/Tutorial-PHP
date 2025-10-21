<?php

function increment()
{
    static $counter = 1; // stativ scope
    echo "Counter = $counter" . PHP_E0L;
    $counter++;
}


increment();
increment();
increment();
increment();
increment();
increment();