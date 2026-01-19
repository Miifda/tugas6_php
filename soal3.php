<?php

// 1. Mendefinisikan function dengan return value
function hitungLuasPersegi($sisi) {
    $luas = $sisi * $sisi;
    return $luas; // Mengembalikan hasil perhitungan
}

// 2. Memanggil function dan menyimpannya dalam variabel
$hasil = hitungLuasPersegi(5);

// 3. Menampilkan hasilnya
echo "Luas persegi dengan sisi 5 adalah: " . $hasil;

// Kamu juga bisa langsung menampilkannya tanpa variabel:
echo "<br>";
echo "Luas persegi dengan sisi 10 adalah: " . hitungLuasPersegi(10);

?>