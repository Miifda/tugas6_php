<?php

// 1. Mendefinisikan function yang menerima array
function hitungTotalNilai($dataNilai) {
    $total = 0; // Inisialisasi variabel penyimpan total

    // 2. Menggunakan foreach untuk menjumlahkan setiap angka dalam array
    foreach ($dataNilai as $n) {
        $total += $n; // Sama dengan: $total = $total + $n
    }

    return $total;
}

// 3. Membuat array nilai
$kumpulanNilai = [80, 90, 75, 85, 100];

// 4. Memanggil function dan menampilkan hasil
$hasilAkhir = hitungTotalNilai($kumpulanNilai);

echo "Daftar Nilai: " . implode(", ", $kumpulanNilai);
echo "<br>";
echo "Total Seluruh Nilai: " . $hasilAkhir;

?>