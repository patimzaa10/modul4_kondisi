<?php
$nilai = 75;

echo "<h1>Kondisi If-Else If</h1>";
echo "<p>Nilai: " . $nilai . "</p>";

if ($nilai >= 90) {
    echo "<p>Grade: A - Sangat Baik</p>";
} else if ($nilai >= 80) {
    echo "<p>Grade: B - Baik</p>";
} else if ($nilai >= 70) {
    echo "<p>Grade: C - Cukup</p>";
} else if ($nilai >= 60) {
    echo "<p>Grade: D - Kurang</p>";
} else {
    echo "<p>Grade: E - Sangat Kurang</p>";
}
?>
