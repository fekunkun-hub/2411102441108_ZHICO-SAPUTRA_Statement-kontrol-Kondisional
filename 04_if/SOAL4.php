<?php
$bulan = date("n");

switch ($bulan) {
    case 1:
    case 3:
    case 5:
    case 7:
    case 8:
    case 10:
    case 12:
        $hari = 31;
        break;

    case 4:
    case 6:
    case 9:
    case 11:
        $hari = 30;
        break;

    case 2:
        $tahun = date("Y");
        if (($tahun % 4 == 0 && $tahun % 100 != 0) || ($tahun % 400 == 0)) {
            $hari = 29;
        } else {
            $hari = 28;
        }
        break;

    default:
        $hari = "Tidak diketahui";
}

// Menampilkan hasil
echo "Bulan sekarang adalah: <strong>" . date("F") . "</strong><br>";
echo "Jumlah hari dalam bulan ini: <strong>$hari hari</strong>";
?>