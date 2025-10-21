<?php

echo 'Name : ';
echo 'Tess tes : ';
echo "\n";

echo 'Name : ';
echo "Tess\t tes\n";

echo <<<Tess
sekarang, kita belajar tipe data string
ini adalah cara ke-3 membuat string
bisa menggunakan heredoc
Tess;

echo <<<'Tess'
sekarang, kita belajar tipe data string
ini adalah cara ke-3 membuat string
bisa menggunakan heredoc
Tess;