<?php
function coba_luas_fungsi ($panjang, $lebar) {
    return  $panjang * $lebar;
}
function coba_luas_prosedur ($panjang, $lebar) {
    echo "Luas Persegi Dengan Prosedur = " . ($panjang * $lebar);
}
$hasil = coba_luas_fungsi(10, 5);
echo "Luas Persegi Dengan Fungsi = " . $hasil;
echo "<br>";
coba_luas_prosedur(10, 5);

?>