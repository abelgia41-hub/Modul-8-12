<?php
echo "<h3>1. Perulangan While Loop</h3>";
$x = 1;
while ($x <= 5) {
    echo "Nomor: " . $x . "<br>";
    $x++;
}

echo "<h3>2. Perulangan Do While</h3>";
$y = 1;
do {
    echo "Nomor: " . $y . "<br>";
    $y++;
} while ($y <= 5);

echo "<h3>3. Perulangan Foreach (Array)</h3>";
$colors = array("red", "green", "blue", "yellow");
foreach ($colors as $value) {
    echo "Warna: " . $value . "<br>";
}

echo "<h3>4. Perulangan For Loop</h3>";
for ($i = 1; $i <= 5; $i++) {
    echo "Nomor: " . $i . "<br>";
}

echo "<h3>5. For Loop dengan Break</h3>";
for ($j = 0; $j < 10; $j++) {
    if ($j == 4) {
        break;
    }
    echo "Nomor " . $j . "<br>";
}
?>