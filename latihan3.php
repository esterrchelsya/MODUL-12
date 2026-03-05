<?php

$nilai = 82;
if ($nilai >= 86 && $nilai <= 100) {
    $grade = "A";
    $keterangan = "Sangat Baik";
} else if ($nilai >= 76 && $nilai <= 85) {
    $grade = "B";
    $keterangan = "Baik";
} else if ($nilai >= 66 && $nilai <= 75) {
    $grade = "C";
    $keterangan = "Cukup";
} else if ($nilai >= 0 && $nilai <= 65) {
    $grade = "D";
    $keterangan = "Kurang";
} else {
    $grade = "-";
    $keterangan = "Nilai Diluar Range";
}

echo "<h2>Hasil Penilaian Mata Pelajaran DDK</h2>";
echo "Nilai Angka: " . $nilai . "<br>";
echo "Grade: " . $grade . "<br>";
echo "Keterangan: " . $keterangan;
?>