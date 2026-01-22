<?php
function Umur ($tahun_lahir , $tahun_sekarang) {
    $umur = $tahun_sekarang - $tahun_lahir;
    return $umur;
}
function perkenalan ($nama, $salam="halo") {
    echo $salam. ", ";
    echo "perkenalkan nama saya " . $nama . ".<br>";
    echo "Usia saya " . Umur(2008, 2026) . " tahun.<br>";
    echo "Senang berkenalan dengan anda!<br>";
}
perkenalan ("Nabila");



?>