<?php
$hari = "Senin";

echo "<h1>Kondisi Switch-Case</h1>";
echo "<p>Hari: " . $hari . "</p>";

switch ($hari) {
    case "Senin":
        echo "<p>Hari ini adalah hari Senin, awal minggu yang menyenangkan!</p>";
        break;
    case "Selasa":
        echo "<p>Hari ini adalah hari Selasa.</p>";
        break;
    case "Rabu":
        echo "<p>Hari ini adalah hari Rabu, pertengahan minggu.</p>";
        break;
    case "Kamis":
        echo "<p>Hari ini adalah hari Kamis.</p>";
        break;
    case "Jumat":
        echo "<p>Hari ini adalah hari Jumat, hari yang penuh berkah.</p>";
        break;
    case "Sabtu":
        echo "<p>Hari ini adalah hari Sabtu, akhir pekan!</p>";
        break;
    case "Minggu":
        echo "<p>Hari ini adalah hari Minggu, hari libur!</p>";
        break;
    default:
        echo "<p>Hari tidak valid!</p>";
        break;
}
?>
