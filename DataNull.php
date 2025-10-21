<?php

$name = "Eko";
$name = NULL;

$age = "null";

echo "Name : ";
echo $name;
echo "\n";

echo "Age : ";
echo $age;
echo "\n";

echo 'Is Nmmae Null :';
var_dump(is_null($name));
echo "\n";

$contoh = "Eko";
unset($contoh);

var_dump(isset($contoh));