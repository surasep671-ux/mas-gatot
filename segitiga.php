<?php
// Function untuk membuat segitiga bintang naik
function segitigaNaik($tinggi) {
    for ($i = 1; $i <= $tinggi; $i++) {
        for ($j = 1; $j <= $i; $j++) {
            echo "* ";
        }
        echo "<br>";
    }
}

// Function untuk membuat segitiga bintang turun
function segitigaTurun($tinggi) {
    for ($i = $tinggi; $i >= 1; $i--) {
        for ($j = 1; $j <= $i; $j++) {
            echo "* ";
        }
        echo "<br>";
    }
}

// Panggil fungsi
$tinggi = 10;

echo "Segitiga Naik:<br>";
segitigaNaik($tinggi);

echo "<br>Segitiga Turun:<br>";
segitigaTurun($tinggi);
?>
