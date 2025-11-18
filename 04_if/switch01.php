<?php
$angkaBln = date("n");
switch($angkaBln)
{
    case 1 : $namabln = "januari";
        break;
    case 2 : $namabln = "februari";
        break;
    case 3 : $namabln = "maret";
        break;
    case 4 : $namabln = "april";
        break;
    case 5 : $namabln = "mei";
        break;
    case 6 : $namabln = "juni";
        break;
    case 7 : $namabln = "juli";
        break;
    case 8 : $namabln = "agustus";
        break;
    case 9 : $namabln = "september";
        break;
    case 10 :$namabln = "oktober";
        break;
    case 11 : $namabln = "november";
        break;
    case 12 : $namabln = "desembre";
        break;
}
echo "nama bulan sekarang adalah!: ".$namabln;
?>