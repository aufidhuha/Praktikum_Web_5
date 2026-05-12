<?php

$angka = 3;
$hitung = 0;

echo "Perulangan for : <br>";
for ($i=$angka; $i < 127; $i++) { 
    # code...
    if ($i % 6 == 0) {
        # code...
        echo "Angka ke- $i <br>";
        $hitung++;
    }
}


echo " <br> Perulangan while : <br>";

while ($angka <= 127) {
    # code...
    if ($angka % 6 == 0) {
        # code...
        echo "Angka ke- $angka <br>";
    }
        $angka++;
}
        echo "Jumlah : $hitung <br>";