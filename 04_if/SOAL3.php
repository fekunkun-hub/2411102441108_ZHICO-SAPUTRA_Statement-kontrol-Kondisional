<!DOCTYPE html>
<html>
<head>
    <title>Hitung Upah Karyawan Berdasarkan Golongan</title>
</head>
<body>

<h2>Hitung Upah Karyawan Berdasarkan Golongan</h2>

<!-- Form Input -->
<form method="post">
    <label>Jumlah Jam Kerja Dalam Seminggu:</label><br>
    <input type="number" name="jam" placeholder="Contoh: 50" required>
    <br><br>

    <label>Pilih Golongan Karyawan:</label><br>
    <select name="golongan" required>
        <option value="">-- Pilih Golongan --</option>
        <option value="A">Golongan A</option>
        <option value="B">Golongan B</option>
        <option value="C">Golongan C</option>
        <option value="D">Golongan D</option>
    </select>
    <br><br>

    <button type="submit">Hitung Upah</button>
</form>

<hr>

<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $jamKerja = $_POST['jam'];
    $gol = $_POST['golongan'];

    echo "<h3>Hasil Perhitungan</h3>";
    echo "Jam kerja: <strong>$jamKerja jam</strong><br>";
    echo "Golongan: <strong>$gol</strong><br><br>";

    // Upah per jam berdasarkan golongan
    $upahPerJam = 0;

    switch($gol) {
        case "A": $upahPerJam = 4000; break;
        case "B": $upahPerJam = 5000; break;
        case "C": $upahPerJam = 6000; break;
        case "D": $upahPerJam = 7500; break;
    }

    // Upah lembur (sama untuk semua)
    $upahLembur = 3000;

    // Perhitungan upah
    if ($jamKerja <= 48) {

        // Tidak ada lembur
        $totalUpah = $jamKerja * $upahPerJam;

        echo "Tidak ada jam lembur.<br>";
        echo "Total upah: <strong>Rp. $totalUpah</strong>";

    } else {

        // Hitung lembur
        $jamLembur = $jamKerja - 48;
        $upahNormal = 48 * $upahPerJam;
        $upahLebih = $jamLembur * $upahLembur;

        $totalUpah = $upahNormal + $upahLebih;

        echo "Jam lembur: <strong>$jamLembur jam</strong><br>";
        echo "Upah (48 jam pertama): Rp. $upahNormal<br>";
        echo "Upah lembur: Rp. $upahLebih<br><br>";

        echo "<strong>Total upah yang diterima: Rp. $totalUpah</strong>";
    }
}
?>

</body>
</html>