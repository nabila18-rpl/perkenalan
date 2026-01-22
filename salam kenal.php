<?php
function cobaSalam($nama, $salam_perkenalan) {
    echo $salam_perkenalan . ", " ; 
    echo "nama saya " . $nama . ".<br>";
    echo "Salam kenal ya </br>";
}
cobaSalam("Nabila", "Halo");

$saya = "Nabila";
$ucapansalam = "Selamat pagi";
cobaSalam($saya, $ucapansalam);
?>