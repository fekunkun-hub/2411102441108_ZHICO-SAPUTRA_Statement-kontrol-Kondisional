<html>
<head>
    <title>Mencari Bilangan Terbesar dari 3 Bilangan</title>
</head>
<body>
<h1>Mencari Bilangan Terbesar dari 3 Bilangan</h1>

<?php

$bilangan1 = $_POST['bil1'];      
$bilangan2 = $_POST['bil2'];      
$bilangan3 = $_POST['bil3'];      

// -------------------------
// CARA 1
// -------------------------
if ($bilangan1 > $bilangan2)
    $maxSementara = $bilangan1;
else
    $maxSementara = $bilangan2;

if ($bilangan3 > $maxSementara)
    $maxAkhir1 = $bilangan3;
else
    $maxAkhir1 = $maxSementara;

echo "<p><b>Cara 1:</b> Nilai maksimum dari $bilangan1, $bilangan2, dan $bilangan3 adalah : <b>$maxAkhir1</b></p>";


// -------------------------
// CARA 2 (SUDAH DIPERBAIKI PAKAI >= )
// -------------------------
if (($bilangan1 >= $bilangan2) && ($bilangan1 >= $bilangan3)) {
    $maxAkhir2 = $bilangan1;
}
else if (($bilangan2 >= $bilangan1) && ($bilangan2 >= $bilangan3)) {
    $maxAkhir2 = $bilangan2;
}
else {
    $maxAkhir2 = $bilangan3;
}

echo "<p><b>Cara 2:</b> Nilai maksimum dari $bilangan1, $bilangan2, dan $bilangan3 adalah : <b>$maxAkhir2</b></p>";


// -------------------------
// CARA 3
// -------------------------
if ($bilangan1 > $bilangan2) {
    if ($bilangan1 > $bilangan3)
        $maxAkhir3 = $bilangan1;
    else
        $maxAkhir3 = $bilangan3;
}
else {
    if ($bilangan2 > $bilangan3)
        $maxAkhir3 = $bilangan2;
    else
        $maxAkhir3 = $bilangan3;
}

echo "<p><b>Cara 3:</b> Nilai maksimum dari $bilangan1, $bilangan2, dan $bilangan3 adalah : <b>$maxAkhir3</b></p>";

?>

</body>
</html>