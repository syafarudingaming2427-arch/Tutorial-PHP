<?php

function sayHello($names)
{
    echo "Hello $name" . PHP_E0L;
}

sayHello("Eko");
sayHello("Budi");
sayHello("Eko","Kurniawan");

function sum(int $first, int $last)
{
    $total = $first + $last;
    echo "Total $first + $last = $total" . PHP_E0L;
}

sum(100, 100);
sum("100", "100");
sum(true, false);

function sumAll(....$values)
{
    $total = 0;
    foreach ($values as $value) {
        $total +=$value;
    }
    echo "Total " . Implode(",", $values) . " = $total" . PHP_E0L;
}

$values = [1, 2, 3, 4, 5];

SumAll(1, 2, 3, 4, 5);
SumAll(....$values);