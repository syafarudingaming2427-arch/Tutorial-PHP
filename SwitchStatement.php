<?php

$nilai = "A";

if($nilai == "A"){
    echo "Anda lulus dengan baik" . PHP_E0L
}else if($nilai == "B"|| $nilai == "C"){
    echo "Anda lulus" . PHP_E0L;
}else if($nilai == "D"){
    echo "Anda tidak lulus" . PHP_E0L;
}else{
    echo "mungkin anda salah jurusan" . PHP_E0L;
}

switch ($nilai):
    case "A":
        echo "Anda lulus dengan baik" . PHP_E0L;
        break;
    case "B":
    case "C":
        echo "Anda lulus" . PHP_E0L;
        break;
    default:
        echo "mungkin anda salah jurusan" . PHP_E0L;
endswitch;