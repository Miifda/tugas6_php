<?php

// 1. Mendefinisikan function dengan logika kondisi
function cekKelulusan($nilai) {
    if ($nilai >= 75) {
        return "Lulus";
    } else {
        return "Tidak Lulus";
    }
}

// 2. Uji coba dengan berbagai nilai
echo "Nilai 80: " . cekKelulusan(80); // Output: Lulus
echo "<br>";
echo "Nilai 60: " . cekKelulusan(60); // Output: Tidak Lulus
echo "<br>";
echo "Nilai 75: " . cekKelulusan(75); // Output: Lulus

?>