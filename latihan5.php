<html>
<head>
    <title>Latihan Perulangan PHP</title>
</head>
<body>
    <h2 align="center">Daftar Harga Kuas (Kenaikan 5)</h2>
    
    <?php
    $brush_price = 5;
    
    // MENGGUNAKAN WHILE
    echo "<h3>1. Menggunakan Loop While</h3>";
    echo "<table border=\"1\" align=\"center\" width=\"300\">";
    echo "<tr><th>Quantity</th><th>Price</th></tr>";

    $counter_while = 10; 
    while ($counter_while <= 100) {
        echo "<tr>";
        echo "<td align='center'>$counter_while</td>";
        echo "<td align='center'>" . ($brush_price * $counter_while) . "</td>";
        echo "</tr>";
        $counter_while += 5;
    }
    echo "</table>";

    echo "<hr>";

    // MENGGUNAKAN DO-WHILE
    echo "<h3>2. Menggunakan Loop Do-While</h3>";
    echo "<table border=\"1\" align=\"center\" width=\"300\">";
    echo "<tr><th>Quantity</th><th>Price</th></tr>";

    $counter_do = 10;
    do {
        echo "<tr>";
        echo "<td align='center'>$counter_do</td>";
        echo "<td align='center'>" . ($brush_price * $counter_do) . "</td>";
        echo "</tr>";
        $counter_do += 5; 
    } while ($counter_do <= 100);
    echo "</table>";
    ?>

</body>
</html>