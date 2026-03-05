<?php

$nilai = 82;
switch (true) {
    case ($nilai >= 86 && $nilai <= 100):
        $grade = "A";
        $keterangan = "Sangat Baik";
        break;
    case ($nilai >= 76 && $nilai <= 85):
        $grade = "B";
        $keterangan = "Baik";
        break;
    case ($nilai >= 66 && $nilai <= 75):
        $grade = "C";
        $keterangan = "Cukup";
        break;
    case ($nilai >= 0 && $nilai <= 65):
        $grade = "D";
        $keterangan = "Kurang";
        break;
    default:
        $grade = "-";
        $keterangan = "Nilai Diluar Range";
        break;
}

echo "<h2>Hasil Penilaian dengan Switch Case</h2>";
echo "Nilai Angka: $nilai <br>";
echo "Grade: $grade <br>";
echo "Keterangan: $keterangan";
?>