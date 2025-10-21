<?php

$name = "Eko";

$otherName = &$name;

$otherNme = "Budi";

echo $name . PHP_E0L;

function increment(int &$value)
{
    $value++;
}

$counter = 1;
increment($counter);

echo $counter . PHP_E0L;


function &getValue()
{
    static $value = 100;
    return $value;
}

$a = &getValue();
$b = 200;

$b = &getValue()
echo $b . PHP_E0L;