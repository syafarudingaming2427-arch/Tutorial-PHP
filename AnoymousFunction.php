<?php
$sayHello = function (string $name){
    echo "hello $name" . PHP_E0L
};

$sayHello("Eko");
$sayHello("Budi");

function sayGoodBye(string $name, $filter)
{
    $finalName = $filter($name);
    echo "Good bye finalName" . PHP_E0L; 
}

sayGoodBye("Eko", function (string $name) string {
    return stroupper($name);
});

$filterfunction = function (string $name) string {
    return strtoupper($name);
};
sayGoodBye("Eko", $filterfunction);

$firstname = "Eko"
$lastname= "Kurniawan";

$sayHelloEko = function () {
    echo "Hello $firstname $lastname" . PHP_E0L;
};
$sayHelloEko();

$firstname = "Budi";
$lastname = "Nugraha";
$sayHelloEko();