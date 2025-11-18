<!DOCTYPE html>
<html>
<head>
    <title>Hitung Upah Karyawan</title>
</head>
<body>

<h2>Menghitung Upah Karyawan Honorer</h2>

<!-- Form Input Jam Kerja -->
<form method="post">
    <label>Masukkan Jumlah Jam Kerja Dalam 1 Minggu:</label><br>
    <input type="number" name="jam" placeholder="Contoh: 52" required>
    <br><br>
    <button type="submit">Hitung Upah</button>
</form>

<hr>

<?php
// Jika tombol submit ditekan
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $jamKerja = $_POST['jam'];

    echo "<h3>Hasil Perhitungan Upah</h3>";
    echo "Total jam kerja: <strong>$jamKerja jam</strong><br><br>";

    // Upah normal dan upah lembur
    $upahPerJam = 2000;
    $upahLembur = 3000;

    // Jika jam kerja <= 48 jam → tidak ada lembur
    if ($jamKerja <= 48) {
        $totalUpah = $jamKerja * $upahPerJam;

        echo "Tidak ada jam lembur.<br>";
        echo "Total upah yang diterima: <strong>Rp. $totalUpah</strong>";
    } 
    else {
        // Hitung lembur
        $jamLembur = $jamKerja - 48;
        $upahNormal = 48 * $upahPerJam;
        $upahLebih = $jamLembur * $upahLembur;

        $totalUpah = $upahNormal + $upahLebih;

        echo "Jam lembur: <strong>$jamLembur jam</strong><br>";
        echo "Upah normal: Rp. $upahNormal<br>";
        echo "Upah lembur: Rp. $upahLebih<br><br>";

        echo "<strong>Total upah yang diterima: Rp. $totalUpah</strong>";
    }
}
?>

</body>
</html>