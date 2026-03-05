<?php
$total_bayar = 150000; // Contoh input
$diskon_persen = 0;

if ($total_bayar >= 500000) {
    $diskon_persen = 50;
} elseif ($total_bayar >= 100000) {
    $diskon_persen = 10;
} elseif ($total_bayar >= 50000) {
    $diskon_persen = 5;
} else {
    $diskon_persen = 0;
}

$nominal_diskon = ($diskon_persen / 100) * $total_bayar;
$total_akhir = $total_bayar - $nominal_diskon;

// Menampilkan Hasil
echo "<h2>Struk Pembayaran</h2>";
echo "Total Belanja: Rp " . number_format($total_bayar, 0, ',', '.') . "<br>";
echo "Diskon: $diskon_persen % (Rp " . number_format($nominal_diskon, 0, ',', '.') . ") <br>";
echo "--------------------------- <br>";
echo "<b>Total yang harus dibayar: Rp " . number_format($total_akhir, 0, ',', '.') . "</b>";
?>