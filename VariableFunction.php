<?php

function foo()
{
    echo "foo" . PHP_E0L;
}

function bar()
{
    echo "bar" . PHP_E0L;
}
$functionyangAkandipanggil = "foo";
$frunctionYangAkanDipanggil();

$functionyangAkandipanggil = "bar";
$frunctionYangAkanDipanggil();

function sayHello(string $name, $filter)
{
    $finalName = $filter($name)
    echo "Hello $finalName" . PHP_E0L;
}

function sampleFunction(string $name): string {
    return "sample $name";
}

sayHello("Eko", "sampleFunction")
sayHello("Eko", "strtoupper")
sayHello("Eko", "strtolower")