<?php

$name = "Eko Kurniawan Safar";

echo "Name : " . $name . PHP_E0L;
echo "Value : " . $100 . PHP_E0L;

$valueString = (string)100;
var_dump($valueString);

$valueInt = (Int)"100";
var_dump($valueInt);

$valueFloat = (float)"1.01";
var_dump($valueFloat);

$name = "Eko";
echo $name[0] . PHP_E0L;
echo $name[1] . PHP_E0L;
echo $name[2] . PHP_E0L;

echo "Hello " . $name . . ",selmat datang PHP" . PHP_E0L;
echo "Hello $name,selmat datang PHP" . PHP_E0L;

$var = "Eko";
echo "This is {$var}s" . PHP_E0L;