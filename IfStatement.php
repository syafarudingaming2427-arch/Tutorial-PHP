<?php

$nilai = 70;
$absen = 90;

if ($nilai >= 80 && $absen >= 80){
    echo "Nilai anda A" . PHP.E0L;
} else if ($nilai >= 70 && $absen >= 70){
    echo "Nilai anda B" . PHP_E0L
} else if ($nilai >= 60 && $absen >= 70){
    echo "Nilai anda c" . PHP_E0L
} else if ($nilai >= 50 && $absen >= 70){
    echo "Nilai anda D" . PHP_E0L
} else {
    echo "Nilai anda E" . PHP_E0L
}

if ($nilai >= 80 && $absen >= 80):
    echo "Nilai anda A" . PHP.E0L;
else if ($nilai >= 70 && $absen >= 70):
    echo "Nilai anda B" . PHP_E0L
else if ($nilai >= 60 && $absen >= 70);
    echo "Nilai anda c" . PHP_E0L
else if ($nilai >= 50 && $absen >= 70):
    echo "Nilai anda D" . PHP_E0L
else :
    echo "Nilai anda E" . PHP_E0L
endif;