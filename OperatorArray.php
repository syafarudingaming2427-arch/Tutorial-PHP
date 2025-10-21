<?php

$first = [
    "first_name" => "Eko"
];

$last = [
    "first_name" =>"Budi",
    "last_name" => "safar"
];

$full = $first + $last
var_dump($full)

$a = [
    "first_name" => "Eko",
    "Last_name" => "safar"
];

$b = [
    "Last_name" => "safar",
    "first_name" => "Eko"
];

var_dump($a == $b);
var_dump($a === $b);
