<!DOCTYPE html>
<html>
<head>
    <title>Cek Tahun Kabisat</title>
</head>
<body>

<h2>Cek Tahun Kabisat</h2>

<!-- Form untuk memasukkan tahun -->
<form method="post">
    <label>Masukkan Tahun:</label><br>
    <input type="number" name="tahun" placeholder="Contoh: 2024" required>
    <br><br>
    <button type="submit">Periksa</button>
</form>

<hr>

<?php
// Mengecek apakah form sudah disubmit
if ($_SERVER["REQUEST_METHOD"] == "POST") {

    // Ambil input tahun dari user
    $tahun = $_POST['tahun'];

    echo "<h3>Hasil Pengecekan</h3>";
    echo "Tahun yang kamu masukkan: <strong>$tahun</strong><br><br>";

    // Logika untuk menentukan apakah kabisat atau tidak
    $kabisat = false;

    // Aturan tahun kabisat:
    // 1. Habis dibagi 4 → bisa kabisat
    // 2. Tapi kalau habis dibagi 100 → bukan kabisat
    // 3. Kecuali kalau habis dibagi 400 → tetap kabisat
    if ($tahun % 4 == 0) {
        if ($tahun % 100 != 0 || $tahun % 400 == 0) {
            $kabisat = true;
        }
    }

    // Tampilkan hasil
    if ($kabisat) {
        echo "<span style='color:green; font-weight:bold;'>Tahun $tahun adalah tahun kabisat.</span>";
    } else {
        echo "<span style='color:red; font-weight:bold;'>Tahun $tahun bukan tahun kabisat.</span>";
    }
}
?>

</body>
</html>