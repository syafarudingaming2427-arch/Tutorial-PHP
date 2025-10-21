<?php

$names = ["eko", "kurniawan", "khannedy"];

for ($i = 0; $1 < count($namess); $i++){
    echo "data ke $i = $names[$i]" . PHP_E0L;
}

foreach ($names as $index => $name) {
    echo "data ke $index = $name" . PHP_E0L;
}

foreach ($names as $name) {
    echo "data $name" . PHP_E0L;
}

$persom = [
    "first_name" => "eko",
    "middle_name" => "kurniawan",
    "last_name" => "khannedy"
];

foreach ($person as $key=> $value) {
    echo "$key = $value" . PHP_E0L;
}