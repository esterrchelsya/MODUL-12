<?php
echo "<h2>Daftar Bilangan Bulat Positif (Kelipatan 2)</h2>";


for ($i = 2; $i <= 100; $i += 2) {
    echo $i;
    if ($i < 100) {
        echo ", ";
    }
}
?>