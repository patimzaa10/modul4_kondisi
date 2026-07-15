<?php
// Tugas 1: Harga Fotocopy
$jumlah_fotocopy = 158;

echo "<h1>Tugas 1: Harga Fotocopy</h1>";
echo "<p>Jumlah fotocopy: " . $jumlah_fotocopy . " lembar</p>";

if ($jumlah_fotocopy < 100) {
    $harga_per_lembar = 150;
    $tipe = "Kurang dari 100 lembar";
} else if ($jumlah_fotocopy >= 100 && $jumlah_fotocopy <= 200) {
    $harga_per_lembar = 100;
    $tipe = "100-200 lembar";
} else {
    $harga_per_lembar = 80;
    $tipe = "Lebih dari 200 lembar";
}

$biaya = $jumlah_fotocopy * $harga_per_lembar;

echo "<p>Harga per lembar: Rp " . number_format($harga_per_lembar, 0, ',', '.') . "</p>";
echo "<p>Tipe harga: " . $tipe . "</p>";
echo "<p><strong>Biaya yang harus dibayar: Rp " . number_format($biaya, 0, ',', '.') . "</strong></p>";

echo "<br><br>";

// Tugas 2: Grade Nilai (If-Else)
$nilai = 85;

echo "<h1>Tugas 2a: Grade Nilai (If-Else)</h1>";
echo "<p>Nilai: " . $nilai . "</p>";

if ($nilai >= 90 && $nilai <= 100) {
    $grade = "A";
    $keterangan = "Baik Sekali";
} else if ($nilai >= 76 && $nilai <= 89) {
    $grade = "B";
    $keterangan = "Baik";
} else if ($nilai >= 60 && $nilai <= 75) {
    $grade = "C";
    $keterangan = "Cukup";
} else if ($nilai >= 50 && $nilai <= 59) {
    $grade = "D";
    $keterangan = "Hampir Cukup";
} else if ($nilai >= 0 && $nilai <= 49) {
    $grade = "E";
    $keterangan = "Kurang";
} else {
    $grade = "-";
    $keterangan = "Nilai tidak valid";
}

echo "<p>Grade: " . $grade . "</p>";
echo "<p>Keterangan: " . $keterangan . "</p>";

echo "<br>";

// Tugas 2: Grade Nilai (Switch-Case)
echo "<h1>Tugas 2b: Grade Nilai (Switch-Case)</h1>";
echo "<p>Nilai: " . $nilai . "</p>";

$grade_range = "";
if ($nilai >= 90 && $nilai <= 100) {
    $grade_range = "A";
} else if ($nilai >= 76 && $nilai <= 89) {
    $grade_range = "B";
} else if ($nilai >= 60 && $nilai <= 75) {
    $grade_range = "C";
} else if ($nilai >= 50 && $nilai <= 59) {
    $grade_range = "D";
} else if ($nilai >= 0 && $nilai <= 49) {
    $grade_range = "E";
} else {
    $grade_range = "-";
}

switch ($grade_range) {
    case "A":
        echo "<p>Grade: A - Baik Sekali</p>";
        break;
    case "B":
        echo "<p>Grade: B - Baik</p>";
        break;
    case "C":
        echo "<p>Grade: C - Cukup</p>";
        break;
    case "D":
        echo "<p>Grade: D - Hampir Cukup</p>";
        break;
    case "E":
        echo "<p>Grade: E - Kurang</p>";
        break;
    default:
        echo "<p>Grade tidak valid</p>";
        break;
}

echo "<br><br>";

// Tugas 3: Jumlah Hari dalam Bulan (Switch-Case)
$bulan = date("n"); // Mendapatkan bulan saat ini

echo "<h1>Tugas 3: Jumlah Hari dalam Bulan</h1>";
echo "<p>Bulan saat ini: " . date("F") . "</p>";

switch ($bulan) {
    case 1:
        echo "<p>Januari memiliki 31 hari</p>";
        break;
    case 2:
        echo "<p>Februari memiliki 28/29 hari</p>";
        break;
    case 3:
        echo "<p>Maret memiliki 31 hari</p>";
        break;
    case 4:
        echo "<p>April memiliki 30 hari</p>";
        break;
    case 5:
        echo "<p>Mei memiliki 31 hari</p>";
        break;
    case 6:
        echo "<p>Juni memiliki 30 hari</p>";
        break;
    case 7:
        echo "<p>Juli memiliki 31 hari</p>";
        break;
    case 8:
        echo "<p>Agustus memiliki 31 hari</p>";
        break;
    case 9:
        echo "<p>September memiliki 30 hari</p>";
        break;
    case 10:
        echo "<p>Oktober memiliki 31 hari</p>";
        break;
    case 11:
        echo "<p>November memiliki 30 hari</p>";
        break;
    case 12:
        echo "<p>Desember memiliki 31 hari</p>";
        break;
    default:
        echo "<p>Bulan tidak valid</p>";
        break;
}
?>
